<?php

declare(strict_types=1);

namespace App;

/** Формирует учебную форму и обрабатывает введённую сумму. */
final class InvoiceController
{
    public function index(): string
    {
        return '<h1>Список счетов</h1><a href="/invoices/create">Создать счёт</a>';
    }

    public function create(): string
    {
        // name определяет ключ в $_POST, а action — адрес отправки формы.
        return <<<'HTML'
            <h1>Создание счёта</h1>
            <form method="post" action="/invoices/create">
                <label for="amount">Сумма в центах</label>
                <input type="text" name="amount" id="amount" required>
                <button type="submit">Отправить</button>
            </form>
            <p><a href="/demo">Проверить суперглобальные переменные</a></p>
            HTML;
    }

    public function store(): string
    {
        // Даже при вводе цифр обычная HTML-форма передаёт строку. Ключ может отсутствовать
        // или содержать массив (например, amount[]=100), поэтому сначала проверяем тип.
        $amount = $_POST['amount'] ?? null;
        $cents = is_string($amount) ? filter_var($amount, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]) : false;

        if ($cents === false) {
            http_response_code(400);
            return '<p>Введите положительную целую сумму в центах.</p>';
        }

        // В учебном сценарии только показываем проверенное целое число, без записи в базу.
        return '<p>Получена сумма: ' . $cents . ' центов.</p>';
    }
}
