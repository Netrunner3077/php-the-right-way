<?php

declare(strict_types=1);

use App\Customer;
use App\CustomInvoice;
use App\Invoice;

/**
 * Урок 49. Равенство свойств, идентичность объектов и семантика присваивания.
 */

require_once __DIR__ . '/app/Customer.php';
require_once __DIR__ . '/app/Invoice.php';
require_once __DIR__ . '/app/CustomInvoice.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет русские подписи и переносы строк в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

function showComparison(string $label, Invoice $left, Invoice $right): void
{
    // Один вывод для двух разных проверок. «Да» соответствует true, «нет» — false.
    echo $label, ': == ', ($left == $right ? 'да' : 'нет'),
        ', === ', ($left === $right ? 'да' : 'нет'), PHP_EOL;
}

// 1. Каждый вызов new создаёт отдельный объект. Сначала меняется сумма, затем класс.
$first = new Invoice(2500, 'Заказ');
$second = new Invoice(10_000, 'Заказ');
$equal = new Invoice(2500, 'Заказ');
$custom = new CustomInvoice(2500, 'Заказ');

showComparison('Разные суммы', $first, $second);
showComparison('Одинаковые поля', $first, $equal);
showComparison('Родитель и наследник', $first, $custom);

// 2. Присваивание копирует идентификатор. Теперь обе переменные указывают на один объект.
$same = $first;
showComparison('После присваивания', $first, $same);
echo 'Идентификаторы совпадают: ', (spl_object_id($first) === spl_object_id($same) ? 'да' : 'нет'), PHP_EOL;

// Изменяем объект через $same. Чтение через $first видит то же свойство.
$same->amountInCents = 25_000;
echo 'Сумма через обе переменные: ', $first->amountInCents, ' / ', $same->amountInCents, PHP_EOL;

// Присваиваем переменной $same другой объект. В $first остаётся прежний идентификатор.
$same = new Invoice(100, 'Другой заказ');
echo 'Сумма после переназначения: ', $first->amountInCents, ' / ', $same->amountInCents, PHP_EOL;

// 3. Оператор =& связывает сами переменные. Перезапись через одну видна через обе.
$alias =& $first;
$alias = new Invoice(500, 'Замена через ссылку');
echo 'Сумма после записи через ссылку: ', $first->amountInCents, ' / ', $alias->amountInCents, PHP_EOL;
unset($alias); // Удаляем только имя $alias, а объект остаётся доступен через $first.

// 4. При == PHP сравнивает значения полей вложенных объектов Customer.
$withCustomer = new Invoice(2500, 'Заказ', new Customer('Анна'));
$withEqualCustomer = new Invoice(2500, 'Заказ', new Customer('Анна'));
$withDifferentCustomer = new Invoice(2500, 'Заказ', new Customer('Борис'));

showComparison('Равные вложенные клиенты', $withCustomer, $withEqualCustomer);
showComparison('Разные вложенные клиенты', $withCustomer, $withDifferentCustomer);
