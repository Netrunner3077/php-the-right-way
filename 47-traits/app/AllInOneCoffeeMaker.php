<?php

declare(strict_types=1);

namespace App;

/**
 * Универсальная кофемашина наследует один класс и подключает составной трейт.
 */
class AllInOneCoffeeMaker extends CoffeeMaker
{
    // Трейт приносит методы и настройку молока из LatteTrait и CappuccinoTrait.
    use MilkCoffeeTrait;
}
