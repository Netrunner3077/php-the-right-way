<?php

declare(strict_types=1);

namespace App;

/**
 * Агентство имитирует случайный результат в пределах от половины до всей суммы.
 */
class CollectionAgency implements DebtCollector
{
    public function collect(int $owedAmount): int
    {
        // intdiv() делит нацело. Для нечётной суммы добавляем оставшийся цент,
        // чтобы нижняя граница была не меньше половины долга.
        $minimum = intdiv($owedAmount, 2) + $owedAmount % 2;

        // mt_rand() принимает целые границы и может вернуть любую из них.
        return mt_rand($minimum, $owedAmount);
    }
}
