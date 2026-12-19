<?php

declare(strict_types=1);

use App\AllInOneCoffeeMaker;
use App\CappuccinoMaker;
use App\CoffeeMaker;
use App\LatteMaker;

/**
 * Урок 47. Подключение трейтов, приоритет методов и разрешение конфликтов имён.
 */

// Сначала подключаем родителя и исходные трейты, затем составной трейт и классы.
require_once __DIR__ . '/app/CoffeeMaker.php';
require_once __DIR__ . '/app/LatteTrait.php';
require_once __DIR__ . '/app/CappuccinoTrait.php';
require_once __DIR__ . '/app/MilkCoffeeTrait.php';
require_once __DIR__ . '/app/LatteMaker.php';
require_once __DIR__ . '/app/CappuccinoMaker.php';
require_once __DIR__ . '/app/AllInOneCoffeeMaker.php';

if (PHP_SAPI !== 'cli') {
    // Браузер покажет тот же UTF-8-текст с переносами строк, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

$coffeeMaker = new CoffeeMaker();
$latteMaker = new LatteMaker();
$cappuccinoMaker = new CappuccinoMaker();
$allInOne = new AllInOneCoffeeMaker();

// 1. Сравниваем унаследованный метод, метод трейта и метод самого класса.
echo 'CoffeeMaker: ', $coffeeMaker->makeCoffee(), PHP_EOL;
echo 'LatteMaker: ', $latteMaker->makeCoffee(), PHP_EOL;
echo 'AllInOneCoffeeMaker: ', $allInOne->makeCoffee(), PHP_EOL;
echo 'CappuccinoMaker: ', $cappuccinoMaker->makeCoffee(), PHP_EOL;

// 2. Составной трейт сохраняет два рецепта латте под разными именами.
echo 'Основной рецепт: ', $allInOne->makeLatte(), PHP_EOL;
echo 'Дополнительный рецепт: ', $allInOne->makeAlternativeLatte(), PHP_EOL;

// 3. Оба класса открыли private-метод трейта для вызова извне.
echo 'Капучино из двух машин: ', $cappuccinoMaker->makeCappuccino(), ' / ', $allInOne->makeCappuccino(), PHP_EOL;

// 4. Меняем свойство только у latteMaker и вызываем метод на том же объекте.
echo 'LatteMaker после настройки: ', $latteMaker->setMilkType('овсяное молоко')->makeLatte(), PHP_EOL;
echo 'AllInOneCoffeeMaker после настройки LatteMaker: ', $allInOne->makeLatte(), PHP_EOL;
