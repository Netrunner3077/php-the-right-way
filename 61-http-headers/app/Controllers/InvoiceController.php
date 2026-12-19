<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Invoice;
use App\View;
use InvalidArgumentException;

/** Принимает данные запроса, создаёт модель и выбирает представление результата. */
final class InvoiceController
{
    public function index(): View
    {
        return View::make('invoices/index');
    }

    public function create(): View
    {
        return View::make('invoices/create');
    }

    public function store(): View
    {
        $rawAmount = $_POST['amount'] ?? null;
        $amount = is_string($rawAmount) ? filter_var($rawAmount, FILTER_VALIDATE_INT) : false;
        if ($amount === false) {
            http_response_code(400);
            return View::make('invoices/result', ['message' => 'Введите целую сумму в центах.']);
        }

        try {
            // Модель проверяет правило счета независимо от способа получения данных.
            $invoice = new Invoice($amount);
        } catch (InvalidArgumentException $exception) {
            http_response_code(400);
            return View::make('invoices/result', ['message' => $exception->getMessage()]);
        }

        // Передаём в шаблон только явно выбранные параметры. Модель живёт в рамках этого запроса.
        return View::make('invoices/result', ['invoice' => $invoice]);
    }
}
