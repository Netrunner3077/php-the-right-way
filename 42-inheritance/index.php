<?php

declare(strict_types=1);

use App\FancyOven;
use App\Toaster;
use App\ToasterPro;

/**
 * Урок 42. Наследование поведения, подстановка наследника и делегирование.
 */

// Сначала подключаем родительский класс, затем наследника и класс духовки.
require_once __DIR__ . '/app/Toaster.php';
require_once __DIR__ . '/app/ToasterPro.php';
require_once __DIR__ . '/app/FancyOven.php';

if (PHP_SAPI !== 'cli') {
    // Текстовый ответ сохраняет переносы строк в браузере.
    header('Content-Type: text/plain; charset=UTF-8');
}

function toastBread(Toaster $toaster): void
{
    // ToasterPro подходит под тип Toaster. Общий режим доступен обоим классам.
    $toaster->toast();
}

// 1. Три вызова addSlice() заполняют два места базового тостера.
$basic = new Toaster();
foreach (['белый хлеб', 'ржаной хлеб', 'лишний ломтик'] as $slice) {
    $basic->addSlice(slice: $slice);
}
echo "Базовый тостер\n";
toastBread($basic);

// 2. У Pro тот же метод addSlice(), но $this->size в нём равен четырём.
$pro = new ToasterPro();
foreach (['белый хлеб', 'ржаной хлеб', 'бездрожжевой хлеб', 'цельнозерновой хлеб', 'лишний ломтик'] as $slice) {
    $pro->addSlice(slice: $slice);
}
echo "\nToasterPro, общий режим\n";
toastBread($pro);
echo "\nToasterPro, дополнительный режим\n";
$pro->toastBagel();

// 3. Духовка получает отдельный компонент с двумя половинками бейгла.
$ovenToaster = new ToasterPro();
$ovenToaster->addSlice('первая половинка');
$ovenToaster->addSlice('вторая половинка');
$oven = new FancyOven($ovenToaster);
echo "\nДуховка, делегирование обычного режима\n";
$oven->toast();
echo "\nДуховка, делегирование режима бейгла\n";
$oven->toastBagel();
