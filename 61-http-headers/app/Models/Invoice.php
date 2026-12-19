<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

/** Небольшая модель в памяти, демонстрирующая правило предметной области. */
final class Invoice
{
    public function __construct(public readonly int $amountInCents)
    {
        // Счёт с нулевой или отрицательной суммой создать нельзя.
        if ($amountInCents <= 0) {
            throw new InvalidArgumentException('Сумма должна быть положительной.');
        }
    }
}
