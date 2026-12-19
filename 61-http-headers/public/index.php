<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\InvoiceController;
use App\Exception\RouteNotFoundException;
use App\Exception\ViewNotFoundException;
use App\Router;
use App\View;

/**
 * Урок 61. Статус ответа, заголовки, перенаправление и скачивание.
 */

require_once __DIR__ . '/../app/Exception/RouteNotFoundException.php';
require_once __DIR__ . '/../app/Exception/ViewNotFoundException.php';
require_once __DIR__ . '/../app/View.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/Models/Invoice.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/InvoiceController.php';

if (PHP_SAPI === 'cli') {
    echo 'Запустите локальный HTTP-сервер согласно README.md.', PHP_EOL;
    return;
}

define('VIEW_PATH', dirname(__DIR__) . '/views');
define('STORAGE_PATH', dirname(__DIR__) . '/storage');
define('RESOURCE_PATH', dirname(__DIR__) . '/resources');

$router = new Router();
$router
    ->get('/', [HomeController::class, 'index'])
    ->post('/upload', [HomeController::class, 'upload'])
    ->get('/redirect', [HomeController::class, 'redirect'])
    ->get('/headers', [HomeController::class, 'headers'])
    ->get('/download', [HomeController::class, 'download'])
    ->get('/invoices', [InvoiceController::class, 'index'])
    ->get('/invoices/create', [InvoiceController::class, 'create'])
    ->post('/invoices/create', [InvoiceController::class, 'store']);

try {
    // Результат может быть строкой или объектом View. Преобразуем его до начала HTTP-вывода.
    $body = (string) $router->resolve($_SERVER['REQUEST_URI'] ?? '', $_SERVER['REQUEST_METHOD'] ?? '');
} catch (RouteNotFoundException) {
    http_response_code(404);
    $body = View::make('error/404')->render();
} catch (ViewNotFoundException) {
    http_response_code(500);
    $body = '<h1>Представление недоступно.</h1>';
}

header('Content-Type: text/html; charset=UTF-8');
echo '<!doctype html><html lang="ru"><head><meta charset="UTF-8">'
    . '<title>Урок 61</title></head><body>' . $body . '</body></html>';
