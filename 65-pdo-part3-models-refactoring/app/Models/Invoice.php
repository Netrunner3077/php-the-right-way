<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;
use InvalidArgumentException;
use RuntimeException;

/** Модель счёта: запись суммы и чтение счёта с именем пользователя. */
final class Invoice extends Model
{
    public function create(string $amount, int $userId): int
    {
        // DECIMAL(10,4) допускает до шести цифр до точки и четырёх после неё.
        // Сумма передаётся строкой, чтобы не потерять точность при преобразовании во float.
        if (!preg_match('/\A(?:0|[1-9][0-9]{0,5})(?:\.[0-9]{1,4})?\z/', $amount)
            || !preg_match('/[1-9]/', $amount)) {
            throw new InvalidArgumentException('Введите положительную сумму до 999999.9999.');
        }

        $statement = $this->db->prepare(
            'INSERT INTO invoices (amount, user_id) VALUES (:amount, :user_id)'
        );
        $statement->execute(['amount' => $amount, 'user_id' => $userId]);

        // Идентификатор счёта сохраняется до завершения общей транзакции.
        $id = filter_var($this->db->lastInsertId(), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            throw new RuntimeException('Не удалось получить id счёта.');
        }

        return $id;
    }

    /** @return array{id: int, amount: string, full_name: string|null}|array{} */
    public function find(int $invoiceId): array
    {
        // Благодаря LEFT JOIN счёт останется в результате, даже если его владелец удалён.
        $statement = $this->db->prepare(
            'SELECT invoices.id, invoices.amount, users.full_name
             FROM invoices LEFT JOIN users ON invoices.user_id = users.id
             WHERE invoices.id = :id'
        );
        $statement->execute(['id' => $invoiceId]);

        // FETCH_ASSOC возвращает массив строки или false, если счёта нет.
        // Преобразуем false в пустой массив, чтобы сохранить тип возвращаемого значения.
        return $statement->fetch() ?: [];
    }
}
