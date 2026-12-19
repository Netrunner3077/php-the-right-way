<?php

declare(strict_types=1);

use App\Exception\RouteNotFoundException;
use App\InvoiceController;
use App\Router;

/**
 * Урок 57. Чтение параметров GET и POST и выбор обработчика по методу запроса.
 */

require_once __DIR__ . '/../app/Exception/RouteNotFoundException.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/InvoiceController.php';

if (PHP_SAPI === 'cli') {
    echo 'Запустите HTTP-сервер PHP согласно README.md.', PHP_EOL;
    return;
}

function showRequest(): string
{
    // Показываем только учебные ключи. Для наглядности отправляем POST с amount в URL и теле.
    $keys = ['foo' => true, 'amount' => true];
    $data = [
        '$_GET' => array_intersect_key($_GET, $keys),
        '$_POST' => array_intersect_key($_POST, $keys),
        '$_REQUEST' => array_intersect_key($_REQUEST, $keys),
    ];

    // Преобразуем данные в читаемую строку и экранируем её перед вставкой в HTML.
    // Пользователь может передать символы HTML и даже массив вместо обычной строки.
    $output = htmlspecialchars(var_export($data, true), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    return '<h1>Параметры запроса</h1><pre>' . $output . '</pre>'
        . '<form method="post" action="/demo?foo=bar&amp;amount=250">'
        . '<label for="amount">Сумма</label> <input id="amount" name="amount" value="100">'
        . '<button type="submit">Отправить POST</button></form>';
}

$router = new Router();
$router
    ->get('/', static fn (): string => '<h1>Главная страница</h1><a href="/invoices">Счета</a> | <a href="/demo">Параметры</a>')
    ->get('/invoices', [InvoiceController::class, 'index'])
    ->get('/invoices/create', [InvoiceController::class, 'create'])
    ->post('/invoices/create', [InvoiceController::class, 'store'])
    ->get('/demo', 'showRequest')
    ->post('/demo', 'showRequest');

header('Content-Type: text/html; charset=UTF-8');

try {
    // Данные о пути и методе поступают из $_SERVER. Строка запроса не участвует в выборе маршрута.
    $body = $router->resolve($_SERVER['REQUEST_URI'] ?? '', $_SERVER['REQUEST_METHOD'] ?? '');
} catch (RouteNotFoundException) {
    http_response_code(404);
    $body = '<h1>Маршрут не найден.</h1>';
}

// Сначала обработчик может установить статус, затем отправляем HTML-ответ.
echo '<!doctype html><html lang="ru"><head><meta charset="UTF-8">'
    . '<title>Урок 57</title></head><body>' . $body . '</body></html>';
