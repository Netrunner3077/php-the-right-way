<?php

declare(strict_types=1);

namespace App;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Хранит элементы и делегирует перебор стандартному ArrayIterator.
 *
 * @template TValue
 * @implements IteratorAggregate<array-key, TValue>
 */
abstract class Collection implements IteratorAggregate
{
    /** @param array<array-key, TValue> $items */
    public function __construct(private array $items)
    {
    }

    /** @return Traversable<array-key, TValue> */
    public function getIterator(): Traversable
    {
        // Для каждого вызова создаём новый итератор с собственной позицией обхода.
        return new ArrayIterator($this->items);
    }
}
