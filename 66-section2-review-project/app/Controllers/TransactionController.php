<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Transaction;
use App\View;
use InvalidArgumentException;
use LengthException;

/** Принимает HTTP-загрузку и делегирует CSV-импорт модели. */
final class TransactionController
{
    private const MAX_FILES = 5;
    private const MAX_FILE_SIZE = 2 * 1024 * 1024;

    public function index(): View
    {
        return View::make('transactions', (new Transaction())->overview());
    }

    public function import(): string|View
    {
        $model = new Transaction();

        try {
            // Валидация HTTP-загрузки происходит до открытия транзакции.
            $files = $this->uploadedFiles();
            $model->importFiles($files);
        } catch (LengthException $exception) {
            http_response_code(413);
            return View::make('transactions', $model->overview() + ['error' => $exception->getMessage()]);
        } catch (InvalidArgumentException $exception) {
            http_response_code(400);
            return View::make('transactions', $model->overview() + ['error' => $exception->getMessage()]);
        }

        // POST-Redirect-GET: обновление страницы с таблицей не повторяет импорт.
        header('Location: /transactions', true, 303);
        return '';
    }

    /** @return list<string> Пути к файлам, принятым PHP в ходе HTTP-загрузки. */
    private function uploadedFiles(): array
    {
        // Для поля transactions[] PHP группирует атрибуты файлов в массивы.
        $upload = $_FILES['transactions'] ?? null;

        if (!is_array($upload)) {
            throw new InvalidArgumentException('Файл не получен. Проверьте форму и лимит размера запроса.');
        }

        foreach (['name', 'tmp_name', 'size', 'error'] as $key) {
            if (!isset($upload[$key]) || !is_array($upload[$key])) {
                throw new InvalidArgumentException('Некорректная структура загруженных файлов.');
            }
        }

        $keys = array_keys($upload['name']);

        if ($keys === []) {
            throw new InvalidArgumentException('Выберите хотя бы один CSV-файл.');
        }

        if (count($keys) > self::MAX_FILES) {
            throw new LengthException('За один запрос можно загрузить не более пяти файлов.');
        }

        foreach (['tmp_name', 'size', 'error'] as $key) {
            if (array_keys($upload[$key]) !== $keys) {
                throw new InvalidArgumentException('Некорректная структура загруженных файлов.');
            }
        }

        $paths = [];

        foreach ($keys as $index) {
            $name = $upload['name'][$index];
            $path = $upload['tmp_name'][$index];
            $size = $upload['size'][$index];
            $error = $upload['error'][$index];

            // Вложенные поля, пропущенные части и другие некорректные данные отклоняем.
            if (!is_string($name) || !is_string($path) || !is_int($size) || !is_int($error)) {
                throw new InvalidArgumentException('Некорректные данные загруженного файла.');
            }

            if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE || $size > self::MAX_FILE_SIZE) {
                throw new LengthException('Размер одного CSV-файла не должен превышать 2 МБ.');
            }

            if ($error !== UPLOAD_ERR_OK || $size === 0 || !is_uploaded_file($path)) {
                throw new InvalidArgumentException('Выберите непустые файлы, успешно загруженные через форму.');
            }

            // Имя файла используется только для проверки расширения.
            // Содержимое CSV дополнительно проверяется внутри модели.
            if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'csv') {
                throw new InvalidArgumentException('Разрешены только файлы с расширением .csv.');
            }

            // Читается временный путь PHP, а не путь из имени файла пользователя.
            $paths[] = $path;
        }

        return $paths;
    }
}
