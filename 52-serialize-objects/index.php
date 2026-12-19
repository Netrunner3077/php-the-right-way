<?php

declare(strict_types=1);

use App\Invoice;
use App\LegacyInvoice;
use App\PlainInvoice;

/**
 * Урок 52. От формата простых значений до управляемого восстановления объекта.
 */

require_once __DIR__ . '/app/PlainInvoice.php';
require_once __DIR__ . '/app/LegacyInvoice.php';
require_once __DIR__ . '/app/Invoice.php';

if (PHP_SAPI !== 'cli') {
    // Браузер выводит тот же текст, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. Сериализуем учебные значения, созданные в этом скрипте.
$values = ['bool' => true, 'int' => 25, 'float' => 2.5, 'string' => 'PHP', 'array' => ['qty' => 2]];
foreach ($values as $type => $value) {
    echo $type, ': ', serialize($value), PHP_EOL;
}
$numbers = [1, 2, 3];
$restoredNumbers = unserialize(serialize($numbers), ['allowed_classes' => false]);
echo 'Массив восстановлен: ', ($restoredNumbers === $numbers ? 'да' : 'нет'), PHP_EOL;
echo 'Запись false: ', serialize(false), PHP_EOL;

// 2. PHP записывает имя класса и значения свойств. Нулевые байты показываем как \0.
$plain = new PlainInvoice(7, 2500, 'Заказ');
$plainBytes = serialize($plain);
echo 'Обычная запись: ', str_replace("\0", '\\0', $plainBytes), PHP_EOL;
// Для восстановления используем исходную строку, которую только что сформировали.
$plainCopy = unserialize($plainBytes, ['allowed_classes' => [PlainInvoice::class]]);
echo 'Описание из восстановленного объекта: ', $plainCopy->description(), PHP_EOL;
echo 'Обычная копия ==: ', ($plainCopy == $plain ? 'да' : 'нет'), PHP_EOL;
echo 'Обычная копия ===: ', ($plainCopy === $plain ? 'да' : 'нет'), PHP_EOL;

// 3. __sleep() отбирает поля, а __wakeup() восстанавливает вычисляемое свойство.
$legacyBytes = serialize(new LegacyInvoice(8, 3200));
echo 'Запись __sleep(): ', $legacyBytes, PHP_EOL;
$legacyCopy = unserialize($legacyBytes, ['allowed_classes' => [LegacyInvoice::class]]);
echo 'Подпись после __wakeup(): ', $legacyCopy->preview(), PHP_EOL;

// 4. __serialize() задаёт структуру, а __unserialize() заполняет восстановленный экземпляр.
$invoice = new Invoice(9, 4500, 'invoice-demo', 'Заметка на время запроса');
$bytes = serialize($invoice);
echo 'Запись __serialize(): ', $bytes, PHP_EOL;
$restored = unserialize($bytes, ['allowed_classes' => [Invoice::class]]);
echo 'Восстановлены номер, сумма и метка: ', $restored->id, ', ', $restored->amountInCents, ', ', $restored->label, PHP_EOL;
echo 'Примечание пустое: ', ($restored->runtimeNote === '' ? 'да' : 'нет'), PHP_EOL;
