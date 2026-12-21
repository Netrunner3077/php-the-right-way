<?php

declare(strict_types=1);

function evenNumbersWithStep(int $limit): void
{
    for ($i = 2; $i <= $limit; $i += 2) {
        echo "$i ";
    }
}

evenNumbersWithStep(20);

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
