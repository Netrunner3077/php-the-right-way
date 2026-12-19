<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

/** Ошибка поиска маршрута, которую входной скрипт преобразует в HTTP 404. */
final class RouteNotFoundException extends RuntimeException
{
    protected $message = '404 Not Found';
}
