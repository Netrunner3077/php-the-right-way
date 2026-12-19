<?php

declare(strict_types=1);

namespace App;

/**
 * Обработчик счёта с одной публичной операцией.
 */
class ProcessInvoice
{
    public function __invoke(Invoice $invoice, string $description): string
    {
        // Вызов $processor($invoice, 'Оплата') передаёт оба аргумента в этот метод.
        // Передаём работу счёту через учебное имя process, которое обрабатывает __call().
        return $invoice->process($description);
    }
}
