<?php

declare(strict_types=1);

namespace App;

use UnexpectedValueException;

/**
 * Счёт с явным форматом сериализации.
 */
class Invoice
{
    public function __construct(
        public int $id,
        public int $amountInCents,
        public string $label,
        public string $runtimeNote = '',
    ) {
    }

    public function __serialize(): array
    {
        // Ключи массива могут отличаться от имён свойств. Версия описывает формат записи.
        // Base64 здесь кодирует учебную метку. Текущее примечание в строку не попадает.
        return [
            'version' => 1,
            'id' => $this->id,
            'amount_cents' => $this->amountInCents,
            'label_base64' => base64_encode($this->label),
        ];
    }

    public function __unserialize(array $data): void
    {
        // Проверяем структуру и типы полей перед присваиванием.
        if (($data['version'] ?? null) !== 1
            || !is_int($data['id'] ?? null)
            || !is_int($data['amount_cents'] ?? null)
            || !is_string($data['label_base64'] ?? null)
        ) {
            throw new UnexpectedValueException('Неподдерживаемый формат записи счёта.');
        }

        $label = base64_decode($data['label_base64'], true);
        if ($label === false) {
            throw new UnexpectedValueException('Метка счёта содержит некорректный Base64.');
        }

        // При восстановлении PHP вызывает этот метод. Здесь заполняем все свойства явно.
        $this->id = $data['id'];
        $this->amountInCents = $data['amount_cents'];
        $this->label = $label;
        $this->runtimeNote = '';
    }
}
