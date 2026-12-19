<?php

declare(strict_types=1);

namespace App\PaymentGateway\Paddle;

/**
 * Учебная транзакция с закрытой суммой и одним методом обработки.
 */
class Transaction
{
    public function __construct(private float $amount)
    {
        // Продвижение свойств записывает сумму в закрытое свойство при создании объекта.
    }

    public function process(): string
    {
        // Сначала готовим квитанцию, затем передаём её на следующий шаг.
        // Оба вызова находятся внутри класса и доступны благодаря $this.
        $receipt = $this->generateReceipt();

        return $this->sendEmail($receipt);
    }

    public function hasSameAmountAs(self $other): bool
    {
        // self означает Transaction. Метод класса может прочитать private у другого экземпляра.
        // Сравнение возвращает true или false и сохраняет состояние обоих объектов.
        return $this->amount === $other->amount;
    }

    private function generateReceipt(): string
    {
        // Форматирование суммы для вывода остаётся внутри класса.
        $formattedAmount = number_format($this->amount, 2, '.', '');

        return 'Квитанция на сумму ' . $formattedAmount;
    }

    private function sendEmail(string $receipt): string
    {
        // Учебный шаг возвращает текст. Обращения к почтовой службе здесь нет.
        return 'Имитация отправки письма. ' . $receipt;
    }
}
