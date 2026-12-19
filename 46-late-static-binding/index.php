<?php

declare(strict_types=1);

use App\Report;
use App\SalesReport;

/**
 * Урок 46. Сравнение self, static и $this на базовом классе и наследнике.
 */

// Сначала подключаем родительский класс. __DIR__ указывает на каталог урока.
require_once __DIR__ . '/app/Report.php';
require_once __DIR__ . '/app/SalesReport.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет переносы строк и русские подписи в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

$report = new Report();
$salesReport = new SalesReport();

// 1. Один унаследованный метод читает свойство каждого экземпляра через $this.
echo '$this->name: ', $report->nameFromInstance(), ' / ', $salesReport->nameFromInstance(), PHP_EOL;

// 2. Сравниваем сам класс объявления и класс, через который вызвали метод.
echo 'self::$defaultName: ', Report::nameWithSelf(), ' / ', SalesReport::nameWithSelf(), PHP_EOL;
echo 'static::$defaultName: ', Report::nameWithStatic(), ' / ', SalesReport::nameWithStatic(), PHP_EOL;
echo 'static::$defaultName из объекта: ', $salesReport->staticNameFromInstance(), PHP_EOL;

// 3. Порядок имён в выводе соответствует self::class, static::class и get_called_class().
echo 'Классы внутри SalesReport::classNames(): ', implode(' / ', SalesReport::classNames()), PHP_EOL;

// 4. Каждый вызов выбирает константу KIND и метод prefix() с учётом вызванного класса.
echo 'Метка Report: ', Report::label(), PHP_EOL;
echo 'Метка SalesReport: ', SalesReport::label(), PHP_EOL;

// 5. ::class после выражения с объектом показывает класс созданного экземпляра.
echo 'SalesReport::makeWithSelf(): ', SalesReport::makeWithSelf()::class, PHP_EOL;
echo 'Report::make(): ', Report::make()::class, PHP_EOL;
echo 'SalesReport::make(): ', SalesReport::make()::class, PHP_EOL;
