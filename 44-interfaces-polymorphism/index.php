<?php

declare(strict_types=1);

use App\CollectionAgency;
use App\DebtCollectionService;
use App\DebtCollector;
use App\Rocky;

/**
 * Урок 44. Две реализации одного интерфейса и общий код вызова.
 */

// Сначала подключаем контракт, затем его реализации. __DIR__ задаёт путь от папки урока.
require_once __DIR__ . '/app/DebtCollector.php';
require_once __DIR__ . '/app/CollectionAgency.php';
require_once __DIR__ . '/app/Rocky.php';
require_once __DIR__ . '/app/DebtCollectionService.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет переносы строк в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. PHP распознаёт и класс объекта, и реализуемый им интерфейс.
$agency = new CollectionAgency();
$rocky = new Rocky();
echo 'Rocky реализует DebtCollector: ', ($rocky instanceof DebtCollector ? 'да' : 'нет'), PHP_EOL;
echo 'Rocky относится к классу CollectionAgency: ', ($rocky instanceof CollectionAgency ? 'да' : 'нет'), PHP_EOL;

// 2. Сравниваем реализации на одной и той же исходной сумме.
$service = new DebtCollectionService();
$owedAmount = 10_000;
$collectors = [
    'Агентство' => $agency,
    'Rocky' => $rocky,
];

foreach ($collectors as $label => $collector) {
    // Вызов одинаков для обоих объектов. Стратегия вычисления находится в конкретном классе.
    $collected = $service->collectDebt($collector, $owedAmount);
    echo $collected, ' из ', $owedAmount, ' центов (', $label, ')', PHP_EOL;
}
