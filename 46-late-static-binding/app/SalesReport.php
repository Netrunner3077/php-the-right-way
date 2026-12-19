<?php

declare(strict_types=1);

namespace App;

/**
 * Отчёт о продажах со своими значениями и реализацией метода prefix().
 */
class SalesReport extends Report
{
    protected const KIND = 'отчёт о продажах';

    // Экземпляр SalesReport получает новое начальное значение свойства name.
    protected string $name = 'Продажи';

    // Переобъявляем свойство и получаем отдельное статическое значение для SalesReport.
    protected static string $defaultName = 'Продажи';

    protected static function prefix(): string
    {
        // Базовый label() получает этот префикс через static::prefix() при вызове через SalesReport.
        return 'Месячный ';
    }
}
