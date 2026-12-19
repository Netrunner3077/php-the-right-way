<?php

declare(strict_types=1);

namespace App;

/**
 * Учебный сборщик с фиксированным результатом в 65% от суммы.
 */
class Rocky implements DebtCollector
{
    public function collect(int $owedAmount): int
    {
        // Разбиваем сумму на целые доллары и остаток в центах.
        // Так промежуточное умножение остаётся целочисленным даже для больших сумм.
        $wholeDollars = intdiv($owedAmount, 100);
        $remainingCents = $owedAmount % 100;

        // Каждый целый доллар даёт 65 центов. Долю от остатка округляем до ближайшего цента.
        return $wholeDollars * 65 + intdiv($remainingCents * 65 + 50, 100);
    }
}
