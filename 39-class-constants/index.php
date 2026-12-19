<?php

declare(strict_types=1);

use App\Enums\Status;
use App\PaymentGateway\Paddle\Transaction;

/**
 * Урок 39. Константы класса, проверка статуса и независимое состояние объектов.
 */

// Подключаем определения классов. __DIR__ привязывает пути к папке урока.
require_once __DIR__ . '/app/Enums/Status.php';
require_once __DIR__ . '/app/PaymentGateway/Paddle/Transaction.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет переносы строк в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. Оператор :: даёт доступ к константе класса без создания объекта.
echo 'Код оплаченной транзакции: ', Status::PAID, PHP_EOL;

// 2. Каждый объект хранит собственное состояние. ::class возвращает полное имя класса.
$transaction = new Transaction();
$anotherTransaction = new Transaction();
echo 'Имя класса: ', Transaction::class, PHP_EOL;
echo 'Класс объекта: ', $transaction::class, PHP_EOL;
echo 'Начальный статус: ', $transaction->getStatusLabel(), PHP_EOL;

// 3. setStatus() возвращает текущий объект, поэтому на нём можно сразу вызвать getStatusLabel().
$label = $transaction->setStatus(Status::PAID)->getStatusLabel();
echo 'После оплаты: ', $label, PHP_EOL;
echo 'Статус второй транзакции: ', $anotherTransaction->getStatusLabel(), PHP_EOL;

// 4. Намеренная опечатка показывает, зачем проверять саму строку.
try {
    $transaction->setStatus('padi');
} catch (InvalidArgumentException $exception) {
    // Перехватываем исключение, чтобы скрипт мог вывести сохранившееся состояние.
    echo $exception->getMessage(), PHP_EOL;
}

echo 'Статус после ошибки: ', $transaction->getStatusLabel(), PHP_EOL;
