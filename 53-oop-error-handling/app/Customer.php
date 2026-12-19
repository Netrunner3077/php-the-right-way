<?php

declare(strict_types=1);

namespace App;

/** Хранит учебную строку с платёжными сведениями клиента. */
final class Customer
{
    // Продвижение свойств объявляет и заполняет закрытое свойство в конструкторе.
    // Если аргумента нет, пустая строка обозначает отсутствие сведений.
    public function __construct(private string $billingInfo = '')
    {
    }

    public function getBillingInfo(): string
    {
        return $this->billingInfo;
    }
}
