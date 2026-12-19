<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

/** Форматирование данных транзакции для HTML и консольного вывода. */
final class TransactionFormatter
{
    public static function date(string $date): string
    {
        // В базе хранится ISO-дата, а на экране требуется формат Jan 4, 2021.
        return (new DateTimeImmutable($date))->format('M j, Y');
    }

    public static function amount(string $amount): string
    {
        // DECIMAL приходит из PDO строкой. Разделяем знак, целую и дробную части.
        $negative = str_starts_with($amount, '-');
        $unsigned = $negative ? substr($amount, 1) : $amount;
        [$whole, $fraction] = array_pad(explode('.', $unsigned, 2), 2, '00');

        // Добавляем запятые между группами цифр, сохраняя исходную точность числа.
        $whole = preg_replace('/\B(?=(?:[0-9]{3})+(?![0-9]))/', ',', $whole);

        return ($negative ? '-' : '') . '$' . $whole . '.' . str_pad($fraction, 2, '0');
    }

    public static function amountClass(string $amount): string
    {
        // Нулевой баланс нейтрален. Остальные CSS-классы определяются знаком.
        if ($amount === '0.00' || $amount === '0' || $amount === '-0.00') {
            return 'neutral';
        }

        return str_starts_with($amount, '-') ? 'expense' : 'income';
    }
}
