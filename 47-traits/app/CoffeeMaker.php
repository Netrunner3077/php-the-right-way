<?php

declare(strict_types=1);

namespace App;

/**
 * Базовый класс готовит обычный кофе.
 */
class CoffeeMaker
{
    public function makeCoffee(): string
    {
        // Наследники могут использовать эту реализацию через extends.
        return 'Обычный кофе';
    }
}
