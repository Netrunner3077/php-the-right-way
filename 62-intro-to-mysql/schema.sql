-- 1. Выбор отдельной учебной базы, созданной при запуске MySQL.
USE php_lesson_62;

-- 2. Пользователи. Первичный ключ назначается автоматически.
CREATE TABLE users (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME NOT NULL,
    INDEX (is_active)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- 3. Счета. Тип внешнего ключа соответствует типу users.id.
-- NULL позволяет сохранить счёт даже после удаления пользователя.
CREATE TABLE invoices (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    amount DECIMAL(10, 4) NOT NULL,
    user_id INT UNSIGNED,
    FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- 4. Фиксированные даты делают результат сортировки воспроизводимым.
-- Для текущего времени можно использовать NOW().
INSERT INTO users (email, full_name, is_active, created_at)
VALUES
    ('john@example.com', 'John Doe', TRUE, '2025-01-01 10:00:00'),
    ('jane@example.com', 'Jane Doe', TRUE, '2025-01-02 10:00:00');

-- У John три счёта, у Jane один. Последний счёт пока без пользователя.
INSERT INTO invoices (amount, user_id)
VALUES
    (25, 1),
    (115.95, 1),
    (10500, 1),
    (50, 2),
    (10, NULL);
