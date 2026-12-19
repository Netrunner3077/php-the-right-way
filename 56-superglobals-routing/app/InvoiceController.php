<?php

declare(strict_types=1);

namespace App;

/** Два учебных обработчика запросов к счетам. */
final class InvoiceController
{
    public function index(): string
    {
        return 'Список счетов.';
    }

    public function create(): string
    {
        // Пока метод только показывает текст страницы. Сохранение формы появится в следующей теме.
        return 'Страница создания счёта.';
    }
}
