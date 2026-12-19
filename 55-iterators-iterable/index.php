<?php

declare(strict_types=1);

use App\Invoice;
use App\InvoiceCollection;
use App\InvoiceIterator;

/**
 * Урок 55. Свойства объекта, протокол Iterator и перебор коллекции.
 */

require_once __DIR__ . '/app/Invoice.php';
require_once __DIR__ . '/app/InvoiceIterator.php';
require_once __DIR__ . '/app/Collection.php';
require_once __DIR__ . '/app/InvoiceCollection.php';

if (PHP_SAPI !== 'cli') {
    // Браузер выводит тот же текст, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

$invoices = [
    'first' => new Invoice(101, 1500),
    7 => new Invoice(102, 2500),
    'last' => new Invoice(103, 5000),
];

// 1. Обычный foreach видит у отдельного счёта публичное свойство id.
echo 'Видимые свойства счёта:', PHP_EOL;
foreach ($invoices['first'] as $name => $value) {
    echo $name, ' = ', $value, PHP_EOL;
}

// 2. Итератор выдаёт объекты счетов с их исходными ключами. true включает трассировку.
echo PHP_EOL, 'Обход через Iterator:', PHP_EOL;
foreach (new InvoiceIterator($invoices, true) as $key => $invoice) {
    echo $key, ' = счёт ', $invoice->id, ', ', $invoice->amountInCents(), ' центов', PHP_EOL;
}

// 3. Iterable разрешает передать массив или объект, который реализует Traversable.
function printKeys(iterable $values): void
{
    $keys = [];
    foreach ($values as $key => $value) {
        $keys[] = $key;
    }

    echo implode(', ', $keys), PHP_EOL;
}

$collection = new InvoiceCollection($invoices);
echo PHP_EOL, 'Ключи массива: ';
printKeys($invoices);
echo 'Ключи коллекции: ';
printKeys($collection);
echo 'Ключи при повторном обходе: ';
printKeys($collection);
echo 'Ключи ArrayIterator: ';
printKeys(new ArrayIterator($invoices));

// 4. Вложенный foreach получает свой ArrayIterator и не сбивает позицию внешнего.
echo PHP_EOL, 'Первый ключ внутреннего обхода для каждого внешнего:', PHP_EOL;
foreach ($collection as $outerKey => $outerInvoice) {
    foreach ($collection as $innerKey => $innerInvoice) {
        echo $outerKey, ' → ', $innerKey, PHP_EOL;
        break;
    }
}

// 5. Обычный объект и число не подходят типу iterable. Ошибки ловим для продолжения примера.
try {
    printKeys($invoices['first']);
} catch (TypeError) {
    echo PHP_EOL, 'Invoice без Traversable отклонён типом iterable.', PHP_EOL;
}

try {
    printKeys(25);
} catch (TypeError) {
    echo 'Число отклонено типом iterable.', PHP_EOL;
}
