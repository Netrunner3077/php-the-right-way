<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

/**
 * Список клиентов, элементы которого проверяются при создании.
 */
class CustomerList
{
    /** @var Customer[] Клиенты в порядке добавления. */
    private array $customers = [];

    /**
     * @param Customer[] $customers Клиенты. Исходные ключи массива не сохраняются.
     * @throws InvalidArgumentException Если среди элементов есть значение другого типа.
     */
    public function __construct(array $customers)
    {
        foreach ($customers as $customer) {
            // PHP проверяет тип массива. Тип каждого элемента проверяем явно.
            if (!$customer instanceof Customer) {
                throw new InvalidArgumentException('Список принимает только объекты Customer.');
            }

            $this->customers[] = $customer;
        }
    }

    /** @return Customer[] Клиенты с последовательными числовыми ключами. */
    public function all(): array
    {
        return $this->customers;
    }
}
