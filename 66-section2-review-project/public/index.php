<?php

declare(strict_types=1);

use App\App;
use App\Controllers\TransactionController;
use App\Router;

/** Веб-точка входа итогового приложения импорта CSV. */

if (PHP_SAPI === 'cli') {
    echo 'Запустите локальный HTTP-сервер согласно README.md.', PHP_EOL;
    return;
}

define('VIEW_PATH', dirname(__DIR__) . '/views');

try {
    $config = require __DIR__ . '/../app/bootstrap.php';

    // Маршруты чтения таблицы и загрузки CSV имеют разные HTTP-методы.
    $router = new Router();
    $router
        ->get('/', [TransactionController::class, 'index'])
        ->get('/transactions', [TransactionController::class, 'index'])
        ->post('/transactions/import', [TransactionController::class, 'import']);

    $app = new App($router, [
        'uri' => $_SERVER['REQUEST_URI'] ?? '/',
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
    ], $config);

    $app->run();
} catch (Throwable $exception) {
    // Ошибки подключения, SQL и конфигурации не должны раскрывать секреты в HTML.
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="ru"><meta charset="UTF-8">'
        . '<h1>Не удалось выполнить запрос.</h1></html>';
}
