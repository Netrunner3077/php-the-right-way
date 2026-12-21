<?php

declare(strict_types=1);

// Проверка чётности с прямым возвратом результата сравнения.

function isEvenNumber(int $number): bool
{
    return $number % 2 === 0;
}

foreach ([7, 8, 0, -4, -3] as $number) {
    $result = isEvenNumber($number) ? 'Чётное' : 'Нечётное';
    echo "$number: $result<br>";
}

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
