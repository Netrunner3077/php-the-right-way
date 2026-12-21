<?php

declare(strict_types=1);

// Поиск наибольшего числа среди переменного количества аргументов.

function maxOfNumbers(int|float ...$numbers): int|float
{
    if ($numbers === []) {
        throw new InvalidArgumentException('Передайте хотя бы одно число');
    }

    // Оператор ... собирает аргументы в массив.
    $max = reset($numbers);

    foreach ($numbers as $number) {
        if ($number > $max) {
            $max = $number;
        }
    }

    return $max;
}

echo maxOfNumbers(12, 7, 20, 5), '<br>';
echo maxOfNumbers(-4, -2.5, -8), '<br>';
echo maxOfNumbers(9);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
