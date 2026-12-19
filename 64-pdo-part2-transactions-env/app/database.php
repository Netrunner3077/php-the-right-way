<?php

declare(strict_types=1);

/**
 * Создание подключения через PDO с конфигурацией из PHPDotEnv.
 *
 * @param array{host: string, port: int, database: string, user: string, password: string} $config
 */
function connectToDatabase(array $config): PDO
{
    if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('Включите драйвер pdo_mysql.');
    }

    $dsn = "mysql:host={$config['host']};port={$config['port']};"
        . "dbname={$config['database']};charset=utf8mb4";

    // Перехватываем исключение именно при установлении соединения.
    // Не передаём его трассировку и параметры подключения в общее сообщение.
    try {
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        throw new RuntimeException('Не удалось подключиться к учебной базе.');
    }
}
