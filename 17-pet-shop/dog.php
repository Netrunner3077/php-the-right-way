<?php

declare(strict_types=1);

require_once __DIR__ . '/animal.php';
require_once __DIR__ . '/soundable.php';

class Dog extends Animal implements Soundable
{
    public function makeSound(): string
    {
        return 'Гав';
    }

    public function guardHouse(): string
    {
        return 'Собака охраняет дом';
    }
}
