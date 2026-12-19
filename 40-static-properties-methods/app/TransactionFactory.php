<?php

declare(strict_types=1);

namespace App;

use App\PaymentGateway\Paddle\Transaction;

/**
 * Учебная фабрика, которая создаёт транзакцию по переданным аргументам.
 */
class TransactionFactory
{
    public static function make(float $amount, string $description): Transaction
    {
        // Фабричный метод вызывает конструктор при каждом обращении к make().
        return new Transaction($amount, $description);
    }
}
