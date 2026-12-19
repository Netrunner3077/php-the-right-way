<?php

declare(strict_types=1);

namespace App;

use App\Exception\ViewNotFoundException;
use Throwable;

/** Загружает доверенный PHP-шаблон и возвращает его вывод в виде строки. */
final class View
{
    private function __construct(
        private readonly string $view,
        private readonly array $params = [],
    ) {
    }

    public static function make(string $view, array $params = []): self
    {
        return new self($view, $params);
    }

    public function render(): string
    {
        // Разрешаем только внутренние имена наподобие index или invoices/create.
        // Имя шаблона задаётся контроллером, а не параметром HTTP-запроса.
        if (!preg_match('~\A[a-z0-9_-]+(?:/[a-z0-9_-]+)*\z~', $this->view)) {
            throw new ViewNotFoundException();
        }

        $root = realpath(VIEW_PATH);
        $path = $root === false ? false : realpath($root . '/' . $this->view . '.php');
        // Канонический путь должен оставаться внутри каталога представлений.
        if ($path === false || !is_file($path) || !str_starts_with($path, $root . DIRECTORY_SEPARATOR)) {
            throw new ViewNotFoundException();
        }

        $level = ob_get_level();
        ob_start();
        try {
            // Шаблон получает ровно один массив $params. В его области видимости
            // есть путь выполнения include, но ключи массива не превращаются в переменные.
            (static function (string $templatePath, array $params): void {
                require $templatePath;
            })($path, $this->params);

            return (string) ob_get_clean();
        } catch (Throwable $exception) {
            // При ошибке удаляем только буферы, созданные этим рендерингом.
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
            throw $exception;
        }
    }

    public function __toString(): string
    {
        // Преобразование объекта в строку выполняет рендеринг.
        return $this->render();
    }
}
