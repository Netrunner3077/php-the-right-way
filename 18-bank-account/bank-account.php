<?php

declare(strict_types=1);

// Банковский счёт с обработкой недопустимых операций.

class BankAccount
{
    private float $balance;

    public function __construct(float $balance)
    {
        if (!is_finite($balance) || $balance < 0) {
            throw new InvalidArgumentException('Начальный баланс должен быть конечным и неотрицательным');
        }

        $this->balance = $balance;
    }

    public function deposit(float $amount): void
    {
        if (!is_finite($amount) || $amount <= 0) {
            throw new InvalidArgumentException('Сумма пополнения должна быть положительным конечным числом');
        }

        // Проверяем новый баланс до изменения свойства.
        $newBalance = $this->balance + $amount;

        if (!is_finite($newBalance)) {
            throw new OverflowException('Превышен допустимый размер баланса');
        }

        $this->balance = $newBalance;
    }

    public function withdraw(float $amount): void
    {
        if (!is_finite($amount) || $amount <= 0) {
            throw new InvalidArgumentException('Сумма снятия должна быть положительным конечным числом');
        }

        if ($amount > $this->balance) {
            throw new RuntimeException('Недостаточно средств на счёте');
        }

        $this->balance -= $amount;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}
