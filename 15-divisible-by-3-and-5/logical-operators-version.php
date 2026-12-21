<?php

declare(strict_types=1);

function checkDivisibilityLogical(int $number): string
{
    $divisibleBy3 = $number % 3 === 0;
    $divisibleBy5 = $number % 5 === 0;

    if (!($divisibleBy3 || $divisibleBy5)) {
        return (string) $number;
    }

    if ($divisibleBy3 && $divisibleBy5) {
        return 'Делится на 3 и на 5';
    }

    return $divisibleBy3 ? 'Делится на 3' : 'Делится на 5';
}

foreach ([15, 9, 10, 7] as $number) {
    echo "$number: " . checkDivisibilityLogical($number) . '<br>';
}

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
