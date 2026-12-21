<?php

declare(strict_types=1);

$arr = [2, 4, 6, 8];

function arraySum(array $arr): int|float
{
    $sum = 0;

    foreach ($arr as $number) {
        $sum += $number;
    }

    return $sum;
}

echo arraySum($arr);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;