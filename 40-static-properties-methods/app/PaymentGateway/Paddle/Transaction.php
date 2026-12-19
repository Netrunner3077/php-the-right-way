<?php

declare(strict_types=1);

namespace App\PaymentGateway\Paddle;

use App\Formatter;

/**
 * Транзакция с собственными данными и общим счётчиком вызовов конструктора.
 */
class Transaction
{
    // У класса одно значение счётчика. private закрывает прямое чтение и запись извне.
    private static int $count = 0;

    public function __construct(
        // Продвижение свойств сохраняет сумму и описание в создаваемом объекте.
        public float $amount,
        public string $description,
    ) {
        // self означает класс Transaction. ++ увеличивает общий счётчик на единицу.
        self::$count++;
    }

    public static function getCount(): int
    {
        // Метод вызывается без объекта. Он читает свойство класса через self::.
        return self::$count;
    }

    /** @return list<string> */
    public function process(): array
    {
        // Обычный метод может прочитать сумму текущего объекта через $this.
        // array_map() передаст её как аргумент обратного вызова.
        return array_map(
            static function (float $amount): string {
                // У статического замыкания нет $this. Ему достаточно переданной суммы.
                return Formatter::formatAmount($amount);
            },
            [$this->amount],
        );
    }
}
