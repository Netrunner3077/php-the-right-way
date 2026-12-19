<?php

declare(strict_types=1);

use Dotenv\Dotenv;

/**
 * Загрузка Composer и проверка конфигурации перед подключением к MySQL.
 */

// __DIR__ указывает на app/, а dirname() возвращает корень урока.
$projectDirectory = dirname(__DIR__);
$autoloadFile = $projectDirectory . '/vendor/autoload.php';

if (!is_file($autoloadFile)) {
    throw new RuntimeException('Сначала установите зависимости Composer.');
}

require_once $autoloadFile;

// Некоторые конфигурации PHP не заполняют $_ENV при старте.
// Явно переносим только необходимые переменные процесса в этот массив,
// чтобы они имели приоритет одинаково в CLI, веб-сервере и контейнере.
$requiredVariables = ['DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USER', 'DB_PASSWORD'];

foreach ($requiredVariables as $variable) {
    $value = getenv($variable);

    if ($value !== false) {
        $_ENV[$variable] = $value;
    }
}

// createImmutable() сохраняет значения, уже переданные окружением процесса.
// safeLoad() позволяет запускаться в Docker, где .env заменяют переменные окружения.
$dotenv = Dotenv::createImmutable($projectDirectory);
$dotenv->safeLoad();

// Проверяем наличие всех необходимых параметров перед подключением.
$dotenv->required($requiredVariables)->notEmpty();
$dotenv->required('DB_PORT')->isInteger();

// PHPDotEnv записывает значения в $_ENV и $_SERVER.
// В CLI с variables_order=GPCS переменные процесса могут быть только в $_SERVER.
$port = (int) ($_ENV['DB_PORT'] ?? $_SERVER['DB_PORT']);

if ($port < 1 || $port > 65535) {
    throw new RuntimeException('Порт базы должен находиться в диапазоне от 1 до 65535.');
}

// Возвращаем конфигурацию из подключаемого файла. Пароль не выводим.
return [
    'host' => $_ENV['DB_HOST'] ?? $_SERVER['DB_HOST'],
    'port' => $port,
    'database' => $_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'],
    'user' => $_ENV['DB_USER'] ?? $_SERVER['DB_USER'],
    'password' => $_ENV['DB_PASSWORD'] ?? $_SERVER['DB_PASSWORD'],
];
