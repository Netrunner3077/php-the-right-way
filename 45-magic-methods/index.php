<?php

declare(strict_types=1);

use App\Invoice;
use App\ProcessInvoice;

/**
 * Урок 45. Магические методы для свойств, вызовов и вывода объекта.
 */

// Подключаем классы по путям от текущего файла. Урок запускается без Composer.
require_once __DIR__ . '/app/Invoice.php';
require_once __DIR__ . '/app/ProcessInvoice.php';

if (PHP_SAPI !== 'cli') {
    // Браузер покажет тот же текст с переносами строк, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

$invoice = new Invoice(7, '000000004321');

// 1. PHP вызывает __set() при записи и __get() при чтении виртуального свойства.
$invoice->amount = 0;
echo 'Сумма: ', $invoice->amount, PHP_EOL;

// 2. Для нуля isset() даёт true, а empty() тоже даёт true.
// При empty() PHP сначала проверяет __isset(), затем получает значение через __get().
echo 'isset для нуля: ', (isset($invoice->amount) ? 'да' : 'нет'), PHP_EOL;
echo 'empty для нуля: ', (empty($invoice->amount) ? 'да' : 'нет'), PHP_EOL;
$invoice->amount = 15;
echo 'empty для 15: ', (empty($invoice->amount) ? 'да' : 'нет'), PHP_EOL;

// Записанный null и удалённый ключ одинаково дают false при проверке isset().
$invoice->amount = null;
echo 'isset для null: ', (isset($invoice->amount) ? 'да' : 'нет'), PHP_EOL;
$invoice->amount = 15;
unset($invoice->amount);
echo 'isset после unset: ', (isset($invoice->amount) ? 'да' : 'нет'), PHP_EOL;

// 3. Обычный и статический вызовы запускают разные магические методы.
// Именованный аргумент description передаётся в приватный метод с тем же именем параметра.
echo '__call: ', $invoice->process(description: 'Оплата'), PHP_EOL;
echo '__callStatic: ', Invoice::process($invoice, 'Оплата'), PHP_EOL;

// 4. echo просит строку у __toString(). Начиная с PHP 8 такой объект реализует Stringable.
echo '__toString: ', $invoice, PHP_EOL;
echo 'Stringable: ', ($invoice instanceof Stringable ? 'да' : 'нет'), PHP_EOL;

// 5. Объект-обработчик вызывается со скобками, как функция.
$processor = new ProcessInvoice();
echo 'is_callable для обработчика: ', (is_callable($processor) ? 'да' : 'нет'), PHP_EOL;
echo '__invoke: ', $processor($invoice, 'Проверка'), PHP_EOL;

// 6. var_dump() показывает поля, которые возвращает __debugInfo().
echo '__debugInfo:', PHP_EOL;
var_dump($invoice);
