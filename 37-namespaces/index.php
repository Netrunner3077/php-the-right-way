<?php

declare(strict_types=1);

/**
 * Урок 37. Разрешение имён и импорты в исполняемом примере.
 */

// Групповой импорт раскрывается в два коротких имени из одного пространства.
use PaymentGateway\Paddle\{CustomerProfile, Transaction};
// Псевдоним оставляет имя Transaction доступным для Paddle.
use PaymentGateway\Stripe\Transaction as StripeTransaction;
// Префикс Notifications можно использовать в составных именах.
use Notification as Notifications;
use function PaymentGateway\Paddle\showNameResolution;
use const PaymentGateway\Paddle\GATEWAY;

// use задаёт имена на уровне файла. require_once загружает определения.
require_once __DIR__ . '/PaymentGateway/Paddle/CustomerProfile.php';
require_once __DIR__ . '/PaymentGateway/Paddle/Transaction.php';
require_once __DIR__ . '/PaymentGateway/Stripe/Transaction.php';
require_once __DIR__ . '/Notification/Email.php';
require_once __DIR__ . '/PaymentGateway/Paddle/names.php';

header('Content-Type: text/plain; charset=UTF-8');

// ---------------------------------------------------------------------
// 1. Два класса Transaction с разными полными именами.
// ---------------------------------------------------------------------

echo "1. Импорт класса и псевдоним\n";
$paddleTransaction = new Transaction();
$stripeTransaction = new StripeTransaction();

// get_class() возвращает фактическое имя класса объекта в PHP.
echo 'Paddle: ', get_class($paddleTransaction), "\n";
echo 'Stripe: ', get_class($stripeTransaction), "\n";
echo 'Групповой импорт: ', get_class(new CustomerProfile()), "\n";

// ---------------------------------------------------------------------
// 2. Имена в пространстве класса и импорт префикса.
// ---------------------------------------------------------------------

echo "\n2. Текущее и глобальное пространства\n";
echo 'Локальный класс: ', get_class($paddleTransaction->createCustomerProfile()), "\n";
echo 'Встроенный класс: ', get_class($paddleTransaction->createDate()), "\n";
echo 'Класс из другого пространства: ', get_class($paddleTransaction->createNotification()), "\n";
echo 'Полное имя: ', get_class(new \Notification\Email()), "\n";
echo 'Импорт префикса: ', get_class(new Notifications\Email()), "\n";

// ---------------------------------------------------------------------
// 3. Имена функций и констант.
// ---------------------------------------------------------------------

echo "\n3. Функции, константы и область действия use\n";
echo 'Импортированная константа: ', GATEWAY, "\n";

// Функция выполняется в том пространстве, в котором объявлена.
showNameResolution();
