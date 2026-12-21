<?php

declare(strict_types=1);

require_once __DIR__ . '/bank-account.php';

try {
    $account = new BankAccount(100);
    echo 'Начальный баланс: ' . $account->getBalance() . '<br>';

    $account->deposit(50);
    echo 'После пополнения: ' . $account->getBalance() . '<br>';

    $account->withdraw(30);
    echo 'После снятия: ' . $account->getBalance() . '<br>';

    $account->withdraw(150);
} catch (Exception $e) {
    echo 'Ошибка: ' . $e->getMessage() . '<br>';
}

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
