<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/** Модель пользователя. Содержит запросы и правила создания пользователя. */
final class User extends Model
{
    public function create(string $email, string $name, bool $isActive = true): int
    {
        $email = trim($email);
        $name = trim($name);

        // Проверка применяется независимо от того, кто вызывает модель (HTTP или CLI).
        if (strlen($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Введите корректный email.');
        }

        // VARCHAR(150) ограничивает число символов. mb_strlen() учитывает UTF-8.
        if ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 150) {
            throw new InvalidArgumentException('Введите имя длиной не более 150 символов.');
        }

        $statement = $this->db->prepare(
            'INSERT INTO users (email, full_name, is_active, created_at)
             VALUES (:email, :name, :active, NOW())'
        );
        $statement->bindValue(':email', $email);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':active', $isActive, PDO::PARAM_BOOL);
        $statement->execute();

        // lastInsertId() возвращает строку. Модель возвращает положительный int.
        $id = filter_var($this->db->lastInsertId(), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            throw new RuntimeException('Не удалось получить id пользователя.');
        }

        return $id;
    }

    /** @return list<array{id: int, email: string}> */
    public function searchByEmail(string $pattern): array
    {
        // Символы % принадлежат значению параметра, а не шаблону SQL.
        // LIKE интерпретирует % и _ в значении как символы подстановки.
        $statement = $this->db->prepare('SELECT id, email FROM users WHERE email LIKE :email ORDER BY id');
        $statement->execute(['email' => '%' . $pattern . '%']);

        return $statement->fetchAll();
    }
}
