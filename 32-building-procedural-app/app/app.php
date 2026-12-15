<?php

declare(strict_types=1);

/**
 * Файл app/app.php
 * Содержит бизнес-логику приложения.
 */

// 1. Получение списка файлов (исправлено: фильтруем только .csv)
function getTransactionFiles(string $dirPath): array
{
    $csvFiles = [];

    // scandir возвращает имена файлов в директории
    foreach (scandir($dirPath) as $file) {
        // Пропускаем системные директории . и ..
        if (in_array($file, ['.', '..'])) {
            continue;
        }

        // Проверяем, что это файл и у него расширение .csv
        if (is_file($dirPath . $file) && pathinfo($file, PATHINFO_EXTENSION) === 'csv') {
            $csvFiles[] = $dirPath . $file;
        }
    }
    return $csvFiles;
}

// 2. Чтение транзакций (исправлено: fgetcsv вместо fgets)
function getTransactions(string $csvFileName, ?callable $getTransactionHandler = null): array
{
    if (!file_exists($csvFileName)) {
        trigger_error('File "' . $csvFileName . '" does not exist.', E_USER_ERROR);
    }

    $csvFile = fopen($csvFileName, 'r');
    $transactions = [];

    // Читаем и игнорируем первую строку (заголовки)
    fgetcsv($csvFile);

    // fgetcsv возвращает массив (строку, разбитую по разделителю)
    while (($transaction = fgetcsv($csvFile)) !== false) {
        // Если передан обработчик — применяем его к сырым данным
        if ($getTransactionHandler !== null) {
            $transaction = $getTransactionHandler($transaction);
        }
        $transactions[] = $transaction;
    }

    fclose($csvFile); // Хороший тон — закрывать файл
    return $transactions;
}

// 3. Очистка и извлечение данных из строки
function extractTransaction(array $transactionRow): array
{
    // Деструктуризация массива
    [$date, $checkNumber, $description, $amount] = $transactionRow;

    // Очищаем сумму от $ и , и приводим к float
    $amount = (float) str_replace(['$', ','], '', $amount);

    return [
        'date' => $date,
        'checkNumber' => $checkNumber,
        'description' => $description,
        'amount' => $amount,
    ];
}

// 4. Подсчет итогов
function calculateTotals(array $transactions): array
{
    $totals = [
        'netTotal' => 0,
        'totalIncome' => 0,
        'totalExpense' => 0,
    ];

    foreach ($transactions as $transaction) {
        // Общий баланс увеличивается на сумму (если она отрицательная, баланс уменьшается)
        $totals['netTotal'] += $transaction['amount'];

        if ($transaction['amount'] >= 0) {
            $totals['totalIncome'] += $transaction['amount'];
        } else {
            $totals['totalExpense'] += $transaction['amount'];
        }
    }
    return $totals;
}
