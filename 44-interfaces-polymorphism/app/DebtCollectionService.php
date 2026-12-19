<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

/**
 * Передаёт учебную сумму сборщику, который реализует общий контракт.
 */
class DebtCollectionService
{
    public function collectDebt(DebtCollector $collector, int $owedAmount): int
    {
        // Сервис проверяет вход перед вызовом любой реализации.
        if ($owedAmount < 0) {
            throw new InvalidArgumentException('Сумма долга должна быть неотрицательной.');
        }

        // PHP вызывает collect() у фактического объекта, переданного первым аргументом.
        return $collector->collect($owedAmount);
    }
}
