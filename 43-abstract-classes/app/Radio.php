<?php

declare(strict_types=1);

namespace App;

/**
 * Радиокнопка как отдельный вид поля.
 */
class Radio extends Boolean
{
    public function render(): string
    {
        // При той же сигнатуре метод возвращает разметку радиокнопки.
        $name = $this->escapedName();

        return <<<HTML
        <input type="radio" name="{$name}">
        HTML;
    }
}
