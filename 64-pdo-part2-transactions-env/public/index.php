<?php

declare(strict_types=1);

/**
 * Просмотр зафиксированных регистраций.
 * Чтение конфигурации и базы происходит при каждом запросе.
 */

require __DIR__ . '/../app/database.php';

header('Content-Type: text/html; charset=UTF-8');

$rows = [];
$message = 'Зафиксированные регистрации и счета.';

try {
    // Родительская директория public/ является корнем урока с файлом .env.
    $config = require __DIR__ . '/../app/bootstrap.php';
    $pdo = connectToDatabase($config);

    // SQL фиксирован и не содержит параметров внешнего ввода.
    $rows = $pdo->query(
        'SELECT users.id, users.email, users.full_name, invoices.id AS invoice_id, invoices.amount
         FROM users LEFT JOIN invoices ON users.id = invoices.user_id
         ORDER BY users.id, invoices.id'
    )->fetchAll();
} catch (Throwable $exception) {
    http_response_code(500);
    $message = 'Не удалось прочитать данные. Проверьте конфигурацию учебной базы.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Транзакции PDO</title>
</head>
<body>
    <h1>Пользователи и счета</h1>
    <p><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php if ($rows !== []): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Имя</th>
                    <th>Счёт</th>
                    <th>Сумма</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $user['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($user['invoice_id'] ?? 'нет'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($user['amount'] ?? 'нет'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
