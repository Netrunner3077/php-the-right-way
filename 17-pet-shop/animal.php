<?php

declare(strict_types=1);

// Базовый класс хранит общие свойства домашних животных.

class Animal
{
    protected string $name;
    protected int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function getInfo(): string
    {
        return "Имя: {$this->name}, Возраст: {$this->age}";
    }
}
