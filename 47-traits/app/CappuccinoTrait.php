<?php

declare(strict_types=1);

namespace App;

/**
 * Программы капучинатора. Второй рецепт латте показывает конфликт имён при подключении трейтов.
 */
trait CappuccinoTrait
{
    public function makeCoffee(): string
    {
        // При импорте этот метод может заменить унаследованный CoffeeMaker::makeCoffee().
        return 'Кофе по программе капучинатора';
    }

    public function makeLatte(): string
    {
        // Имя совпадает с LatteTrait::makeLatte(). Класс должен решить, какой рецепт вызывать.
        return 'Латте по программе капучинатора';
    }

    private function makeCappuccino(): string
    {
        // По умолчанию метод доступен внутри класса, подключившего трейт.
        return 'Капучино';
    }
}
