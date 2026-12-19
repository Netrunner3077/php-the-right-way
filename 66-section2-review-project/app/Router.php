<?php

declare(strict_types=1);

namespace App;

use App\Exception\RouteNotFoundException;

/** Сопоставляет HTTP-метод и путь запроса с обработчиком. */
final class Router
{
    /** @var array<string, array<string, (callable(): (string|View))|array{class-string, string}>> */
    private array $routes = [];

    /**
     * @param (callable(): (string|View))|array{class-string, string} $action Обработчик или имя класса и метода.
     */
    public function register(string $requestMethod, string $path, callable|array $action): self
    {
        // Первый ключ — HTTP-метод, второй — путь. GET и POST одного пути независимы.
        $this->routes[strtolower($requestMethod)][$path] = $action;

        // Возвращаем этот объект, чтобы несколько маршрутов можно было зарегистрировать цепочкой.
        return $this;
    }

    public function get(string $path, callable|array $action): self
    {
        return $this->register('get', $path, $action);
    }

    public function post(string $path, callable|array $action): self
    {
        return $this->register('post', $path, $action);
    }

    public function routes(): array
    {
        return $this->routes;
    }

    public function resolve(string $requestUri, string $requestMethod): string|View
    {
        // URI может содержать строку запроса после ?. Для поиска нужен только путь.
        // Лимит 2 сохраняет всё содержимое строки запроса во второй части.
        $path = explode('?', $requestUri, 2)[0];

        // Неведомый путь завершает поиск исключением. Дальше обработчик вызывать нельзя.
        // В $_SERVER HTTP-метод обычно представлен прописными буквами, а ключи таблицы строчными.
        $method = strtolower($requestMethod);
        if (!isset($this->routes[$method][$path])) {
            throw new RouteNotFoundException();
        }

        $action = $this->routes[$method][$path];

        // Готовую функцию или метод существующего объекта вызываем сразу.
        if (is_callable($action)) {
            return $action();
        }

        // Пара [ИмяКласса::class, 'метод'] для нестатического метода ещё не является callable.
        // Проверяем форму массива, прежде чем распаковывать его элементы и создавать объект.
        if (!is_array($action) || count($action) !== 2 || !isset($action[0], $action[1])
            || !is_string($action[0]) || !is_string($action[1])) {
            throw new RouteNotFoundException();
        }

        [$class, $method] = $action;
        if (!class_exists($class)) {
            throw new RouteNotFoundException();
        }

        // Для простой учебной схемы у контроллеров нет обязательных аргументов конструктора.
        $controller = new $class();
        // Проверяем существование метода и доступность его вызова из маршрутизатора.
        if (!method_exists($controller, $method) || !is_callable([$controller, $method])) {
            throw new RouteNotFoundException();
        }

        // Второй аргумент содержит параметры метода. Здесь обработчики не требуют аргументов.
        return call_user_func_array([$controller, $method], []);
    }
}
