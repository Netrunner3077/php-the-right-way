<?php

declare(strict_types=1);

use App\DB;
use App\Formatter;
use App\PaymentGateway\Paddle\Transaction;
use App\TransactionFactory;

/**
 * Урок 40. Статические свойства, методы и замыкания.
 */

// __DIR__ сохраняет корректные пути при запуске из корня репозитория.
require_once __DIR__ . '/app/Formatter.php';
require_once __DIR__ . '/app/PaymentGateway/Paddle/Transaction.php';
require_once __DIR__ . '/app/DB.php';
require_once __DIR__ . '/app/TransactionFactory.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет переносы строк в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. Статический метод можно вызвать до создания первого объекта.
echo 'До создания транзакций: ', Transaction::getCount(), PHP_EOL;
$first = new Transaction(25, 'Первая транзакция');
echo 'После первой транзакции: ', Transaction::getCount(), PHP_EOL;

// Остальные объекты меняют общий счётчик, сохраняя собственную сумму и описание.
$second = new Transaction(50, 'Вторая транзакция');
new Transaction(75, 'Третья транзакция');
new Transaction(100, 'Четвёртая транзакция');
new Transaction(125, 'Пятая транзакция');
echo 'После пяти транзакций: ', Transaction::getCount(), PHP_EOL;
echo $first->description, ' / ', $second->description, PHP_EOL;
echo 'Суммы двух объектов: ', $first->amount, ' и ', $second->amount, PHP_EOL;

// 2. Пять вызовов используют один DB. Конфигурация передаётся только в первый конструктор.
$db = DB::getInstance(['name' => 'demo']);
for ($call = 2; $call <= 4; $call++) {
    DB::getInstance(['name' => 'other']);
}
$sameDb = DB::getInstance(['name' => 'other']);
echo 'Первый и пятый вызовы вернули тот же объект: ', $db === $sameDb ? 'да' : 'нет', PHP_EOL;
echo 'Имя из первой конфигурации: ', $sameDb->getConfig()['name'], PHP_EOL;

// 3. Форматтер использует аргумент, а фабрика создаёт новый объект.
echo 'Формат суммы: ', Formatter::formatAmount(25), PHP_EOL;
$createdByFactory = TransactionFactory::make(35, 'Транзакция из фабрики');
echo 'Сумма из фабрики: ', $createdByFactory->amount, PHP_EOL;
echo 'Счётчик после фабрики: ', Transaction::getCount(), PHP_EOL;

// 4. Статическое замыкание в process() получает сумму и возвращает форматированную строку.
// implode() собирает элементы возвращённого массива в строку для вывода.
echo 'Результат process(): ', implode(', ', $first->process()), PHP_EOL;
echo 'Исходная сумма после process(): ', $first->amount, PHP_EOL;
