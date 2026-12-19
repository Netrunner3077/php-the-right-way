<?php

declare(strict_types=1);

namespace PaymentGateway\Paddle;

// Константу можно импортировать в другом файле через use const.
const GATEWAY = 'Paddle';

/**
 * Учебная одноимённая функция. Она возвращает метку, чтобы отличить её от встроенной.
 */
function explode(string $separator, string $value): string
{
    return 'локальная explode: ' . str_replace($separator, ' | ', $value);
}

function showNameResolution(): void
{
    // У explode() есть локальное определение. Начальный \ выбирает встроенную функцию.
    echo 'Локальная функция: ', explode(',', 'hello,world'), "\n";
    echo 'Глобальная функция: ', implode(' | ', \explode(',', 'hello,world')), "\n";

    // strlen() и PHP_EOL в текущем пространстве не объявлены. PHP находит их глобально.
    echo 'Глобальный поиск strlen: ', strlen('PHP'), PHP_EOL;
    echo 'Локальная константа: ', GATEWAY, PHP_EOL;

    // namespace\ указывает на текущий префикс. ::class показывает полное имя строкой.
    echo 'Явно текущее пространство: ', namespace\Transaction::class, PHP_EOL;

    // Импорт StripeTransaction в index.php здесь недоступен. ::class позволяет
    // увидеть, какое имя выберет PHP, даже когда класс с этим именем не объявлен.
    echo 'Имя без импорта в этом файле: ', StripeTransaction::class, PHP_EOL;
}
