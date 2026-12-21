<?php

declare(strict_types=1);

function sumWithReduce(array $numbers): int|float
{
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
