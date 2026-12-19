<?php

declare(strict_types=1);

/**
 * Две операции регистрации, которые должны выполниться совместно.
 */

class SimulatedRegistrationException extends RuntimeException
{
}

function insertUser(PDO $pdo, string $email, string $name): string
{
    // Prepared statement из урока 63. NOW() вычисляется на сервере MySQL.
    $statement = $pdo->prepare(
        'INSERT INTO users (email, full_name, is_active, created_at)
         VALUES (:email, :name, 1, NOW())'
    );
    $statement->execute(['email' => $email, 'name' => $name]);

    // Получаем id сразу после INSERT на этом же соединении.
    $userId = $pdo->lastInsertId();

    if ($userId === false || $userId === '0') {
        throw new RuntimeException('Не удалось получить id пользователя.');
    }

    return $userId;
}

function insertInvoice(PDO $pdo, string $userId, ?string $amount): void
{
    // DECIMAL передаём строкой, чтобы сохранить точность суммы.
    // NULL допустим в PHP-параметре только для учебной демонстрации ошибки NOT NULL.
    $statement = $pdo->prepare(
        'INSERT INTO invoices (amount, user_id) VALUES (:amount, :user_id)'
    );
    $statement->execute(['amount' => $amount, 'user_id' => $userId]);
}

function registerUserWithInvoice(
    PDO $pdo,
    string $email,
    string $name,
    ?string $amount,
    bool $simulateFailure = false
): string {
    // Начинаем собственную транзакцию до блока try.
    // Если транзакция уже существует, beginTransaction() выбросит исключение.
    $pdo->beginTransaction();

    try {
        // 1. Создаём пользователя и сразу запоминаем его идентификатор.
        $userId = insertUser($pdo, $email, $name);

        // 2. Искусственное исключение воспроизводит сбой между двумя запросами.
        if ($simulateFailure) {
            throw new SimulatedRegistrationException('Учебный сбой перед созданием счёта.');
        }

        // 3. Счёт ссылается именно на нового пользователя.
        insertInvoice($pdo, $userId, $amount);

        // 4. Оба INSERT успешны. Фиксируем изменения одной операцией.
        $pdo->commit();

        return $userId;
    } catch (Throwable $exception) {
        // Состояние транзакции проверяем перед откатом, чтобы не вызвать
        // новое исключение при отсутствии активной транзакции.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Передаём исходную ошибку вызывающему коду для обработки.
        throw $exception;
    }
}
