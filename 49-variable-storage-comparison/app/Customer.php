<?php

declare(strict_types=1);

namespace App;

/**
 * Вложенный объект, по которому сравниваются счета.
 */
class Customer
{
    public function __construct(public string $name)
    {
        // Имя участвует в сравнении двух экземпляров Customer через ==.
    }
}
