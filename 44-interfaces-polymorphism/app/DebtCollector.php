<?php

declare(strict_types=1);

namespace App;

/**
 * Контракт учебного сборщика задолженности.
 */
interface DebtCollector
{
    /**
     * Принимает неотрицательную сумму долга в центах.
     * Возвращает число собранных центов в пределах от нуля до исходной суммы.
     */
    public function collect(int $owedAmount): int;
}
