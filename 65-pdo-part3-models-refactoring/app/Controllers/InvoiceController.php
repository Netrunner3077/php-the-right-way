<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Invoice;
use App\View;

/** Читает id из URL и показывает созданный счёт. */
final class InvoiceController
{
    public function show(): View
    {
        $rawId = $_GET['id'] ?? null;
        $id = is_string($rawId)
            ? filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;

        if ($id === false) {
            http_response_code(400);
            return View::make('error/400', ['message' => 'Укажите положительный целочисленный id счёта.']);
        }

        $invoice = (new Invoice())->find($id);

        if ($invoice === []) {
            http_response_code(404);
            return View::make('error/404', ['message' => 'Счёт не найден.']);
        }

        // Передаём одну строку результата в представление.
        return View::make('invoices/show', ['invoice' => $invoice]);
    }
}
