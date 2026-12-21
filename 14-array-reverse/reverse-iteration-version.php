<?php

declare(strict_types=1);

// Переворот массива обходом в обратном порядке.

function reverseArrayByIteration(array $array): array
{
    // Получаем последовательные индексы даже при исходных строковых ключах.
    $values = array_values($array);
    $result = [];

    for ($i = count($values) - 1; $i >= 0; $i--) {
        $result[] = $values[$i];
    }

    return $result;
}

echo implode(', ', reverseArrayByIteration([1, 2, 3, 4, 5]));

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
