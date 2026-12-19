<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;
use PDO;
use PDOException;
use RuntimeException;

/**
 * Оборачивает PDO и проксирует вызовы его методов.
 *
 * @mixin PDO
 */
final class DB
{
    private PDO $pdo;

    /**
     * @param array{driver: string, host: string, port: int, database: string, user: string, password: string} $config
     * @param array<int, mixed> $options
     */
    public function __construct(array $config, array $options = [])
    {
        if (!in_array($config['driver'], PDO::getAvailableDrivers(), true)) {
            throw new RuntimeException('Включите драйвер pdo_mysql.');
        }

        $dsn = "{$config['driver']}:host={$config['host']};port={$config['port']};"
            . "dbname={$config['database']};charset=utf8mb4";

        // Оператор + сохраняет переданные параметры и добавляет отсутствующие значения.
        // По умолчанию запросы используют исключения, нативную подготовку и FETCH_ASSOC.
        $options += [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        try {
            // Композиция: DB содержит объект PDO в собственном свойстве.
            $this->pdo = new PDO($dsn, $config['user'], $config['password'], $options);
        } catch (PDOException $exception) {
            throw new RuntimeException('Не удалось подключиться к учебной базе.');
        }
    }

    // PHP вызывает __call(), если у DB нет доступного метода с таким именем.
    public function __call(string $name, array $arguments): mixed
    {
        if (!is_callable([$this->pdo, $name])) {
            throw new BadMethodCallException("Метод PDO $name недоступен.");
        }

        // Передаём имя, аргументы и возвращаем результат настоящего метода PDO.
        // Например, DB::prepare() фактически вызовет PDO::prepare().
        return call_user_func_array([$this->pdo, $name], $arguments);
    }
}
