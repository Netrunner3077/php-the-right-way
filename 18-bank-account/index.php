<?php

declare(strict_types=1);

// Демонстрация успешных операций и обработки исключения.

require_once __DIR__ . '/bank-account.php';

try {
    $account = new BankAccount(100);
    echo 'Начальный баланс: ' . $account->getBalance() . '<br>';

    $account->deposit(50);
    echo 'После пополнения: ' . $account->getBalance() . '<br>';

    $account->withdraw(30);
    echo 'После снятия: ' . $account->getBalance() . '<br>';

    // 150 больше текущего баланса 120, поэтому будет выброшено исключение.
    $account->withdraw(150);
} catch (Exception $e) {
    echo 'Ошибка: ' . $e->getMessage() . '<br>';
}

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
