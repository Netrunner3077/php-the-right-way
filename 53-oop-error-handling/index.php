<?php

declare(strict_types=1);

use App\Customer;
use App\Exception\MissingBillingInfoException;
use App\Invoice;

/**
 * Урок 53. Обработка исключений в примере со счётом.
 */

require_once __DIR__ . '/app/Customer.php';
require_once __DIR__ . '/app/Exception/MissingBillingInfoException.php';
require_once __DIR__ . '/app/Invoice.php';

if (PHP_SAPI !== 'cli') {
    // Браузер выводит тот же текст, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. Разным причинам отказа соответствуют разные действия вызывающего кода.
function processInvoice(Invoice $invoice, int $amountInCents): bool
{
    try {
        $invoice->process($amountInCents);

        // При успехе PHP вычисляет результат и выполняет finally перед выходом из функции.
        return true;
    } catch (InvalidArgumentException $exception) {
        // Сюда попадёт объект того исключения, которое выбросил process().
        echo 'Проверьте сумму. ', $exception->getMessage(), PHP_EOL;
        return false;
    } catch (MissingBillingInfoException $exception) {
        echo 'Укажите данные клиента. ', $exception->getMessage(), PHP_EOL;
        return false;
    } finally {
        // Здесь можно освободить ресурс. В уроке строка показывает порядок выполнения.
        echo 'finally: попытка завершена.', PHP_EOL;
    }
}

// 2. Прогоняем успех и обе причины отказа. Каждый вызов завершается своим finally.
$invoice = new Invoice(new Customer('Учебный адрес'));
$invoiceWithoutBillingInfo = new Invoice(new Customer());

echo 'Корректный счёт', PHP_EOL;
var_dump(processInvoice($invoice, 2500));

echo PHP_EOL, 'Недопустимая сумма', PHP_EOL;
var_dump(processInvoice($invoice, -2500));

echo PHP_EOL, 'Отсутствуют сведения клиента', PHP_EOL;
var_dump(processInvoice($invoiceWithoutBillingInfo, 2500));

// 3. Через | перечисляем типы, для которых подходит тот же блок обработки.
echo PHP_EOL, 'Общий перехват двух типов', PHP_EOL;
try {
    $invoiceWithoutBillingInfo->process(2500);
} catch (InvalidArgumentException | MissingBillingInfoException $exception) {
    echo $exception::class, ': ', $exception->getMessage(), PHP_EOL;
}

// 4. Ошибка встроенной функции относится к ветке Error и перехватывается как Throwable.
echo PHP_EOL, 'Исключение из встроенной функции', PHP_EOL;
try {
    array_rand([]);
} catch (Exception) {
    echo 'Обработчик Exception.', PHP_EOL;
} catch (Throwable $throwable) {
    echo 'Перехвачено как Throwable: ', $throwable::class, PHP_EOL;
}
