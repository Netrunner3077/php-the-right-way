<?php

declare(strict_types=1);

/**
 * Файл app/helpers.php
 * Утилиты для форматирования вывода.
 */

function formatDollarAmount(float $amount): string {
    $isNegative = $amount < 0;
    // number_format форматирует число с разделителями тысяч: 1000 -> 1,000.00
    // abs() берет модуль, чтобы знак минуса не дублировался
    return ($isNegative ? "-" : "") . '$' . number_format(abs($amount), 2);
}

function formatDate(string $date): string {
    // strtotime преобразует "01/04/2021" в метку времени
    // date форматирует её как "Jan 4, 2021"
    return date('M j, Y', strtotime($date));
} // <-- ВОТ ЭТУ СКОБКУ ТЫ ЗАБЫЛ!