<?php

declare(strict_types=1);

function buildMultiplicationMatrix(): array
{
    $matrix = [];

    for ($row = 1; $row <= 10; $row++) {
        $values = [];

        for ($column = 1; $column <= 10; $column++) {
            $values[] = $row * $column;
        }

        $matrix[] = $values;
    }

    return $matrix;
}

$matrix = buildMultiplicationMatrix();

$isBrowser = PHP_SAPI !== 'cli';

if ($isBrowser) {
    echo '<pre>';
}

foreach ($matrix as $row) {
    echo implode("\t", $row) . PHP_EOL;
}

if ($isBrowser) {
    echo '</pre>';
    echo '<hr>';
    echo 'Версия PHP: ' . PHP_VERSION;
}
