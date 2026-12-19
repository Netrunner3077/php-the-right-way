<?php

declare(strict_types=1);

use App\App;
use App\Models\Invoice;
use App\Models\SignUp;
use App\Models\User;
use App\Router;

/**
 * Урок 65. Проверка общего подключения и взаимодействия моделей через CLI.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Запустите пример в терминале.');
}

try {
    $config = require __DIR__ . '/app/bootstrap.php';
    $app = new App(new Router(), ['uri' => '/', 'method' => 'GET'], $config);

    // 1. Три обращения через статический метод возвращают один объект DB.
    $db1 = App::db();
    $db2 = App::db();
    $db3 = App::db();
    var_dump($db1 === $db2, $db2 === $db3, $db1 === $db3);

    // 2. Проксированный вызов query() получает реальное соединение с MySQL.
    echo 'ID соединения: ', $db1->query('SELECT CONNECTION_ID()')->fetchColumn(), PHP_EOL;

    // 3. Две модели используют общее соединение, SignUp управляет транзакцией.
    $userModel = new User();
    $invoiceModel = new Invoice();
    $signUp = new SignUp($userModel, $invoiceModel);
    $email = 'model-' . bin2hex(random_bytes(6)) . '@example.com';

    $invoiceId = $signUp->register(
        ['email' => $email, 'name' => 'Model User'],
        ['amount' => '49.9500'],
    );

    // find() читает уже зафиксированную запись и возвращает ассоциативный массив.
    $invoice = $invoiceModel->find($invoiceId);
    printf("Счёт #%d | %s | %s\n", $invoice['id'], $invoice['amount'], $invoice['full_name']);

    // 4. LIKE получает шаблон поиска в качестве значения подготовленного параметра.
    $found = $userModel->searchByEmail($email);
    printf("Найдено пользователей: %d\n", count($found));
} catch (Throwable $exception) {
    fwrite(STDERR, "Не удалось выполнить урок. Проверьте конфигурацию и учебную базу.\n");
    exit(1);
}
