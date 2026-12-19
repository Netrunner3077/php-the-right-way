<?php

declare(strict_types=1);

use App\PaymentGateway\Paddle\Transaction;

/**
 * Урок 41. Закрытое состояние и публичная операция обработки транзакции.
 */

// Подключаем класс из папки урока независимо от текущей папки терминала.
require_once __DIR__ . '/app/PaymentGateway/Paddle/Transaction.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет переносы строк в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. Клиент передаёт сумму при создании объекта и вызывает только публичный метод.
$transaction = new Transaction(25);
echo $transaction->process(), PHP_EOL;

// 2. Для другой суммы создаём отдельный объект. Первая транзакция сохраняет свои данные.
$anotherTransaction = new Transaction(125);
echo $anotherTransaction->process(), PHP_EOL;
echo 'Повтор первой операции. ', $transaction->process(), PHP_EOL;

// 3. Сравнение поручаем классу. Он сам читает закрытые свойства двух экземпляров.
$sameAmount = new Transaction(25);
echo '25 и 25 совпадают: ', $transaction->hasSameAmountAs($sameAmount) ? 'да' : 'нет', PHP_EOL;
echo '25 и 125 совпадают: ', $transaction->hasSameAmountAs($anotherTransaction) ? 'да' : 'нет', PHP_EOL;
