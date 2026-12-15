<?php

/**
 * Файл public/index.php
 * 
 * Это Front Controller (единая точка входа). 
 * Браузер обращается ТОЛЬКО к этому файлу. 
 * Он настраивает окружение и подключает остальные части приложения.
 */

declare(strict_types = 1);

// Определяем корневую директорию проекта. 
// __DIR__ возвращает путь к текущей папке (public). 
// dirname(__DIR__) поднимается на уровень выше (в корень 31-mini-project-overview).
$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;

// Определяем константы путей (хорошая практика, чтобы не хардкодить пути).
// Это защищает от опечаток в путях и позволяет легко менять структуру.
define('APP_PATH', $root . 'app' . DIRECTORY_SEPARATOR);
define('FILES_PATH', $root . 'transaction_files' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', $root . 'views' . DIRECTORY_SEPARATOR);

// Подключаем логику приложения.
// Внутри app.php произойдут все вычисления и создадутся переменные ($transactions, $totals).
require APP_PATH . 'app.php';

// Подключаем HTML-шаблон для вывода.
// Переменные, созданные в app.php, будут доступны внутри transactions.php
require VIEWS_PATH . 'transactions.php';