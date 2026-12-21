<?php

declare(strict_types=1);

$arr = [1, 2, 3, 4, 5];

function joinArray(array $arr): string {
    return implode(' ', $arr);
}

echo joinArray($arr);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;