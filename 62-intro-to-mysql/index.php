<?php

declare(strict_types=1);

/**
 * Урок 62. Чтение счетов из учебной базы MySQL через PHP.
 *
 * Запускается в терминале после выполнения schema.sql.
 * Подробная работа с PDO рассматривается в следующем уроке.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Запустите пример в терминале.');
}

// 1. Параметры подключения.
// getenv() возвращает false, если переменная окружения не задана.
$host = '127.0.0.1';
$port = getenv('DB_PORT') ?: '33062';
$database = 'php_lesson_62';
$user = 'lesson62';
$password = getenv('DB_PASSWORD');

if ($password === false || $password === '') {
    fwrite(STDERR, "Задайте переменную окружения DB_PASSWORD.\n");
    exit(1);
}

// DSN содержит адрес сервера, название базы и кодировку соединения.
$dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

// 2. Подключение и запрос.
try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Запрос фиксирован. LEFT JOIN позволяет увидеть и счета без пользователя.
    $statement = $pdo->query(
        'SELECT invoices.id, invoices.amount, users.full_name
         FROM invoices LEFT JOIN users ON invoices.user_id = users.id
         ORDER BY invoices.id'
    );

    // 3. Обход результата по строкам.
    foreach ($statement as $invoice) {
        // SQL NULL превращается в PHP null. Оператор ?? подставляет название.
        $name = $invoice['full_name'] ?? 'нет пользователя';

        // DECIMAL выводим как строку, сохраняя точность и четыре знака после точки.
        printf("#%d | %s | %s\n", $invoice['id'], $invoice['amount'], $name);
    }
} catch (PDOException $exception) {
    // При недоступной базе или неверных параметрах завершаем пример с кодом 1.
    fwrite(STDERR, "Не удалось получить счета из учебной базы.\n");
    exit(1);
}
