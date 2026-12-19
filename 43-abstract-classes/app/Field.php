<?php

declare(strict_types=1);

namespace App;

/**
 * Общие данные и контракт для полей формы.
 */
abstract class Field
{
    public function __construct(protected string $name)
    {
        // Продвижение свойств сохраняет имя поля. Оно доступно в наследниках.
    }

    // Конкретный наследник возвращает HTML-строку. Тело метода находится в наследнике.
    abstract public function render(): string;

    protected function escapedName(): string
    {
        // Экранируем кавычки и другие специальные символы перед вставкой в атрибут name.
        // ENT_SUBSTITUTE заменяет некорректные последовательности UTF-8.
        return htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
