<?php

declare(strict_types=1);

use App\Customer;
use App\CustomerList;
use App\Transaction;

/**
 * Урок 50. DocBlock, встроенная типизация и документирование виртуальных членов.
 */

require_once __DIR__ . '/app/Customer.php';
require_once __DIR__ . '/app/CustomerList.php';
require_once __DIR__ . '/app/Transaction.php';

if (PHP_SAPI !== 'cli') {
    // Браузер выводит тот же текст, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. PHP видит array. PHPDoc уточняет, что внутри находятся экземпляры Customer.
$customers = new CustomerList([new Customer('Анна'), new Customer('Борис')]);
foreach ($customers->all() as $customer) {
    echo 'Клиент: ', $customer->name, PHP_EOL;
}

// 2. PHPDoc объясняет единицу суммы, смысл результата и причину исключения.
$transaction = new Transaction();
$customer = new Customer('Анна');
echo 'Первая обработка: ', ($transaction->process($customer, 2500) ? 'да' : 'нет'), PHP_EOL;
echo 'Повторная обработка: ', ($transaction->process($customer, 2500) ? 'да' : 'нет'), PHP_EOL;

// 3. Операции с виртуальными свойствами запускают __set() или __get().
$transaction->description = 'Заказ';
$transaction->note = 'Учебная операция';
echo 'Описание: ', $transaction->description, PHP_EOL;
echo 'Сумма: ', $transaction->amountInCents, PHP_EOL;

// 4. Вызовы ниже обрабатывают __call() и __callStatic().
echo $transaction->summary('Итог.'), PHP_EOL;
echo 'Статическое форматирование: ', Transaction::formatAmount(300), PHP_EOL;

// 5. Reflection возвращает текст комментария и отдельно сообщает реальный тип.
$method = new ReflectionMethod(Transaction::class, 'process');
$docComment = $method->getDocComment();
echo '@throws присутствует: ', (is_string($docComment) && str_contains($docComment, '@throws') ? 'да' : 'нет'), PHP_EOL;
echo 'Тип результата process(): ', $method->getReturnType(), PHP_EOL;
echo 'summary() объявлен как обычный метод: ', (method_exists($transaction, 'summary') ? 'да' : 'нет'), PHP_EOL;
