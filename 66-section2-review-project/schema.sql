-- Выполняется в отдельной учебной базе php_lesson_66.
CREATE TABLE transactions (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    transaction_date DATE NOT NULL,
    -- Чек может отсутствовать. Строковый тип сохраняет ведущие нули.
    check_number VARCHAR(50) DEFAULT NULL,
    description VARCHAR(255) NOT NULL,
    -- Точное десятичное значение: отрицательное — расход, положительное — доход.
    amount DECIMAL(12, 2) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
