<?php

declare(strict_types=1);

/**
 * Урок 36. Продвижение свойств и остановка цепочки на null.
 */

// __DIR__ сохраняет относительные пути при запуске из корня репозитория.
require_once __DIR__ . '/PaymentProfile.php';
require_once __DIR__ . '/Customer.php';
require_once __DIR__ . '/Transaction.php';

// Так переносы строк видны и в HTTP-ответе, и в консоли.
header('Content-Type: text/plain; charset=UTF-8');

// ---------------------------------------------------------------------
// 1. Свойства получают значения при создании транзакции.
// ---------------------------------------------------------------------

echo "1. Продвижение свойств\n";

// Третий аргумент пропущен, поэтому у транзакции пока нет клиента.
$withoutCustomer = new Transaction(5, 'Книги');
printf("%s: %.2F\n", $withoutCustomer->getDescription(), $withoutCustomer->getAmount());

// ---------------------------------------------------------------------
// 2. Два звена цепочки могут вернуть null.
// ---------------------------------------------------------------------

echo "\n2. Оператор ?->\n";

$withoutProfile = new Transaction(5, 'Книги', new Customer());
$withProfile = new Transaction(5, 'Книги', new Customer(new PaymentProfile(42)));

// Объект Transaction существует в каждом примере, поэтому первый вызов использует ->.
// Первый ?-> проверяет результат getCustomer(), второй проверяет getPaymentProfile().
echo 'Без клиента: ';
var_dump($withoutCustomer->getCustomer()?->getPaymentProfile()?->id);

echo 'Без профиля: ';
var_dump($withoutProfile->getCustomer()?->getPaymentProfile()?->id);

echo 'С профилем: ';
var_dump($withProfile->getCustomer()?->getPaymentProfile()?->id);

// ?? подставляет подпись вместо null. Оператор ?-> сам возвращает null.
$profileLabel = $withoutProfile->getCustomer()?->getPaymentProfile()?->id ?? 'Профиль отсутствует';
echo "Значение для вывода: {$profileLabel}\n";

// ---------------------------------------------------------------------
// 3. Короткое замыкание пропускает даже аргумент вызова.
// ---------------------------------------------------------------------

// Сообщение позволяет увидеть, была ли вызвана функция.
function createProfile(int $id): PaymentProfile
{
    echo "Создаём профиль {$id}\n";

    return new PaymentProfile($id);
}

echo "\n3. Вычисление аргументов\n";

// getCustomer() возвращает null. PHP пропускает и вызов метода, и createProfile(77).
echo "Транзакция без клиента\n";
$withoutCustomer->getCustomer()?->setPaymentProfile(createProfile(77));

// Здесь Customer существует. Функция создаёт профиль, а метод сохраняет его.
echo "Транзакция с клиентом\n";
$withoutProfile->getCustomer()?->setPaymentProfile(createProfile(88));
echo 'Новый идентификатор: ';
var_dump($withoutProfile->getCustomer()?->getPaymentProfile()?->id);
