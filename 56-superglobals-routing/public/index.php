<?php

declare(strict_types=1);

use App\Exception\RouteNotFoundException;
use App\InvoiceController;
use App\Router;

/**
 * Урок 56. Единая точка входа для базовой маршрутизации по пути запроса.
 */

require_once __DIR__ . '/../app/Exception/RouteNotFoundException.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/InvoiceController.php';

if (PHP_SAPI === 'cli') {
    // У обычного запуска через CLI нет HTTP-запроса, поэтому обучающий пример просит запустить сервер.
    echo 'Запустите встроенный HTTP-сервер PHP согласно README.md.', PHP_EOL;
    return;
}

// Суперглобальная переменная доступна внутри функции без global.
function serverInfo(): string
{
    // Показываем только несколько полей запроса. Не выводим все содержимое $_SERVER.
    $method = $_SERVER['REQUEST_METHOD'] ?? '(не задан)';
    $uri = $_SERVER['REQUEST_URI'] ?? '(не задан)';
    $query = $_SERVER['QUERY_STRING'] ?? '';

    return "REQUEST_METHOD = $method\nREQUEST_URI = $uri\nQUERY_STRING = $query";
}

// Каждый зарегистрированный путь имеет один обработчик. Пока HTTP-метод не участвует в выборе.
$invoice = new InvoiceController();
$router = new Router();
$router
    ->register('/', static fn (): string => 'Главная страница.')
    ->register('/invoices', [$invoice, 'index'])
    // Вторая форма регистрации создаст контроллер только при обращении к маршруту.
    ->register('/invoices/create', [InvoiceController::class, 'create'])
    ->register('/server', 'serverInfo');

// Устанавливаем тип ответа перед выводом. При text/plain строки запроса отображаются как текст.
header('Content-Type: text/plain; charset=UTF-8');

try {
    // REQUEST_URI приходит от веб-сервера. Оператор ?? защищает от отсутствующего ключа.
    $response = $router->resolve($_SERVER['REQUEST_URI'] ?? '');
    echo $response, PHP_EOL;
} catch (RouteNotFoundException) {
    // Статус 404 сообщает клиенту, что маршрут не зарегистрирован.
    http_response_code(404);
    echo 'Маршрут не найден.', PHP_EOL;
}
