<?php

declare(strict_types=1);

require_once __DIR__ . '/animal.php';
require_once __DIR__ . '/soundable.php';

class Cat extends Animal implements Soundable
{
    public function makeSound(): string
    {
        return 'Мяу';
    }

    public function catchMouse(): string
    {
        return 'Кот ловит мышь';
    }
}
