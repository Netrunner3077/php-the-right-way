USE php_lesson_62;

-- 1. Структура таблиц и индексы.
SHOW TABLES;
DESCRIBE users;
SHOW INDEX FROM users;

-- 2. Выбор полей, фильтрация и сортировка.
SELECT * FROM users;
SELECT id, email FROM users WHERE id = 2;
SELECT * FROM users WHERE is_active = FALSE;
SELECT * FROM users ORDER BY created_at ASC;
SELECT * FROM users ORDER BY created_at DESC;

-- 3. Поиск по шаблону. % соответствует любому количеству символов.
SELECT * FROM users WHERE full_name LIKE '%doe%';
SELECT * FROM users WHERE full_name LIKE 'John%';
SELECT * FROM users WHERE email LIKE '%com';
SELECT * FROM users WHERE email NOT LIKE '%john%';

-- 4. Объединение таблиц. Квалифицированные имена устраняют неоднозначность id.
SELECT invoices.id, invoices.amount, users.full_name
FROM invoices INNER JOIN users ON invoices.user_id = users.id
ORDER BY invoices.id;

-- LEFT JOIN сохраняет счета без связанного пользователя.
SELECT invoices.id, invoices.amount, users.full_name
FROM invoices LEFT JOIN users ON invoices.user_id = users.id
ORDER BY invoices.id;

-- RIGHT JOIN сохраняет строки правой таблицы (users).
SELECT invoices.id, invoices.amount, users.full_name
FROM invoices RIGHT JOIN users ON invoices.user_id = users.id
ORDER BY invoices.id;

SELECT invoices.id, invoices.amount, users.full_name
FROM invoices INNER JOIN users ON invoices.user_id = users.id
WHERE invoices.amount < 100 AND users.is_active = TRUE
ORDER BY invoices.id;

-- 5. Логические операторы и встроенные функции.
SELECT * FROM users WHERE id = 1 OR id = 2;
SELECT * FROM users WHERE (id = 1) XOR (is_active = TRUE);
SELECT COUNT(*) AS invoice_count, MAX(amount) AS max_amount, MIN(amount) AS min_amount
FROM invoices;
SELECT CONCAT(full_name, ' <', email, '>') AS contact FROM users ORDER BY id;

-- 6. Изменяем данные внутри транзакции. ROLLBACK восстановит исходные строки.
START TRANSACTION;

-- Добавляем пользователя без счетов, чтобы увидеть отличие RIGHT JOIN.
INSERT INTO users (email, full_name, created_at)
VALUES ('alex@example.com', 'Alex Doe', '2025-01-03 10:00:00');
SELECT invoices.id, invoices.amount, users.full_name
FROM invoices RIGHT JOIN users ON invoices.user_id = users.id
ORDER BY users.id, invoices.id;

UPDATE users SET is_active = FALSE WHERE id = 2;
SELECT id, is_active FROM users ORDER BY id;

-- Внешний ключ автоматически изменится с 2 на 20.
UPDATE users SET id = 20 WHERE id = 2;
SELECT id, user_id FROM invoices ORDER BY id;

-- Счёт Jane сохранится, но его user_id станет NULL.
DELETE FROM users WHERE id = 20;
SELECT invoices.id, invoices.amount, users.full_name
FROM invoices LEFT JOIN users ON invoices.user_id = users.id
ORDER BY invoices.id;
ROLLBACK;
