<?php

declare(strict_types=1);

$n = 15;

function checkDivisibility(int $n): string { 
    if ($n % 3 === 0 && $n % 5 === 0) {
        return "Делится на 3 и на 5";
    } elseif ($n % 3 === 0) {
        return "Делится на 3";
    } elseif ($n % 5 === 0) {
        return "Делится на 5";
    } else {
        return (string) $n;
    }
}

echo checkDivisibility($n);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;