<?php

declare(strict_types=1);

/**
 * Урок 64. Сравнение автокоммита, отката и фиксации транзакции.
 *
 * Запускать через CLI на отдельной учебной базе после установки Composer.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Запустите пример в терминале.');
}

require __DIR__ . '/app/database.php';
require __DIR__ . '/app/registration.php';

/**
 * @return array{users: int, invoices: int}
 */
function countRegistrationRows(PDO $pdo, string $email): array
{
    // COUNT(DISTINCT ...) считает пользователя один раз.
    // LEFT JOIN сохраняет пользователя даже при отсутствии счетов.
    $statement = $pdo->prepare(
        'SELECT COUNT(DISTINCT users.id) AS users, COUNT(invoices.id) AS invoices
         FROM users LEFT JOIN invoices ON invoices.user_id = users.id
         WHERE users.email = :email'
    );
    $statement->execute(['email' => $email]);
    $row = $statement->fetch();

    return ['users' => (int) $row['users'], 'invoices' => (int) $row['invoices']];
}

try {
    $config = require __DIR__ . '/app/bootstrap.php';
    $pdo = connectToDatabase($config);

    // Отдельное соединение позволяет проверить видимость зафиксированных данных.
    $reader = connectToDatabase($config);

    // Случайный суффикс позволяет повторять упражнение в одной учебной базе.
    $suffix = bin2hex(random_bytes(6));
    $partialEmail = "partial-{$suffix}@example.com";
    $registrationEmail = "registration-{$suffix}@example.com";
    $invalidEmail = "invalid-{$suffix}@example.com";

    echo "1. Два запроса без явной транзакции\n";

    // В MySQL при включённом автокоммите первый INSERT уже зафиксирован.
    $partialId = insertUser($pdo, $partialEmail, 'Partial User');

    try {
        // Нарушаем NOT NULL суммы, чтобы второй INSERT завершился ошибкой.
        insertInvoice($pdo, $partialId, null);
    } catch (PDOException $exception) {
        printf("Ошибка создания счёта: SQLSTATE %s\n", $exception->getCode());
    }

    $counts = countRegistrationRows($reader, $partialEmail);
    printf("В базе: пользователей %d, счетов %d\n", $counts['users'], $counts['invoices']);

    // Повторная регистрация с тем же email нарушает UNIQUE.
    try {
        insertUser($pdo, $partialEmail, 'Partial User');
    } catch (PDOException $exception) {
        printf("Повторная регистрация: SQLSTATE %s\n", $exception->getCode());
    } finally {
        // Удаляем только специально созданную неполную запись текущего запуска.
        $statement = $pdo->prepare('DELETE FROM users WHERE id = :id AND email = :email');
        $statement->execute(['id' => $partialId, 'email' => $partialEmail]);
    }

    echo "\n2. Исключение между запросами внутри транзакции\n";

    try {
        registerUserWithInvoice($pdo, $registrationEmail, 'Registered User', '49.9500', true);
    } catch (SimulatedRegistrationException $exception) {
        echo "Сбой обработан, транзакция отменена.\n";
    }

    $counts = countRegistrationRows($reader, $registrationEmail);
    printf("После отката: пользователей %d, счетов %d\n", $counts['users'], $counts['invoices']);

    echo "\n3. Реальная ошибка второго SQL-запроса\n";

    try {
        registerUserWithInvoice($pdo, $invalidEmail, 'Invalid Invoice', null);
    } catch (PDOException $exception) {
        printf("Ошибка INSERT: SQLSTATE %s\n", $exception->getCode());
    }

    $counts = countRegistrationRows($reader, $invalidEmail);
    printf("После отката: пользователей %d, счетов %d\n", $counts['users'], $counts['invoices']);

    echo "\n4. Успешная повторная регистрация после отката\n";

    // Тот же адрес теперь свободен, потому что предыдущая попытка была отменена.
    $userId = registerUserWithInvoice($pdo, $registrationEmail, 'Registered User', '49.9500');
    printf("ID, сохранённый до commit(): %s\n", $userId);
    printf("lastInsertId() после commit(): %s\n", $pdo->lastInsertId());

    $statement = $reader->prepare(
        'SELECT users.id AS user_id, users.email, invoices.id AS invoice_id, invoices.amount
         FROM users INNER JOIN invoices ON users.id = invoices.user_id
         WHERE users.id = :id'
    );
    $statement->execute(['id' => $userId]);
    $row = $statement->fetch();
    printf("Пользователь: %s | счёт #%d | сумма %s\n", $row['email'], $row['invoice_id'], $row['amount']);

    // После успешного commit() повтор с тем же email должен завершиться ошибкой.
    try {
        registerUserWithInvoice($pdo, $registrationEmail, 'Registered User', '49.9500');
    } catch (PDOException $exception) {
        printf("Повтор после commit(): SQLSTATE %s\n", $exception->getCode());
    }

    $counts = countRegistrationRows($reader, $registrationEmail);
    printf("После фиксации: пользователей %d, счетов %d\n", $counts['users'], $counts['invoices']);
    printf("Активная транзакция: %s\n", $pdo->inTransaction() ? 'да' : 'нет');
} catch (Throwable $exception) {
    // Диагностические сведения с паролем или полным DSN не отображаем.
    fwrite(STDERR, "Не удалось выполнить урок. Проверьте конфигурацию, драйвер и схему базы.\n");
    exit(1);
}
