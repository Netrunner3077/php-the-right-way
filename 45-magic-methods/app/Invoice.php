<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;

/**
 * Учебный счёт с виртуальными свойствами и обработкой нескольких операций PHP.
 */
class Invoice
{
    // Имена виртуальных свойств служат ключами массива. Новый счёт начинает с пустого массива.
    private array $data = [];

    public function __construct(
        private int $id,
        private string $accountNumber,
    ) {
        // PHP присваивает аргументы одноимённым свойствам через продвижение свойств конструктора.
    }

    public function __get(string $name): mixed
    {
        // PHP передаёт имя из выражения $invoice->amount. Для отсутствующего ключа возвращаем null.
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void
    {
        // При присваивании внешнему свойству PHP передаёт его имя и новое значение.
        // Записываем элемент объявленного массива. Свойство объекта с таким именем не создаётся.
        $this->data[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        // Сохраняем обычную семантику isset(). Для отсутствующего ключа и для null результат false.
        return isset($this->data[$name]);
    }

    public function __unset(string $name): void
    {
        // Удаляем один ключ. Если ключа уже нет, unset() завершается без ошибки.
        unset($this->data[$name]);
    }

    public function __call(string $name, array $arguments): mixed
    {
        // Обрабатываем только предусмотренное публичное имя. Опечатки дают понятную ошибку.
        if ($name !== 'process') {
            throw new BadMethodCallException("Неизвестный метод счёта: $name");
        }

        // PHP собрал аргументы в массив. Оператор ... передаёт каждый элемент отдельным аргументом.
        // Строковый ключ сохраняется как имя параметра, например description.
        return $this->processInvoice(...$arguments);
    }

    public static function __callStatic(string $name, array $arguments): mixed
    {
        if ($name !== 'process') {
            throw new BadMethodCallException("Неизвестный статический метод счёта: $name");
        }

        // У статического вызова нет $this. Создаём обработчик и вызываем его через __invoke().
        $processor = new ProcessInvoice();

        return $processor(...$arguments);
    }

    public function __toString(): string
    {
        // PHP использует эту строку при echo и явном приведении (string) $invoice.
        return 'Счёт №' . $this->id;
    }

    public function __debugInfo(): array
    {
        // var_dump() показывает эти ключи и значения. Для номера оставляем последние четыре символа.
        return [
            'id' => $this->id,
            'accountLastFour' => substr($this->accountNumber, -4),
        ];
    }

    private function processInvoice(string $description): string
    {
        // В этой демонстрации обработка счёта сводится к подготовке строки для вывода.
        return $this . ' — ' . $description;
    }
}
