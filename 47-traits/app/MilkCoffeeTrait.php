<?php

declare(strict_types=1);

namespace App;

/**
 * Объединяет две программы кофемашины и задаёт их публичные имена.
 */
trait MilkCoffeeTrait
{
    use LatteTrait;
    use CappuccinoTrait {
        // Имя makeLatte получает реализация из LatteTrait.
        LatteTrait::makeLatte insteadof CappuccinoTrait;

        // as добавляет второе имя для реализации, исключённой под исходным именем.
        CappuccinoTrait::makeLatte as makeAlternativeLatte;

        // Если после as указать только модификатор, исходное имя сохранится, а видимость изменится.
        CappuccinoTrait::makeCappuccino as public;
    }
}
