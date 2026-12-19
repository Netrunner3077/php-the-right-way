<?php

declare(strict_types=1);

use App\App;
use App\Controllers\HomeController;
use App\Controllers\InvoiceController;
use App\Router;

/** Точка входа MVC-приложения урока 65. */

if (PHP_SAPI === 'cli') {
    echo 'Запустите локальный HTTP-сервер согласно README.md.', PHP_EOL;
    return;
}

define('VIEW_PATH', dirname(__DIR__) . '/views');

try {
    $config = require __DIR__ . '/../app/bootstrap.php';

    $router = new Router();
    $router
        ->get('/', [HomeController::class, 'index'])
        ->post('/register', [HomeController::class, 'register'])
        ->get('/invoice', [InvoiceController::class, 'show']);

    // Собираем сведения о запросе в точке входа и передаём их App.
    $app = new App($router, [
        'uri' => $_SERVER['REQUEST_URI'] ?? '/',
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
    ], $config);

    $app->run();
} catch (Throwable $exception) {
    // Ошибка конфигурации, подключения или необработанная ошибка запроса.
    // Не выводим DSN, пароль, SQL или трассировку в HTTP-ответ.
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="ru"><meta charset="UTF-8"><h1>Не удалось выполнить запрос.</h1></html>';
}
