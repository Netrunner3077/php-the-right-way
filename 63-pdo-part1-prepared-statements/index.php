<?php

declare(strict_types=1);

/**
 * Урок 63. PDO, подготовленные выражения и защита от SQL-инъекций.
 *
 * Запускать через CLI после создания учебной таблицы из schema.sql.
 * Вставки выполняются в транзакции с откатом для повторного запуска.
 */

require __DIR__ . '/app/database.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Запустите пример в терминале.');
}

// PDO::FETCH_CLASS заполнит заранее объявленные свойства этой модели строки.
class UserRow
{
    public int $id;
    public string $email;
}

try {
    $pdo = connectToDatabase();

    echo "1. Чтение данных и режимы выборки\n";

    // query() сразу выполняет фиксированный запрос и возвращает PDOStatement.
    $sql = 'SELECT id, email FROM users ORDER BY id';
    $statement = $pdo->query($sql);

    // fetch() возвращает следующую строку. FETCH_BOTH содержит два набора ключей.
    $row = $statement->fetch(PDO::FETCH_BOTH);
    printf("FETCH_BOTH: %s = %s\n", $row[1], $row['email']);

    // После первого fetch() остаётся только Jane. fetchAll() читает остаток.
    $remaining = $statement->fetchAll();
    printf("Осталось строк: %d; следующая: %s\n", count($remaining), $remaining[0]['email']);

    // Для повторного чтения выполняем запрос заново.
    $objects = $pdo->query($sql)->fetchAll(PDO::FETCH_OBJ);
    printf("FETCH_OBJ: %s (%s)\n", $objects[0]->email, get_class($objects[0]));

    $users = $pdo->query($sql)->fetchAll(PDO::FETCH_CLASS, UserRow::class);
    printf("FETCH_CLASS: %s (%s)\n", $users[0]->email, get_class($users[0]));

    // PDOStatement можно обходить напрямую, получая строки по одной.
    foreach ($pdo->query($sql) as $user) {
        printf("FETCH_ASSOC: %d | %s\n", $user['id'], $user['email']);
    }

    echo "\n2. Почему отделяем значения от SQL\n";

    // Исключительно фиксированный учебный пример SELECT над вымышленными данными.
    // Здесь намеренно показана ошибка автора: вставка строки прямо в SQL.
    // Это значение не поступает из формы, URL или аргументов командной строки.
    $example = "missing@example.com' OR 1 = 1 -- ";
    $unsafeSql = "SELECT id, email FROM users WHERE email = '$example'";
    $rows = $pdo->query($unsafeSql)->fetchAll();
    printf("Конкатенация, число строк: %d\n", count($rows));

    // Даже prepare() не исправляет запрос, в который уже встроен SQL из строки.
    $statement = $pdo->prepare($unsafeSql);
    $statement->execute();
    printf("prepare() после конкатенации, число строк: %d\n", count($statement->fetchAll()));

    // Правильный способ: ? обозначает место для одного значения.
    $statement = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');
    $statement->execute([$example]);
    printf("Подготовленный запрос, число строк: %d\n", count($statement->fetchAll()));

    // Повторно используем то же выражение с обычными значениями.
    foreach (['john@example.com', 'jane@example.com', 'missing@example.com'] as $email) {
        $statement->execute([$email]);
        $user = $statement->fetch();
        printf("Поиск %s: %s\n", $email, $user === false ? 'не найден' : $user['email']);
        // Освобождаем оставшийся результат перед повторным execute().
        $statement->closeCursor();
    }

    echo "\n3. INSERT, позиционные и именованные параметры\n";

    // Откат позволит выполнить урок снова, не создавая повторяющиеся email.
    // Подробное объяснение транзакций относится к следующему уроку.
    $pdo->beginTransaction();

    try {
        $date = '2025-01-03 10:00:00';
        $insert = $pdo->prepare(
            'INSERT INTO users (email, full_name, is_active, created_at)
             VALUES (?, ?, ?, ?)'
        );
        // Первый элемент массива соответствует первому ?, второй — второму и т. д.
        $insert->execute(['positional@example.com', 'Positional User', 1, $date]);

        // Получаем созданный AUTO_INCREMENT id сразу после INSERT.
        $id = $pdo->lastInsertId();
        $find = $pdo->prepare('SELECT email, full_name, is_active FROM users WHERE id = ?');
        $find->execute([$id]);
        $user = $find->fetch();
        $find->closeCursor();
        printf("INSERT с ?: %s | lastInsertId(): %s\n", $user['email'], get_debug_type($id));

        // Перепутанный порядок значений в SELECT показывает проблему без записи в базу.
        $swapped = $pdo->prepare('SELECT ? AS email, ? AS full_name');
        $swapped->execute(['Positional User', 'positional@example.com']);
        $row = $swapped->fetch();
        $swapped->closeCursor();
        printf("Перепутанные значения: %s | %s\n", $row['email'], $row['full_name']);

        // У именованных параметров порядок элементов ассоциативного массива свободный.
        $insert = $pdo->prepare(
            'INSERT INTO users (email, full_name, is_active, created_at)
             VALUES (:email, :name, :active, :date)'
        );
        $insert->execute([
            'name' => 'Named User',
            'date' => $date,
            'active' => 1,
            'email' => 'named@example.com',
        ]);
        $affectedRows = $insert->rowCount();
        $find->execute([$pdo->lastInsertId()]);
        $user = $find->fetch();
        $find->closeCursor();
        printf("INSERT с именами: %s | %s | строк: %d\n", $user['email'], $user['full_name'], $affectedRows);

        echo "\n4. bindValue() и bindParam()\n";

        // bindValue() запоминает переданное значение в момент вызова.
        // bindParam() связывает переменную по ссылке до момента execute().
        $name = 'Original Name';
        $isActive = true;
        $insert->bindValue(':email', 'binding@example.com');
        $insert->bindValue(':name', $name);
        $insert->bindParam(':active', $isActive, PDO::PARAM_BOOL);
        $insert->bindValue(':date', $date);

        $name = 'Changed Name';
        $isActive = false;
        $insert->execute();
        $find->execute([$pdo->lastInsertId()]);
        $user = $find->fetch();
        $find->closeCursor();
        printf("Имя: %s | активность: %d\n", $user['full_name'], $user['is_active']);

        // При ручном связывании ? нумерация начинается с 1.
        $insert = $pdo->prepare(
            'INSERT INTO users (email, full_name, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?)'
        );
        $insert->bindValue(1, 'indexed@example.com');
        $insert->bindValue(2, 'Indexed User');
        $insert->bindValue(3, 1, PDO::PARAM_INT);
        $insert->bindValue(4, $date);
        $insert->bindValue(5, $date);
        $insert->execute();
        printf("Позиционное связывание: %d строка\n", $insert->rowCount());

        // Нарушение UNIQUE вызывает PDOException. SQLSTATE состоит из пяти символов.
        try {
            $insert->execute();
        } catch (PDOException $exception) {
            printf("Повторный email: SQLSTATE %s\n", $exception->getCode());
        }
    } finally {
        // Возвращаем исходные данные даже при ошибке внутри демонстрации.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }

    echo "\n5. Нативные и эмулируемые подготовленные выражения\n";

    // В нативном режиме каждому параметру требуется собственный маркер.
    // При эмуляции драйвер обрабатывает параметры до отправки SQL серверу.
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
    $statement = $pdo->prepare('SELECT :date AS created_at, :date AS updated_at');
    $statement->execute(['date' => $date]);
    $dates = $statement->fetch();
    printf("Эмуляция: %s | %s\n", $dates['created_at'], $dates['updated_at']);
    $statement->closeCursor();

    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    try {
        $statement = $pdo->prepare('SELECT :date AS created_at, :date AS updated_at');
        $statement->execute(['date' => $date]);
    } catch (PDOException $exception) {
        printf("Повтор имени в нативном режиме: SQLSTATE %s\n", $exception->getCode());
    }

    // Два разных имени могут получать значение одной PHP-переменной.
    $statement = $pdo->prepare('SELECT :created_at AS created_at, :updated_at AS updated_at');
    $statement->execute(['created_at' => $date, 'updated_at' => $date]);
    $dates = $statement->fetch();
    printf("Нативный режим: %s | %s\n", $dates['created_at'], $dates['updated_at']);
    $statement->closeCursor();

    // LIMIT принимает целое число, поэтому указываем PDO::PARAM_INT.
    // Сравним режимы на одной версии PHP и при выключенном ATTR_STRINGIFY_FETCHES.
    foreach ([true, false] as $emulatePrepares) {
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, $emulatePrepares);
        $statement = $pdo->prepare('SELECT id, email FROM users ORDER BY id LIMIT ?');
        $statement->bindValue(1, 1, PDO::PARAM_INT);
        $statement->execute();
        $user = $statement->fetch();
        $mode = $emulatePrepares ? 'эмуляция' : 'нативный';
        printf("LIMIT 1 (%s): %s (id: %s)\n", $mode, $user['email'], get_debug_type($user['id']));
        $statement->closeCursor();
    }

    $count = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    printf("После отката: %d пользователя\n", $count);
} catch (Throwable $exception) {
    // Подробности подключения и параметры могут попасть в трассировку исключения.
    // Выводим только заранее заданное сообщение.
    fwrite(STDERR, "Не удалось выполнить урок. Проверьте драйвер, базу и DB_PASSWORD.\n");
    exit(1);
}
