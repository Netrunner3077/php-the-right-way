<?php

declare(strict_types=1);

// Факториал через рекурсию.

function calculateFactorialRecursive(int $n): int|float
{
    if ($n < 0) {
        throw new InvalidArgumentException('Факториал отрицательного числа не определён');
    }

    // При n > 170 результат уже превышает диапазон float.
    if ($n > 170) {
        throw new OverflowException('Число слишком велико для вычисления факториала');
    }

    // Базовый случай завершает рекурсию.
    if ($n === 0 || $n === 1) {
        return 1;
    }

    // n! = n * (n - 1)!; при переполнении int PHP использует float.
    return $n * calculateFactorialRecursive($n - 1);
}

echo '5! = ' . calculateFactorialRecursive(5), '<br>';
echo '0! = ' . calculateFactorialRecursive(0);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
