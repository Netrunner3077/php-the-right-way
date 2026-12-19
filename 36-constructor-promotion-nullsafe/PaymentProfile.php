<?php

declare(strict_types=1);

/**
 * Учебный платёжный профиль с целочисленным идентификатором.
 */
class PaymentProfile
{
    // public позволяет прочитать id из index.php. Аргумент становится свойством.
    public function __construct(public int $id)
    {
    }
}
