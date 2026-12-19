<?php

declare(strict_types=1);

namespace App;

/**
 * Счёт, который PHP сериализует по умолчанию.
 */
class PlainInvoice
{
    public function __construct(
        public int $id,
        protected int $amountInCents,
        private string $description,
    ) {
        // Разная видимость позволяет увидеть, как PHP записывает имена свойств.
    }

    public function description(): string
    {
        return $this->description;
    }
}
