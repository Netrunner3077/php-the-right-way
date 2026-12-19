<?php

declare(strict_types=1);

/**
 * Урок 54. Создание, сравнение и изменение дат, интервалы и повторения.
 */

if (PHP_SAPI !== 'cli') {
    // Сохраняем тот же текстовый вывод в браузере и терминале.
    header('Content-Type: text/plain; charset=UTF-8');
}

$utc = new DateTimeZone('UTC');
$amsterdam = new DateTimeZone('Europe/Amsterdam');
$displayFormat = 'Y-m-d H:i:s P';

// 1. Зона в конструкторе задаёт смысл локального времени. setTimezone() меняет его отображение.
$date = new DateTime('2021-05-12 15:30', $utc);
$localDate = new DateTime('2021-05-12 15:30', $amsterdam);
$timestamp = $date->getTimestamp();

echo 'Время в UTC: ', $date->format($displayFormat), PHP_EOL;
echo 'Создано в Амстердаме: ', $localDate->format($displayFormat), PHP_EOL;
$date->setTimezone($amsterdam);
echo 'То же мгновение в Амстердаме: ', $date->format($displayFormat), PHP_EOL;
echo 'Часовой пояс: ', $date->getTimezone()->getName(), PHP_EOL;
echo 'Метка Unix сохранилась: ', ($date->getTimestamp() === $timestamp ? 'да' : 'нет'), PHP_EOL;

// 2. setDate() меняет календарную дату. setTime() задаёт время в зоне объекта.
// Методы DateTime возвращают тот же объект, поэтому вызовы можно записать цепочкой.
$date->setDate(2021, 4, 21)->setTime(2, 15);
echo PHP_EOL, 'Сначала сменили пояс: ', $date->format($displayFormat), PHP_EOL;

$changedInUtc = new DateTime('2021-05-12 15:30', $utc);
$changedInUtc->setDate(2021, 4, 21)->setTime(2, 15)->setTimezone($amsterdam);
echo 'Сначала установили время: ', $changedInUtc->format($displayFormat), PHP_EOL;

// 3. Явная маска определяет, какая часть строки означает день, а какая месяц.
$input = '12/05/2021 3:30PM';
$automatic = new DateTime($input, $utc);
$parsed = DateTime::createFromFormat('!d/m/Y g:iA', $input, $utc);
echo PHP_EOL, 'Разбор конструктором: ', $automatic->format($displayFormat), PHP_EOL;
if ($parsed !== false) {
    echo 'Разбор по формату: ', $parsed->format($displayFormat), PHP_EOL;
}

// Начальный ! сбрасывает незаданные поля, поэтому время равно полуночи.
$midnight = DateTime::createFromFormat('!d/m/Y', '15/05/2021', $utc);
if ($midnight !== false) {
    echo 'Дата без времени: ', $midnight->format($displayFormat), PHP_EOL;
}

// Неверный синтаксис возвращает false. Несуществующий день может дать объект и предупреждение.
$invalid = DateTime::createFromFormat('!d/m/Y', 'не дата', $utc);
echo 'Неверная строка вернула false: ', ($invalid === false ? 'да' : 'нет'), PHP_EOL;
$overflow = DateTime::createFromFormat('!d/m/Y', '31/02/2021', $utc);
$diagnostics = DateTime::getLastErrors();
if ($overflow !== false && $diagnostics !== false && $diagnostics['warning_count'] > 0) {
    echo 'Нормализация с предупреждением: ', $overflow->format('Y-m-d'), PHP_EOL;
}

// 4. Операторы сравнивают моменты времени. === проверяет тождество экземпляра.
$later = new DateTime('2021-05-25 09:15', $utc);
$earlier = new DateTime('2021-05-25 09:14', $utc);
$sameInstant = new DateTime('2021-05-25 11:15', $amsterdam);

echo PHP_EOL, '09:15 позже 09:14: ', ($later > $earlier ? 'да' : 'нет'), PHP_EOL;
echo 'Результат <=>: ', $later <=> $earlier, PHP_EOL;
echo 'Один момент по ==: ', ($later == $sameInstant ? 'да' : 'нет'), PHP_EOL;
echo 'Один экземпляр по ===: ', ($later === $sameInstant ? 'да' : 'нет'), PHP_EOL;

// 5. diff() вычисляет интервал от объекта слева до даты в аргументе.
$march = new DateTime('2021-03-15 03:25', $utc);
$difference = $march->diff($later);
$reverse = $later->diff($march);

echo PHP_EOL, 'С марта по май: ', $difference->format('%m мес. %d д. %h ч. %i мин.'), PHP_EOL;
echo 'Полные дни вперёд и назад: ', $difference->format('%R%a'), ', ', $reverse->format('%R%a'), PHP_EOL;
echo 'Флаг invert при обратном порядке: ', $reverse->invert, PHP_EOL;

// 6. P3M2D означает три календарных месяца и два дня. sub() вычитает этот интервал.
$interval = new DateInterval('P3M2D');
$shifted = clone $later;
$shifted->add($interval);
echo PHP_EOL, 'Прибавили интервал: ', $shifted->format('Y-m-d'), PHP_EOL;
$shifted->sub($interval);
echo 'Вычли интервал: ', $shifted->format('Y-m-d'), PHP_EOL;

// С invert = 1 тот же интервал направлен назад. add() теперь сдвигает дату назад.
$interval->invert = 1;
$shifted->add($interval);
echo 'Прибавили отрицательный интервал: ', $shifted->format('Y-m-d'), PHP_EOL;
// Вычитание отрицательного интервала сдвигает дату вперёд.
$shifted->sub($interval);
echo 'Вычли отрицательный интервал: ', $shifted->format('Y-m-d'), PHP_EOL;

// 7. Присваивание DateTime даёт второе имя того же объекта. clone создаёт копию.
$oneMonth = new DateInterval('P1M');
$from = new DateTime('2021-06-06', $utc);
$to = $from;
$to->add($oneMonth);
echo PHP_EOL, 'После присваивания: ', $from->format('Y-m-d'), ' / ', $to->format('Y-m-d'), PHP_EOL;

$from = new DateTime('2021-06-06', $utc);
$to = (clone $from)->add($oneMonth);
echo 'После клонирования: ', $from->format('Y-m-d'), ' / ', $to->format('Y-m-d'), PHP_EOL;

// DateTimeImmutable возвращает новый объект. Сохраняем его в переменную $toImmutable.
$fromImmutable = new DateTimeImmutable('2021-06-06', $utc);
$toImmutable = $fromImmutable->add($oneMonth);
$toImmutable->add(new DateInterval('P1Y'));
echo 'Не сохранили результат add(): ', $toImmutable->format('Y-m-d'), PHP_EOL;
$toImmutable = $toImmutable->add(new DateInterval('P1Y'));
echo 'Сохранили результат add(): ', $fromImmutable->format('Y-m-d'), ' / ', $toImmutable->format('Y-m-d'), PHP_EOL;

// 8. DatePeriod генерирует даты с заданным шагом. Используем короткий диапазон для вывода.
$start = new DateTimeImmutable('2021-05-01', $utc);
$end = new DateTimeImmutable('2021-05-04', $utc);
$oneDay = new DateInterval('P1D');
$threeDays = new DateInterval('P3D');

echo PHP_EOL, 'Конец исключён:', PHP_EOL;
foreach (new DatePeriod($start, $oneDay, $end) as $occurrence) {
    echo $occurrence->format('Y-m-d'), PHP_EOL;
}

echo 'Конец включён, шаг 3 дня:', PHP_EOL;
foreach (new DatePeriod($start, $threeDays, $end, DatePeriod::INCLUDE_END_DATE) as $occurrence) {
    echo $occurrence->format('Y-m-d'), PHP_EOL;
}

// Третий аргумент 3 означает три повторения. Начальную дату исключает флаг.
echo 'Три повторения после начала:', PHP_EOL;
foreach (new DatePeriod($start, $threeDays, 3, DatePeriod::EXCLUDE_START_DATE) as $occurrence) {
    echo $occurrence->format('Y-m-d'), PHP_EOL;
}
