<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;
use InvalidArgumentException;
use Throwable;

/**
 * Читает транзакции из CSV, сохраняет их в MySQL и формирует отчёт по данным.
 */
final class Transaction extends Model
{
    /**
     * Импортирует весь набор файлов как одну атомарную операцию.
     *
     * @param list<string> $files Пути к временным CSV-файлам.
     * @return int Количество добавленных записей.
     */
    public function importFiles(array $files): int
    {
        if ($files === []) {
            throw new InvalidArgumentException('Выберите хотя бы один CSV-файл.');
        }

        // Готовим один запрос, который будет выполняться для каждой строки.
        $statement = $this->db->prepare(
            'INSERT INTO transactions (transaction_date, check_number, description, amount)
             VALUES (:date, :check_number, :description, :amount)'
        );
        $imported = 0;

        // Все строки и все файлы одного запроса входят в одну транзакцию.
        $this->db->beginTransaction();

        try {
            foreach ($files as $index => $file) {
                // Номер файла используется для понятного сообщения о неверной строке.
                $fileNumber = $index + 1;
                $stream = @fopen($file, 'rb');

                if ($stream === false) {
                    throw new InvalidArgumentException("Не удалось открыть файл $fileNumber.");
                }

                try {
                    // UTF-8 BOM иногда добавляется редакторами электронных таблиц.
                    // Если префикса нет, возвращаемся к началу файла.
                    if (fread($stream, 3) !== "\xEF\xBB\xBF") {
                        rewind($stream);
                    }

                    // В PHP 8.4+ параметр escape следует задавать явно.
                    // Пустая строка отключает нестандартное экранирование обратной косой чертой.
                    $header = fgetcsv($stream, 0, ',', '"', '');

                    if ($header === false || $header === [null]
                        || array_map('trim', $header) !== ['Date', 'Check #', 'Description', 'Amount']) {
                        throw new InvalidArgumentException(
                            "Файл $fileNumber: ожидаются столбцы Date, Check #, Description, Amount."
                        );
                    }

                    $recordNumber = 1;
                    $fileCount = 0;

                    while (($row = fgetcsv($stream, 0, ',', '"', '')) !== false) {
                        ++$recordNumber;

                        // Пустая строка между записями не является транзакцией.
                        if ($row === [null]) {
                            continue;
                        }

                        // Преобразуем четыре поля CSV в проверенные параметры SQL.
                        $transaction = $this->parseRow($row, $fileNumber, $recordNumber);
                        $statement->execute($transaction);
                        ++$fileCount;
                        ++$imported;
                    }

                    if (!feof($stream)) {
                        throw new InvalidArgumentException("Файл $fileNumber: ошибка чтения CSV.");
                    }

                    if ($fileCount === 0) {
                        throw new InvalidArgumentException("Файл $fileNumber не содержит транзакций.");
                    }
                } finally {
                    // Дескриптор файла закрывается даже при ошибке разбора или SQL.
                    fclose($stream);
                }
            }

            $this->db->commit();

            return $imported;
        } catch (Throwable $exception) {
            // Если хотя бы одна строка неверна, отменяем все вставки этого импорта.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * @param array<int, string|null> $row
     * @return array{date: string, check_number: string|null, description: string, amount: string}
     */
    private function parseRow(array $row, int $fileNumber, int $recordNumber): array
    {
        $location = "Файл $fileNumber, запись $recordNumber";

        if (count($row) !== 4) {
            throw new InvalidArgumentException("$location: ожидаются четыре поля.");
        }

        [$date, $checkNumber, $description, $amount] = array_map(
            static fn (?string $value): string => trim($value ?? ''),
            $row,
        );

        // CSV использует американский порядок месяца и дня (m/d/Y).
        if (!preg_match('/\A([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{4})\z/', $date, $parts)
            || (int) $parts[3] < 1000
            || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[3])) {
            throw new InvalidArgumentException("$location: неверная дата транзакции.");
        }

        if (!mb_check_encoding($checkNumber, 'UTF-8') || mb_strlen($checkNumber, 'UTF-8') > 50) {
            throw new InvalidArgumentException("$location: номер чека должен содержать не более 50 символов UTF-8.");
        }

        if ($description === '' || !mb_check_encoding($description, 'UTF-8')
            || mb_strlen($description, 'UTF-8') > 255) {
            throw new InvalidArgumentException("$location: укажите описание длиной до 255 символов UTF-8.");
        }

        // Разрешаем знак, необязательный доллар, корректные разделители тысяч и до двух знаков после точки.
        // Например, -$1,303.97 превращается в -1303.97 без преобразования во float.
        if (!preg_match('/\A([+-]?)\$?([0-9]+|[0-9]{1,3}(?:,[0-9]{3})+)(?:\.([0-9]{1,2}))?\z/', $amount, $money)) {
            throw new InvalidArgumentException("$location: неверный формат суммы.");
        }

        $whole = ltrim(str_replace(',', '', $money[2]), '0');
        $whole = $whole === '' ? '0' : $whole;

        if (strlen($whole) > 10) {
            throw new InvalidArgumentException("$location: сумма превышает точность DECIMAL(12,2).");
        }

        $fraction = str_pad($money[3] ?? '', 2, '0');
        $sign = $money[1] === '-' && ($whole !== '0' || $fraction !== '00') ? '-' : '';

        return [
            'date' => sprintf('%04d-%02d-%02d', (int) $parts[3], (int) $parts[1], (int) $parts[2]),
            'check_number' => $checkNumber === '' ? null : $checkNumber,
            'description' => $description,
            'amount' => $sign . $whole . '.' . $fraction,
        ];
    }

    /**
     * Возвращает записи и итоги в одном согласованном снимке базы.
     *
     * @return array{transactions: list<array>, totals: array{income: string, expense: string, net: string}}
     */
    public function overview(): array
    {
        // REPEATABLE READ гарантирует один снимок для двух SELECT даже при другом
        // системном уровне изоляции. Настройка относится к следующей транзакции.
        $this->db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        $this->db->beginTransaction();

        try {
            $transactions = $this->db->query(
                'SELECT id, transaction_date, check_number, description, amount
                 FROM transactions ORDER BY id'
            )->fetchAll();

            // Суммирование DECIMAL выполняется на сервере без ошибок float.
            // COALESCE даёт нули, когда таблица ещё пуста.
            $totals = $this->db->query(
                'SELECT COALESCE(SUM(CASE WHEN amount > 0 THEN amount ELSE 0.00 END), 0.00) AS income,
                        COALESCE(SUM(CASE WHEN amount < 0 THEN amount ELSE 0.00 END), 0.00) AS expense,
                        COALESCE(SUM(amount), 0.00) AS net
                 FROM transactions'
            )->fetch();

            $this->db->commit();

            return ['transactions' => $transactions, 'totals' => $totals];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }
}
