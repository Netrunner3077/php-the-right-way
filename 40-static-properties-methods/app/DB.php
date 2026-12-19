<?php

declare(strict_types=1);

namespace App;

/**
 * Упрощённый Singleton с учебной конфигурацией.
 */
class DB
{
    // Тип ?self допускает объект DB или null. До первого запроса объекта ещё нет.
    private static ?self $instance = null;

    private function __construct(private array $config)
    {
        // private запрещает внешний вызов new DB().
        // Строка позволяет увидеть, сколько раз сработал конструктор.
        echo 'Создан экземпляр DB', PHP_EOL;
    }

    public static function getInstance(array $config): self
    {
        // В первый раз создаём объект и сохраняем его в статическом свойстве.
        if (self::$instance === null) {
            self::$instance = new self($config);
        }

        // Последующие вызовы возвращают сохранённый объект с первой конфигурацией.
        return self::$instance;
    }

    public function getConfig(): array
    {
        // Конфигурация принадлежит сохранённому объекту.
        return $this->config;
    }
}
