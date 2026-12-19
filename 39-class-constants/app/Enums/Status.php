<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Коды состояния транзакции и подписи для их отображения.
 */
class Status
{
    // public позволяет другим классам обращаться к кодам, например через Status::PAID.
    // Имена констант пишутся без $, а строковые значения можно сохранить в свойстве.
    public const PAID = 'paid';
    public const PENDING = 'pending';
    public const DECLINED = 'declined';

    // self обозначает класс Status. Ключи берём из констант, а значения показываем читателю.
    // Одна таблица позволяет и проверять код, и получать соответствующую подпись.
    public const ALL_STATUSES = [
        self::PAID => 'Paid',
        self::PENDING => 'Pending',
        self::DECLINED => 'Declined',
    ];
}
