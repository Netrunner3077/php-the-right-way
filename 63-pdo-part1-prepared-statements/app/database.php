<?php

declare(strict_types=1);

/**
 * Подключение к отдельной учебной базе MySQL через PDO.
 * Функция используется консольной и веб-демонстрациями.
 */

function connectToDatabase(): PDO
{
    // При локальном запуске PHP обращается к опубликованному порту контейнера.
    // В сети Compose адрес и порт задаются через окружение (db:3306).
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '33063';
    $password = getenv('DB_PASSWORD');

    if ($password === false || $password === '') {
        throw new RuntimeException('Задайте переменную окружения DB_PASSWORD.');
    }

    if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('Включите драйвер pdo_mysql.');
    }

    // DSN задаёт драйвер, адрес, схему и кодировку соединения.
    $dsn = "mysql:host={$host};port={$port};dbname=php_lesson_63;charset=utf8mb4";

    // Параметры передаются отдельно от DSN. Пароль хранится в окружении.
    return new PDO($dsn, 'lesson63', $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ]);
}
