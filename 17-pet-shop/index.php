<?php

declare(strict_types=1);

require_once __DIR__ . '/dog.php';
require_once __DIR__ . '/cat.php';
require_once __DIR__ . '/parrot.php';

$dog = new Dog('Бобик', 3);
$cat = new Cat('Мурзик', 2);
$parrot = new Parrot('Кеша', 1);

foreach ([$dog, $cat, $parrot] as $animal) {
    echo $animal->getInfo(), '<br>';
    echo $animal->makeSound(), '<br>';
}

echo '<hr>';

echo $dog->guardHouse(), '<br>';
echo $cat->catchMouse(), '<br>';
echo $parrot->repeatPhrase('Доброе утро!');

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
