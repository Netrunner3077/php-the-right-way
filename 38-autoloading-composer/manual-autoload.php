<?php

/**
 * Ручная автозагрузка двух классов Transaction без Composer.
 */

declare(strict_types=1);

use App\PaymentGateway\Paddle\Transaction as PaddleTransaction;
use App\PaymentGateway\Stripe\Transaction as StripeTransaction;

// 1. PHP передаёт сюда полное имя ещё не объявленного класса при обращении к нему.
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';

    // Классы других пакетов могут обслуживать следующие загрузчики в очереди.
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    // Отбрасываем App\, а остальные части имени превращаем в путь внутри app/.
    $relativeClass = substr($class, strlen($prefix));
    $path = __DIR__ . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    // __DIR__ указывает на папку этого файла даже при запуске из корня репозитория.
    // Проверяем наличие файла, чтобы пропустить незнакомый класс без предупреждения.
    if (is_file($path)) {
        require $path;
    }
});

// 2. use задаёт псевдонимы, а попытка создать объекты запускает автозагрузку.
$paddleTransaction = new PaddleTransaction();
$stripeTransaction = new StripeTransaction();

// get_class() возвращает полное имя класса уже созданного объекта.
echo 'Paddle: ' . get_class($paddleTransaction) . PHP_EOL;
echo 'Stripe: ' . get_class($stripeTransaction) . PHP_EOL;
