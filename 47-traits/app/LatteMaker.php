<?php

declare(strict_types=1);

namespace App;

/**
 * Кофемашина наследует рецепт обычного кофе и получает рецепт латте из трейта.
 */
class LatteMaker extends CoffeeMaker
{
    // Здесь use добавляет реализацию в класс. Вне класса use служит для импорта имён.
    use LatteTrait;
}
