<?php

declare(strict_types=1);

/** Отдельная демонстрация порядка вывода и изменения HTTP-заголовков. */

header('Content-Type: text/plain; charset=UTF-8');
$mode = $_GET['mode'] ?? 'buffered';

// Эта ветка намеренно нарушает порядок вызовов для демонстрации E_WARNING.
if ($mode === 'late-session') {
    session_name('LESSON58DIAG');
    echo 'Первый вывод.', PHP_EOL;
    session_start();
    return;
}

if ($mode === 'late-cookie') {
    echo 'Первый вывод.', PHP_EOL;
    setcookie('lesson58_diagnostic', '1');
    return;
}

// Даже когда ini output_buffering=0, явно созданный буфер удерживает тело ответа.
ob_start();
echo 'Первый вывод.', PHP_EOL;
echo 'Заголовки отправлены: ', headers_sent() ? 'да' : 'нет', PHP_EOL;
setcookie('lesson58_diagnostic', '1');
echo 'Cookie записан в заголовок.', PHP_EOL;
ob_end_flush();
