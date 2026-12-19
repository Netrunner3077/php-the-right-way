<?php

declare(strict_types=1);

/**
 * У клиента может быть платёжный профиль.
 */
class Customer
{
    // new Customer() создаёт клиента со свойством, уже инициализированным null.
    public function __construct(private ?PaymentProfile $paymentProfile = null)
    {
    }

    public function getPaymentProfile(): ?PaymentProfile
    {
        return $this->paymentProfile;
    }

    public function setPaymentProfile(PaymentProfile $paymentProfile): void
    {
        // Метод сохраняет переданный объект. void означает, что он не возвращает результат.
        $this->paymentProfile = $paymentProfile;
    }
}
