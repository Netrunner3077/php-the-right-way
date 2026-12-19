<?php

declare(strict_types=1);

use App\App;
use App\Models\Transaction;
use App\Router;
use App\TransactionFormatter;

/**
 * Консольная демонстрация итогового проекта.
 * Если переданы пути CSV, импортирует их; без аргументов выводит текущие итоги.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Запустите пример в терминале.');
}

try {
    $config = require __DIR__ . '/app/bootstrap.php';
    $app = new App(new Router(), ['uri' => '/', 'method' => 'GET'], $config);
    $model = new Transaction();

    // Первый элемент argv — имя самого скрипта. Остальные — пути CSV.
    $files = array_slice($argv, 1);

    if ($files !== []) {
        printf("Импортировано: %d\n", $model->importFiles($files));
    }

    $report = $model->overview();
    printf("Записей: %d\n", count($report['transactions']));
    printf("Total Income: %s\n", TransactionFormatter::amount($report['totals']['income']));
    printf("Total Expense: %s\n", TransactionFormatter::amount($report['totals']['expense']));
    printf("Net Total: %s\n", TransactionFormatter::amount($report['totals']['net']));
} catch (InvalidArgumentException $exception) {
    // Ошибка содержимого CSV объявлена моделью и содержит безопасное описание.
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
} catch (Throwable $exception) {
    fwrite(STDERR, "Не удалось выполнить импорт. Проверьте конфигурацию и учебную базу.\n");
    exit(1);
}
