<?php

declare(strict_types=1);

$n = 7;

function printMultiplicationTable(int $n): void {
    for ($i = 1; $i <= 10; $i++) {
        echo "$n &times; $i = " . ($n * $i) . ';' . '<br>';
    }
}

printMultiplicationTable($n);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;