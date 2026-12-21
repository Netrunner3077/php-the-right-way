<?php

declare(strict_types=1);

require_once __DIR__ . '/animal.php';
require_once __DIR__ . '/soundable.php';

class Parrot extends Animal implements Soundable
{
    public function makeSound(): string
    {
        return 'Привет!';
    }

    public function repeatPhrase(string $phrase): string
    {
        return $phrase;
    }
}
