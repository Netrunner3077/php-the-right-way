<?php

declare(strict_types=1);

namespace App;

/** У счёта есть публичный номер и доступная через метод сумма. */
final class Invoice
{
    // Номер попадёт в обычный foreach по объекту. Закрытое свойство суммы доступно только внутри класса.
    public function __construct(
        public readonly int $id,
        private readonly int $amountInCents,
    ) {
    }

    public function amountInCents(): int
    {
        return $this->amountInCents;
    }
}
