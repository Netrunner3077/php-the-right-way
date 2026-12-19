<?php

declare(strict_types=1);

namespace App;

use Iterator;

/**
 * Показывает, как foreach управляет указателем массива через пять методов Iterator.
 *
 * @implements Iterator<array-key, Invoice|false>
 */
final class InvoiceIterator implements Iterator
{
    /** @param array<array-key, Invoice> $invoices */
    public function __construct(
        private array $invoices,
        private bool $showTrace = false,
    ) {
    }

    public function rewind(): void
    {
        $this->trace(__FUNCTION__);
        // reset() ставит внутренний указатель массива на первый элемент.
        reset($this->invoices);
    }

    public function valid(): bool
    {
        $this->trace(__FUNCTION__);
        // key() возвращает null, когда указатель находится за пределами массива.
        return key($this->invoices) !== null;
    }

    public function current(): mixed
    {
        $this->trace(__FUNCTION__);
        // foreach вызывает current() после успешного valid() и получает объект счёта.
        return current($this->invoices);
    }

    public function key(): int|string|null
    {
        $this->trace(__FUNCTION__);
        // Ключом может быть число или строка. Порядок и ключи берутся из массива.
        return key($this->invoices);
    }

    public function next(): void
    {
        $this->trace(__FUNCTION__);
        // next() сдвигает указатель. Возвращаемое функцией значение здесь не используется.
        next($this->invoices);
    }

    private function trace(string $method): void
    {
        if ($this->showTrace) {
            echo '  ', $method, '()', PHP_EOL;
        }
    }
}
