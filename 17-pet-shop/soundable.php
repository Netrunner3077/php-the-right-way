<?php

declare(strict_types=1);

// Общий интерфейс для животных, издающих звуки.

interface Soundable
{
    public function makeSound(): string;
}
