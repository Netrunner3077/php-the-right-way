<?php

declare(strict_types=1);

// Вывод чётных чисел с помощью шага цикла.

function evenNumbersWithStep(int $limit): void
{
    // Начинаем с 2. Прибавление 2 сохраняет чётность.
    for ($i = 2; $i <= $limit; $i += 2) {
        echo "$i ";
    }
}

evenNumbersWithStep(20);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
