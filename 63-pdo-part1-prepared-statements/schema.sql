-- Работаем с собственной базой урока, которую создаёт Compose.
USE php_lesson_63;

-- Структура сохраняет поля из урока 62.
-- updated_at нужен для демонстрации двух параметров с одинаковым значением.
CREATE TABLE users (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME NOT NULL,
    updated_at DATETIME DEFAULT NULL,
    INDEX (is_active)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Фиксированные учебные записи для сравнения результатов.
INSERT INTO users (email, full_name, is_active, created_at)
VALUES
    ('john@example.com', 'John Doe', TRUE, '2025-01-01 10:00:00'),
    ('jane@example.com', 'Jane Doe', TRUE, '2025-01-02 10:00:00');
