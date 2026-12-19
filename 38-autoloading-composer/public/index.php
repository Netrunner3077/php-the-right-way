<?php

/**
 * Автозагрузка собственных классов и пакета ramsey/uuid через Composer.
 */

declare(strict_types=1);

use App\PaymentGateway\Paddle\Transaction as PaddleTransaction;
use App\PaymentGateway\Stripe\Transaction as StripeTransaction;
use Ramsey\Uuid\UuidFactory;

// 1. Composer создаёт этот файл при установке зависимостей. Он регистрирует загрузчик.
// __DIR__ указывает на public/, поэтому ../ ведёт к vendor/ в папке урока.
require __DIR__ . '/../vendor/autoload.php';

// 2. При первом обращении Composer ищет оба класса под префиксом App\ в app/.
$paddleTransaction = new PaddleTransaction();
$stripeTransaction = new StripeTransaction();

// 3. Этот класс предоставляет пакет ramsey/uuid. Метод uuid4() создаёт случайный UUID версии 4.
$uuidFactory = new UuidFactory();
$id = $uuidFactory->uuid4();

// В браузере сохраняем те же переносы строк, что и при запуске из терминала.
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}

echo 'Paddle: ' . get_class($paddleTransaction) . PHP_EOL;
echo 'Stripe: ' . get_class($stripeTransaction) . PHP_EOL;
echo 'UUID v4: ' . $id->toString() . PHP_EOL;
