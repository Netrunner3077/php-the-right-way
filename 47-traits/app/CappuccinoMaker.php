<?php

declare(strict_types=1);

namespace App;

/**
 * Капучинатор задаёт собственный рецепт обычного кофе и открывает приготовление капучино.
 */
class CappuccinoMaker extends CoffeeMaker
{
    use CappuccinoTrait {
        // Изменение действует в этом классе. Сам трейт по-прежнему объявляет метод как private.
        CappuccinoTrait::makeCappuccino as public;
    }

    public function makeCoffee(): string
    {
        // Собственный метод класса имеет приоритет над одноимённым методом трейта.
        return 'Кофе из CappuccinoMaker';
    }
}
