<?php

declare(strict_types=1);

// Определение сезона через выражение match.

function getSeasonMatch(int $month): string
{
    return match ($month) {
        12, 1, 2 => 'Зима',
        3, 4, 5 => 'Весна',
        6, 7, 8 => 'Лето',
        9, 10, 11 => 'Осень',
        default => 'Неправильный номер месяца',
    };
}

echo getSeasonMatch(3);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
