<?php

declare(strict_types=1);

namespace PaymentGateway\Paddle;

use Notification\Email;

/**
 * На этом классе проверяем имена из текущего, соседнего и глобального пространств.
 */
class Transaction
{
    public function createCustomerProfile(): CustomerProfile
    {
        // И возвращаемый тип, и new используют текущий namespace PaymentGateway\Paddle.
        return new CustomerProfile();
    }

    public function createDate(): \DateTime
    {
        // Начальный \ указывает на глобальный встроенный класс DateTime.
        return new \DateTime('2026-01-15T12:00:00+00:00');
    }

    public function createNotification(): Email
    {
        // Импорт выше задаёт короткое имя для класса Notification\Email.
        return new Email();
    }
}
