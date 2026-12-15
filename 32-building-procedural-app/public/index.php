<?php

declare(strict_types=1);

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;

define('APP_PATH', $root . 'app' . DIRECTORY_SEPARATOR);
define('FILES_PATH', $root . 'transaction_files' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', $root . 'views' . DIRECTORY_SEPARATOR);

require APP_PATH . 'app.php';
require APP_PATH . 'helpers.php';

// 1. Получаем список файлов
$csvFiles = getTransactionFiles(FILES_PATH);

$transactions = [];

// 2. Читаем все файлы и сливаем в один массив
foreach ($csvFiles as $csvFile) {
    // Передаем 'extractTransaction' как callback
    $transactions = array_merge($transactions, getTransactions($csvFile, 'extractTransaction'));
}

// Убрали print_r($transactions);

// 3. Считаем итоги
$totals = calculateTotals($transactions);

// 4. Передаем управление View
require VIEWS_PATH . 'transactions.php';