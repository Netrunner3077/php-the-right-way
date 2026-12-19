<?php

declare(strict_types=1);

namespace App;

/**
 * Обычное текстовое поле.
 */
class Text extends Field
{
    public function render(): string
    {
        // Общий метод принадлежит Field, а тип поля задаётся здесь.
        $name = $this->escapedName();

        return <<<HTML
        <input type="text" name="{$name}">
        HTML;
    }
}
