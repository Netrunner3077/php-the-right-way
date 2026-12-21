<?php

declare(strict_types=1);

// Обработка POST-запроса, проверка и сохранение введённых значений.

$name = '';
$email = '';
$age = '';
$errors = [];
$success = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // POST-параметры могут быть массивами. Для формы принимаем только строки.
    $name = is_string($_POST['name'] ?? null) ? $_POST['name'] : '';
    $email = is_string($_POST['email'] ?? null) ? $_POST['email'] : '';
    $age = is_string($_POST['age'] ?? null) ? $_POST['age'] : '';

    if (trim($name) === '') {
        $errors[] = 'Введите имя пользователя.';
    }

    if (trim($email) === '') {
        $errors[] = 'Введите email.';
    } elseif (filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Введите корректный email.';
    }

    if (trim($age) === '') {
        $errors[] = 'Введите возраст.';
    } else {
        $validatedAge = filter_var(trim($age), FILTER_VALIDATE_INT);

        if ($validatedAge === false) {
            $errors[] = 'Возраст должен быть целым числом.';
        } elseif ($validatedAge < 18) {
            $errors[] = 'Для регистрации необходимо достичь 18 лет.';
        }
    }

    $success = $errors === [];
}

// Экранируем данные пользователя перед вставкой в HTML-атрибуты.
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация пользователя</title>
</head>
<body>
    <h1>Регистрация пользователя</h1>

    <?php if ($success): ?>
        <p>Регистрация прошла успешно!</p>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= escapeHtml($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label for="name">Имя пользователя</label><br>
            <input id="name" name="name" type="text" value="<?= escapeHtml($name) ?>" required>
        </p>

        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="<?= escapeHtml($email) ?>" required>
        </p>

        <p>
            <label for="age">Возраст</label><br>
            <input id="age" name="age" type="text" inputmode="numeric" value="<?= escapeHtml($age) ?>" required>
        </p>

        <button type="submit">Зарегистрироваться</button>
    </form>

    <hr>
    <p>Версия PHP: <?= PHP_VERSION ?></p>
</body>
</html>
