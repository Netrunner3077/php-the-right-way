<?php

declare(strict_types=1);

function evenNumbersUpTo(int $number): void {
    for ($i = 1; $i <= $number; $i++) {
        echo $i % 2 == 0 ? "{$i}" . " " : false;
    }
}

evenNumbersUpTo(number: 20);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;