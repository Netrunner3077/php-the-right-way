<?php

declare(strict_types=1);

namespace App;

/**
 * Счёт с выбором сохраняемых свойств через __sleep() и восстановлением подписи.
 */
class LegacyInvoice
{
    private string $preview;

    public function __construct(public int $id, public int $amountInCents)
    {
        $this->buildPreview();
    }

    public function __sleep(): array
    {
        // Возвращаем имена объявленных свойств. Подпись можно заново вычислить из этих данных.
        return ['id', 'amountInCents'];
    }

    public function __wakeup(): void
    {
        // PHP уже восстановил id и сумму. Конструктор повторно не вызывается.
        $this->buildPreview();
    }

    public function preview(): string
    {
        return $this->preview;
    }

    private function buildPreview(): void
    {
        $this->preview = "Счёт $this->id — $this->amountInCents центов";
    }
}
