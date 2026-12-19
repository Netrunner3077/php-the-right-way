<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

/** Указанный шаблон отсутствует или находится за пределами каталога представлений. */
final class ViewNotFoundException extends RuntimeException
{
    protected $message = 'View Not Found';
}
