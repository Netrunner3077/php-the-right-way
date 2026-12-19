<?php

declare(strict_types=1);

/**
 * Транзакция с суммой, описанием и необязательным клиентом.
 */
class Transaction
{
    public function __construct(
        // Модификатор private объявляет одноимённое свойство для каждого параметра.
        // PHP присваивает ему аргумент до выполнения тела конструктора.
        private float $amount,
        private string $description,
        // Если третий аргумент пропущен, свойство инициализируется значением null.
        private ?Customer $customer = null,
    ) {
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCustomer(): ?Customer
    {
        // Результат имеет тот же nullable-тип, что и свойство.
        return $this->customer;
    }
}
