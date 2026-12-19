<?php

declare(strict_types=1);

/**
 * Поиск пользователя по значению из GET. Демонстрация безопасного SQL-запроса.
 */

require __DIR__ . '/../app/database.php';

header('Content-Type: text/html; charset=UTF-8');

$email = $_GET['email'] ?? null;
$rows = [];
$message = 'Введите email пользователя для поиска.';

if ($email !== null) {
    // Параметр email[] приходит как массив. Запрос ожидает одну строку.
    if (!is_string($email) || $email === '' || strlen($email) > 255) {
        http_response_code(400);
        $message = 'Укажите непустое значение длиной не более 255 байт.';
    } else {
        try {
            $pdo = connectToDatabase();

            // Сначала подготавливаем SQL, затем отдельно передаём значение из URL.
            $statement = $pdo->prepare(
                'SELECT id, email, full_name FROM users WHERE email = :email'
            );
            $statement->execute(['email' => $email]);
            $rows = $statement->fetchAll();
            $message = 'Найдено записей: ' . count($rows);
        } catch (Throwable $exception) {
            http_response_code(500);
            $message = 'Не удалось выполнить поиск. Проверьте подключение к базе.';
        }
    }
}

// Для HTML используется отдельное экранирование. PDO защищает SQL-контекст.
$safeEmail = htmlspecialchars(is_string($email) ? $email : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Поиск пользователя · PDO</title>
</head>
<body>
    <h1>Поиск пользователя</h1>
    <form method="get" action="/">
        <label for="email">Email</label>
        <input id="email" name="email" type="text" maxlength="255" value="<?= $safeEmail ?>" required>
        <button type="submit">Найти</button>
    </form>

    <p><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>

    <?php if ($rows !== []): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Имя</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $user['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
