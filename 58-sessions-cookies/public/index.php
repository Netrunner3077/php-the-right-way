<?php

declare(strict_types=1);

use App\Exception\RouteNotFoundException;
use App\Router;
use App\StateController;

/**
 * Урок 58. Сессия начинается до отправки заголовков и выполнения маршрута.
 */

require_once __DIR__ . '/../app/Exception/RouteNotFoundException.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/StateController.php';

if (PHP_SAPI === 'cli') {
    echo 'Запустите локальный HTTP-сервер согласно README.md.', PHP_EOL;
    return;
}

// Отдельное имя позволяет различать cookie этого урока и других локальных примеров.
session_name('LESSON58SESSID');
session_start([
    'use_strict_mode' => 1,
    'use_only_cookies' => 1,
    'cookie_lifetime' => 0,
    'cookie_path' => '/',
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// Все операции с заголовками, cookie и сессией выполняются до вывода HTML.
$router = new Router();
$router
    ->get('/', [StateController::class, 'index'])
    ->get('/invoices', [StateController::class, 'invoices'])
    ->post('/session/reset', [StateController::class, 'reset'])
    ->post('/cookie/set', [StateController::class, 'setCookie'])
    ->post('/cookie/delete', [StateController::class, 'deleteCookie']);

header('Content-Type: text/html; charset=UTF-8');
try {
    $body = $router->resolve($_SERVER['REQUEST_URI'] ?? '', $_SERVER['REQUEST_METHOD'] ?? '');
} catch (RouteNotFoundException) {
    http_response_code(404);
    $body = '<h1>Маршрут не найден.</h1>';
}

// Сохраняем изменения и освобождаем блокировку сессии перед отправкой ответа.
session_write_close();
echo '<!doctype html><html lang="ru"><head><meta charset="UTF-8">'
    . '<title>Урок 58</title></head><body>' . $body . '</body></html>';
