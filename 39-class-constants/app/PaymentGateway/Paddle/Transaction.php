<?php

declare(strict_types=1);

namespace App\PaymentGateway\Paddle;

use App\Enums\Status;
use InvalidArgumentException;

/**
 * Учебная транзакция с проверкой допустимых кодов состояния.
 */
class Transaction
{
    // У каждого объекта свой $status. Общая константа задаёт начальное значение.
    private string $status = Status::PENDING;

    public function setStatus(string $status): self
    {
        // string ограничивает тип, а таблица задаёт список допустимых строк.
        // Все подписи в таблице отличны от null, поэтому isset() проверяет наличие ключа.
        if (!isset(Status::ALL_STATUSES[$status])) {
            // Выполнение метода прерывается до присваивания. Прежний статус сохраняется.
            throw new InvalidArgumentException('Неизвестный статус транзакции: ' . $status);
        }

        // $this обозначает конкретный объект, у которого вызван этот метод.
        $this->status = $status;

        // self в сигнатуре обозначает тип Transaction, а $this является самим объектом.
        // Возвращаем его, чтобы после setStatus() можно было сразу вызвать другой метод.
        return $this;
    }

    public function getStatusLabel(): string
    {
        // Используем текущий код как ключ и получаем подпись, например paid → Paid.
        return Status::ALL_STATUSES[$this->status];
    }
}
