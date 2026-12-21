<?php

declare(strict_types=1);

// Определение сезона с ранним выходом из функции.

function getSeasonEarlyReturn(int $month): string
{
    if ($month < 1 || $month > 12) {
        return 'Неправильный номер месяца';
    }

    // После return остальные проверки не выполняются.
    if ($month === 12 || $month <= 2) {
        return 'Зима';
    }

    if ($month <= 5) {
        return 'Весна';
    }

    if ($month <= 8) {
        return 'Лето';
    }

    return 'Осень';
}

echo getSeasonEarlyReturn(3);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
