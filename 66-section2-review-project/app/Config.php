<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

/**
 * Извлекает параметры приложения из переданного массива окружения.
 *
 * @property-read array{driver: string, host: string, port: int, database: string, user: string, password: string} $db
 */
final class Config
{
    private array $config;

    public function __construct(array $environment)
    {
        // Проверяем только параметры, необходимые для подключения.
        foreach (['DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USER', 'DB_PASSWORD'] as $key) {
            if (!isset($environment[$key]) || !is_string($environment[$key]) || $environment[$key] === '') {
                throw new InvalidArgumentException("Не задана переменная $key.");
            }
        }

        $port = filter_var(
            $environment['DB_PORT'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 65535]]
        );

        if ($port === false) {
            throw new InvalidArgumentException('Некорректный порт базы данных.');
        }

        // Пример работает с MySQL; драйвер по умолчанию можно не задавать в .env.
        $driver = $environment['DB_DRIVER'] ?? 'mysql';

        if ($driver === '') {
            $driver = 'mysql';
        }

        if ($driver !== 'mysql') {
            throw new InvalidArgumentException('В этом уроке используется драйвер mysql.');
        }

        // Группируем настройки базы под ключом db, как в демонстрации Джио.
        $this->config = [
            'db' => [
                'driver' => $driver,
                'host' => $environment['DB_HOST'],
                'port' => $port,
                'database' => $environment['DB_DATABASE'],
                'user' => $environment['DB_USER'],
                'password' => $environment['DB_PASSWORD'],
            ],
        ];
    }

    // Магический метод позволяет получить вложенный массив через $config->db.
    // Если такого ключа нет, возвращаем null.
    public function __get(string $name): mixed
    {
        return $this->config[$name] ?? null;
    }
}
