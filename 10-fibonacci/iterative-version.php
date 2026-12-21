<?php

declare(strict_types=1);

function getFibonacciIterative(int $n): array
{
    if ($n <= 0) {
        return [];
    }

    if ($n === 1) {
        return [0];
    }

    $previous = 0;
    $current = 1;
    $sequence = [$previous, $current];

    for ($i = 2; $i < $n; $i++) {
        $next = $previous + $current;
        $sequence[] = $next;
        $previous = $current;
        $current = $next;
    }

    return $sequence;
}

echo implode(', ', getFibonacciIterative(10));

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
