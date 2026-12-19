<?php

declare(strict_types=1);

namespace App;

use App\Exception\RouteNotFoundException;

/** Сопоставляет путь запроса с функцией, которая формирует ответ. */
final class Router
{
    /** @var array<string, (callable(): string)|array{class-string, string}> */
    private array $routes = [];

    /**
     * @param (callable(): string)|array{class-string, string} $action Обработчик или имя класса и метода.
     */
    public function register(string $path, callable|array $action): self
    {
        // Ключом служит путь, значением может быть готовый обработчик или пара «класс, метод».
        $this->routes[$path] = $action;

        // Возвращаем этот объект, чтобы несколько маршрутов можно было зарегистрировать цепочкой.
        return $this;
    }

    public function resolve(string $requestUri): string
    {
        // URI может содержать строку запроса после ?. Для поиска нужен только путь.
        // Лимит 2 сохраняет всё содержимое строки запроса во второй части.
        $path = explode('?', $requestUri, 2)[0];

        // Неведомый путь завершает поиск исключением. Дальше обработчик вызывать нельзя.
        if (!isset($this->routes[$path])) {
            throw new RouteNotFoundException();
        }

        $action = $this->routes[$path];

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
