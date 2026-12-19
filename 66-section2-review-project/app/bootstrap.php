<?php

declare(strict_types=1);

use App\Config;
use Dotenv\Dotenv;

/**
 * Общая загрузка Composer и конфигурации для CLI и веб-приложения.
 */

$projectDirectory = dirname(__DIR__);
$autoloadFile = $projectDirectory . '/vendor/autoload.php';

if (!is_file($autoloadFile)) {
    throw new RuntimeException('Сначала установите зависимости Composer.');
}

require_once $autoloadFile;

// Сохраняем приоритет переменных процесса, установленный в уроке 64.
// Это важно и при variables_order=GPCS, когда $_ENV изначально пуст.
foreach (['DB_DRIVER', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USER', 'DB_PASSWORD'] as $variable) {
    $value = getenv($variable);

    if ($value !== false) {
        $_ENV[$variable] = $value;
    }
}

$dotenv = Dotenv::createImmutable($projectDirectory);
$dotenv->safeLoad();

// Config получает данные через конструктор и извлекает только нужные ключи.
return new Config($_ENV + $_SERVER);
