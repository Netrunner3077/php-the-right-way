<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;
use InvalidArgumentException;
use LogicException;

/**
 * Учебная транзакция с виртуальными свойствами и методами.
 *
 * @property string $description Краткое описание операции.
 * @property-read int $amountInCents Зафиксированная сумма. До обработки равна нулю.
 * @property-write string $note Примечание, которое добавляется в сводку.
 * @method string summary(string $prefix) Возвращает сводку с указанным префиксом.
 * @method static string formatAmount(int $amountInCents) Возвращает сумму с подписью единицы.
 */
class Transaction
{
    private ?Customer $customer = null;
    private int $amountInCents = 0;
    private string $description = '';
    private string $note = '';

    /**
     * Сохраняет данные первой успешной обработки в экземпляре.
     *
     * @param int $amountInCents Сумма в целых центах, строго больше нуля.
     * @return bool True при первой обработке, false при повторной с допустимой суммой.
     * @throws InvalidArgumentException Если сумма меньше единицы.
     */
    public function process(Customer $customer, int $amountInCents): bool
    {
        if ($amountInCents <= 0) {
            throw new InvalidArgumentException('Сумма должна быть положительной.');
        }

        // Заполненное поле клиента означает, что транзакция уже обработана.
        if ($this->customer !== null) {
            return false;
        }

        $this->customer = $customer;
        $this->amountInCents = $amountInCents;

        return true;
    }

    public function __get(string $name): mixed
    {
        // Теги класса описывают эти имена. Доступ определяет этот обработчик.
        return match ($name) {
            'description' => $this->description,
            'amountInCents' => $this->amountInCents,
            default => throw new LogicException("Свойство $name недоступно для чтения."),
        };
    }

    public function __set(string $name, mixed $value): void
    {
        // Только эти два поля принимают присваивание извне. Их типы PHP проверяет при записи.
        match ($name) {
            'description' => $this->description = $value,
            'note' => $this->note = $value,
            default => throw new LogicException("Свойство $name недоступно для записи."),
        };
    }

    public function __call(string $name, array $arguments): mixed
    {
        if ($name !== 'summary') {
            throw new BadMethodCallException("Неизвестный метод $name.");
        }

        // ... передаёт аргументы в обычный типизированный метод.
        return $this->buildSummary(...$arguments);
    }

    public static function __callStatic(string $name, array $arguments): mixed
    {
        if ($name !== 'formatAmount') {
            throw new BadMethodCallException("Неизвестный статический метод $name.");
        }

        return self::amountLabel(...$arguments);
    }

    private function buildSummary(string $prefix): string
    {
        $customerName = $this->customer?->name ?? 'клиент не указан';
        $amount = self::amountLabel($this->amountInCents);
        $note = $this->note === '' ? '' : ". $this->note";

        return "$prefix $this->description — $customerName, $amount$note";
    }

    private static function amountLabel(int $amountInCents): string
    {
        return "$amountInCents центов";
    }
}
