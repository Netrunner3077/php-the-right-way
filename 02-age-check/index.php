<?php 

declare(strict_types=1);

$age = 16;

function isAdult(int $age): bool {
    $result = $age >= 18;
    return $result;
}

echo isAdult($age) ? 'Совершеннолетний' : 'Несовершеннолетний';

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;