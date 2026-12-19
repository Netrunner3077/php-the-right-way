<?php

declare(strict_types=1);

namespace App;

/**
 * Учебный счёт с суммой в целых центах и необязательным клиентом.
 */
class Invoice
{
    public function __construct(
        public int $amountInCents,
        public string $description,
        public ?Customer $customer = null,
    ) {
        // Продвижение свойств записывает аргументы в поля объекта.
    }
}
