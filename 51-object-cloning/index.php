<?php

declare(strict_types=1);

use App\Customer;
use App\DraftInvoice;
use App\Invoice;

/**
 * Урок 51. Создание объекта, поверхностная копия и настройка клона.
 */

require_once __DIR__ . '/app/Customer.php';
require_once __DIR__ . '/app/Invoice.php';
require_once __DIR__ . '/app/DraftInvoice.php';

if (PHP_SAPI !== 'cli') {
    // Браузер выводит тот же текст, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. new по имени класса, new по объекту и фабрика вызывают конструктор.
$invoice = new Invoice(2500, new Customer('Анна'));
$fresh = new $invoice();
$fromFactory = Invoice::create();
echo 'Номера после new и фабрики: ', $invoice->id, ', ', $fresh->id, ', ', $fromFactory->id, PHP_EOL;
echo 'Суммы после new: ', $invoice->amountInCents, ' / ', $fresh->amountInCents, PHP_EOL;

// 2. Присваивание оставляет один экземпляр, а clone создаёт отдельный.
$same = $invoice;
echo 'После присваивания ===: ', ($invoice === $same ? 'да' : 'нет'), PHP_EOL;

$copy = clone $invoice;
echo 'После clone ===: ', ($invoice === $copy ? 'да' : 'нет'), PHP_EOL;
echo 'После clone ==: ', ($invoice == $copy ? 'да' : 'нет'), PHP_EOL;
echo 'Номера исходника и копии: ', $invoice->id, ' / ', $copy->id, PHP_EOL;
echo 'Вызовов конструктора после clone: ', Invoice::constructorCalls(), PHP_EOL;

// 3. Сумма копируется как значение. Поле customer указывает на общий вложенный объект.
$copy->amountInCents = 3000;
echo 'Суммы после редактирования копии: ', $invoice->amountInCents, ' / ', $copy->amountInCents, PHP_EOL;
echo 'Клиент общий: ', ($invoice->customer === $copy->customer ? 'да' : 'нет'), PHP_EOL;
$copy->customer->name = 'Анна П.';
echo 'Имя через исходник и копию: ', $invoice->customer->name, ' / ', $copy->customer->name, PHP_EOL;

// 4. __clone() меняет номер черновика и создаёт отдельный объект Customer.
$draft = new DraftInvoice(4000, new Customer('Борис'));
$draftCopy = clone $draft;
$draftCopy->customer->name = 'Борис К.';
echo 'Номера черновиков: ', $draft->id, ' / ', $draftCopy->id, PHP_EOL;
echo 'Клиент черновиков общий: ', ($draft->customer === $draftCopy->customer ? 'да' : 'нет'), PHP_EOL;
echo 'Имена в черновиках: ', $draft->customer->name, ' / ', $draftCopy->customer->name, PHP_EOL;
echo 'Всего вызовов конструктора счёта: ', Invoice::constructorCalls(), PHP_EOL;
