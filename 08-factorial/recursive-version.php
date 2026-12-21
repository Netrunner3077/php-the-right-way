<?php

declare(strict_types=1);

function calculateFactorialRecursive(int $n): int|float
{
    if ($n < 0) {
        throw new InvalidArgumentException('Факториал отрицательного числа не определён');
    }

    if ($n > 170) {
        throw new OverflowException('Число слишком велико для вычисления факториала');
    }

    if ($n === 0 || $n === 1) {
        return 1;
    }

    return $n * calculateFactorialRecursive($n - 1);
}

echo '5! = ' . calculateFactorialRecursive(5), '<br>';
echo '0! = ' . calculateFactorialRecursive(0);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
