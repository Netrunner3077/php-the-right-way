<?php

declare(strict_types=1);

function findMaxWithWalk(array $numbers): int|float
{
    if ($numbers === []) {
        throw new InvalidArgumentException('Массив не должен быть пустым');
    }

    $max = reset($numbers);

    array_walk($numbers, function (int|float $number) use (&$max): void {
        if ($number > $max) {
            $max = $number;
        }
    });

    return $max;
}

echo findMaxWithWalk([15, 3, 27, 8, 19]);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
