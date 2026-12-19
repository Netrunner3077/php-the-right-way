<?php

declare(strict_types=1);

namespace App;

/**
 * Общий рецепт латте и настройка молока для экземпляра кофемашины.
 */
trait LatteTrait
{
    // PHP добавляет свойство в класс, использующий трейт. У каждого объекта своё значение.
    protected string $milkType = 'цельное молоко';

    public function makeLatte(): string
    {
        // Внутри метода $this указывает на объект кофемашины.
        return 'Латте — ' . $this->milkType;
    }

    public function setMilkType(string $milkType): static
    {
        // Меняем настройку только у текущего объекта. Тип static учитывает его класс.
        $this->milkType = $milkType;

        // Возвращаем тот же объект, чтобы следом можно было вызвать makeLatte().
        return $this;
    }
}
