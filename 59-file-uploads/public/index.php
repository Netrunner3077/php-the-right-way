<?php

declare(strict_types=1);

use App\Exception\RouteNotFoundException;
use App\Router;
use App\UploadController;

/**
 * Урок 59. От multipart/form-data до сохранения файла вне публичного каталога.
 */

require_once __DIR__ . '/../app/Exception/RouteNotFoundException.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/UploadController.php';

if (PHP_SAPI === 'cli') {
    echo 'Запустите локальный HTTP-сервер согласно README.md.', PHP_EOL;
    return;
}

// Абсолютный путь рассчитывается от точки входа, а не от имени, полученного из HTTP-запроса.
define('STORAGE_PATH', dirname(__DIR__) . '/storage');

$router = new Router();
$router
    ->get('/', [UploadController::class, 'index'])
    ->post('/upload', [UploadController::class, 'upload']);

header('Content-Type: text/html; charset=UTF-8');
try {
    $body = $router->resolve($_SERVER['REQUEST_URI'] ?? '', $_SERVER['REQUEST_METHOD'] ?? '');
} catch (RouteNotFoundException) {
    http_response_code(404);
    $body = '<h1>Маршрут не найден.</h1>';
}

echo '<!doctype html><html lang="ru"><head><meta charset="UTF-8">'
    . '<title>Урок 59</title></head><body>' . $body . '</body></html>';
