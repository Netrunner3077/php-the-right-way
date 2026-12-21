<?php

declare(strict_types=1);

require_once(__DIR__ . '/if-version.php');
require_once(__DIR__ . '/switch-version.php');
require_once(__DIR__ . '/match-version.php');

$color = 'Красный';

echo trafficLightIf($color), '<br>';
echo trafficLightSwitch($color), '<br>';
echo trafficLightMatch($color), '<br>';

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;