<?php

declare(strict_types=1);

namespace App;

use App\Exception\MissingBillingInfoException;
use InvalidArgumentException;

/** Имитирует обработку счёта после проверки суммы и сведений клиента. */
final class Invoice
{
    public function __construct(private Customer $customer)
    {
    }

    /**
     * @throws InvalidArgumentException Если сумма меньше или равна нулю.
     * @throws MissingBillingInfoException Если платёжные сведения отсутствуют.
     */
    public function process(int $amountInCents): void
    {
        // Проверка действует для любого вызывающего кода. Сумма задана в целых центах.
        if ($amountInCents <= 0) {
            throw new InvalidArgumentException('Сумма счёта должна быть положительной.');
        }

        // trim() убирает пробелы по краям, поэтому строка из пробелов тоже считается пустой.
        if (trim($this->customer->getBillingInfo()) === '') {
            throw new MissingBillingInfoException();
        }

        // При любом из двух исключений выполнение до этой строки не доходит.
        echo 'Счёт на ', $amountInCents, ' центов обработан.', PHP_EOL;
    }
}
