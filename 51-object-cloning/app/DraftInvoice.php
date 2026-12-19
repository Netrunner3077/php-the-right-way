<?php

declare(strict_types=1);

namespace App;

/**
 * При копировании черновик получает новый номер и собственные данные клиента.
 */
class DraftInvoice extends Invoice
{
    public function __clone(): void
    {
        // К этому моменту PHP уже перенёс свойства. $this указывает на новый черновик.
        $this->id = self::nextId();

        // Копируем только выбранный вложенный объект. У счёта без клиента остаётся null.
        if ($this->customer !== null) {
            $this->customer = clone $this->customer;
        }
    }
}
