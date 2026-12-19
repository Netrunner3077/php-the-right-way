<?php

declare(strict_types=1);

/**
 * Учебная транзакция с суммой и описанием. Проценты применяются к текущей сумме.
 */
class Transaction
{
    // private ограничивает доступ к свойствам методами этого класса.
    // Типы определяют допустимые значения. Начальные значения задаёт конструктор.
    private float $amount;
    private string $description;

    public function __construct(float $amount, string $description)
    {
        // Слева свойства создаваемого объекта, справа параметры конструктора.
        $this->amount = $amount;
        $this->description = $description;
    }

    public function addTax(float $rate): Transaction
    {
        // Например, для 100 и ставки 8 получаем надбавку 8 и новую сумму 108.
        $this->amount += $this->amount * $rate / 100;

        // Возвращаем тот же объект, чтобы на результате можно было вызвать другой метод.
        return $this;
    }

    public function applyDiscount(float $rate): Transaction
    {
        // Скидка считается от текущей суммы. После налога 10% от 108 составят 10,8.
        $this->amount -= $this->amount * $rate / 100;

        return $this;
    }

    public function getAmount(): float
    {
        // Геттер возвращает число. Через него внешний код может прочитать сумму.
        return $this->amount;
    }

    public function __destruct()
    {
        // Эта строка нужна, чтобы увидеть момент уничтожения объекта.
        echo "Деструктор: {$this->description}\n";
    }
}
