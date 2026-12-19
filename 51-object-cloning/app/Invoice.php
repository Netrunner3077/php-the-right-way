<?php

declare(strict_types=1);

namespace App;

/**
 * Учебный счёт с обычным поверхностным клонированием.
 */
class Invoice
{
    // Счётчики относятся к классу и помогают увидеть порядок вызовов за один запуск.
    private static int $lastNumber = 0;
    private static int $constructorCalls = 0;

    public string $id;

    public function __construct(
        public int $amountInCents = 0,
        public ?Customer $customer = null,
    ) {
        self::$constructorCalls++;
        $this->id = self::nextId();
    }

    public static function create(): static
    {
        // Фабрика вызывает конструктор того класса, через который к ней обратились.
        return new static();
    }

    public static function constructorCalls(): int
    {
        return self::$constructorCalls;
    }

    protected static function nextId(): string
    {
        // Последовательность предсказуема и годится для учебного запуска.
        return 'INV-' . ++self::$lastNumber;
    }
}
