<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;
use LogicException;
use Throwable;

/** Объединяет создание пользователя и первого счёта в одной транзакции. */
final class SignUp extends Model
{
    public function __construct(
        private readonly User $userModel,
        private readonly Invoice $invoiceModel,
    ) {
        // Конструктор дочернего класса вызывает конструктор Model явно.
        parent::__construct();

        // Если App был создан повторно, старые модели могли сохранить старое соединение.
        // Транзакция обязана охватывать запросы именно одного DB.
        if ($this->db !== $userModel->db || $this->db !== $invoiceModel->db) {
            throw new LogicException('Модели регистрации должны использовать общее подключение.');
        }
    }

    /**
     * @param array{email: string, name: string, active?: bool} $userInfo
     * @param array{amount: string} $invoiceInfo
     */
    public function register(array $userInfo, array $invoiceInfo): int
    {
        // Начинаем собственную транзакцию до try: при уже активной чужой
        // транзакции исключение не попадёт в блок собственного отката.
        $this->db->beginTransaction();

        try {
            $userId = $this->userModel->create(
                $userInfo['email'],
                $userInfo['name'],
                $userInfo['active'] ?? true,
            );
            $invoiceId = $this->invoiceModel->create($invoiceInfo['amount'], $userId);

            // Обе модели использовали одно подключение, поэтому фиксируем общую операцию.
            $this->db->commit();

            return $invoiceId;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            // Контроллер или CLI смогут обработать исходную ошибку.
            throw $exception;
        }
    }
}
