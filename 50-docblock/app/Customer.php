<?php

declare(strict_types=1);

namespace App;

/**
 * Клиент учебной транзакции. Имя используется в подписи результата.
 */
class Customer
{
    public function __construct(public readonly string $name)
    {
        // Продвижение свойств объявляет и сразу заполняет поле name.
    }
}
