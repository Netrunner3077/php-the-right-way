<?php

declare(strict_types=1);

namespace App;

use App\Exception\RouteNotFoundException;
use LogicException;

/** Запускает приложение и хранит общее подключение текущего экземпляра App. */
final class App
{
    // Статическое свойство доступно из моделей через метод App::db().
    private static ?DB $db = null;

    /**
     * @param array{uri: string, method: string} $request
     */
    public function __construct(
        private readonly Router $router,
        private readonly array $request,
        Config $config,
    ) {
        // Создаём одно подключение при запуске. Модели повторно используют его.
        self::$db = new DB($config->db);
    }

    public static function db(): DB
    {
        // Важно сначала создать App и только затем обращаться к моделям.
        return self::$db ?? throw new LogicException('Приложение ещё не инициализировано.');
    }

    public function run(): void
    {
        try {
            // URI и HTTP-метод переданы из точки входа, сами суперглобальные массивы
            // здесь не читаются. Router возвращает View или готовую строку.
            $body = (string) $this->router->resolve($this->request['uri'], $this->request['method']);
        } catch (RouteNotFoundException) {
            http_response_code(404);
            $body = View::make('error/404')->render();
        }

        // При перенаправлении контроллер возвращает пустую строку.
        if ($body === '') {
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');
        echo '<!doctype html><html lang="ru"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>Транзакции · PHP</title><link rel="stylesheet" href="/styles.css">'
            . '</head><body>' . $body . '</body></html>';
    }
}
