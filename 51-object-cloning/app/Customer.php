<?php

declare(strict_types=1);

namespace App;

/**
 * Данные клиента с изменяемым именем для проверки вложенного объекта.
 */
class Customer
{
    public function __construct(public string $name)
    {
        // PHP создаёт свойство name и записывает в него аргумент.
    }
}
