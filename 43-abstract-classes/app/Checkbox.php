<?php

declare(strict_types=1);

namespace App;

/**
 * Флажок, который можно отметить или снять.
 */
class Checkbox extends Boolean
{
    public function render(): string
    {
        // Флажок наследует общий метод через промежуточный класс Boolean.
        $name = $this->escapedName();

        return <<<HTML
        <input type="checkbox" name="{$name}">
        HTML;
    }
}
