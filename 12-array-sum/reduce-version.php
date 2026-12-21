<?php

declare(strict_types=1);

// Сумма элементов через array_reduce().

/** @param array<int|float> $numbers */
function sumWithReduce(array $numbers): int|float
{
    // Начальное значение аккумулятора равно нулю, в том числе для пустого массива.
    return array_reduce(
        $numbers,
        function (int|float $sum, int|float $number): int|float {
            return $sum + $number;
        },
        0
    );
}

echo sumWithReduce([2, 4, 6, 8]);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
