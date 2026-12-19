<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

/** Отдельный тип позволяет обработать отсутствие платёжных сведений своим способом. */
final class MissingBillingInfoException extends RuntimeException
{
    // Конструктор унаследован. При вызове без аргументов PHP использует это сообщение.
    protected $message = 'Отсутствуют платёжные сведения клиента.';
}
