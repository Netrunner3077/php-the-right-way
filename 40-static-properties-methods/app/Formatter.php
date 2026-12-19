<?php

declare(strict_types=1);

namespace App;

/**
 * Форматирование суммы без состояния объекта.
 */
class Formatter
{
    public static function formatAmount(float $amount): string
    {
        // Два знака после точки и отсутствие разделителя тысяч дают предсказуемый вывод.
        return number_format($amount, 2, '.', '');
    }
}
