<?php

declare(strict_types=1);

namespace App;

use finfo;
use RuntimeException;

/** Демонстрирует три способа загрузки чеков и серверную проверку файлов. */
final class UploadController
{
    private const MAX_SIZE = 1024 * 1024; // 1 МиБ на один файл.
    private const ALLOWED_TYPES = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'application/pdf' => 'pdf',
    ];

    public function index(): string
    {
        return <<<'HTML'
            <h1>Загрузка файлов</h1>
            <h2>Один чек</h2>
            <form action="/upload" method="post" enctype="multipart/form-data">
                <input type="file" name="receipt" accept=".png,.jpg,.jpeg,.pdf" required>
                <button>Загрузить</button>
            </form>
            <h2>Два отдельных поля</h2>
            <form action="/upload" method="post" enctype="multipart/form-data">
                <label>Чек <input type="file" name="receipt" required></label>
                <label>Изображение <input type="file" name="myImage" required></label>
                <button>Загрузить</button>
            </form>
            <h2>Массив чеков</h2>
            <form action="/upload" method="post" enctype="multipart/form-data">
                <input type="file" name="receipt[]" multiple required>
                <button>Загрузить</button>
            </form>
            HTML;
    }

    public function upload(): string
    {
        if ($_FILES === []) {
            http_response_code(400);
            return '<p>Файлы не получены. Проверьте форму и лимит POST.</p><a href="/">Назад</a>';
        }

        $results = [];
        $hasError = false;
        // Поле receipt[] имеет другую структуру массива. Приводим файлы к единому виду.
        foreach ($_FILES as $field => $data) {
            if (!in_array($field, ['receipt', 'myImage'], true)) {
                $hasError = true;
                $results[] = '<li>Неизвестное поле загрузки.</li>';
                continue;
            }

            $files = [$data];
            if (is_array($data['error'] ?? null)) {
                $files = [];
                foreach ($data['error'] as $index => $error) {
                    $files[] = [
                        'name' => $data['name'][$index] ?? null,
                        'error' => $error,
                        'tmp_name' => $data['tmp_name'][$index] ?? null,
                        'size' => $data['size'][$index] ?? null,
                    ];
                }
            }

            foreach ($files as $file) {
                try {
                    $results[] = '<li>' . $this->save($file) . '</li>';
                } catch (RuntimeException $exception) {
                    $hasError = true;
                    $results[] = '<li>Ошибка: ' . $exception->getMessage() . '</li>';
                }
            }
        }

        // Каждый файл обрабатывается отдельно. Если один не прошёл проверку, сообщаем об этом,
        // сохраняя успешно загруженные файлы и показывая результат каждого.
        if ($hasError) {
            http_response_code(400);
        }
        return '<h1>Результат загрузки</h1><ul>' . implode('', $results) . '</ul><a href="/">Назад</a>';
    }

    private function save(array $file): string
    {
        // Проверяем код загрузки до чтения временного файла. Вложенные массивы не принимаем.
        $error = $file['error'] ?? null;
        if (!is_int($error) || $error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(match ($error) {
                UPLOAD_ERR_NO_FILE => 'Файл не выбран.',
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Превышен лимит загрузки PHP.',
                UPLOAD_ERR_PARTIAL => 'Файл загружен частично.',
                default => 'Не удалось получить файл.',
            });
        }

        $temporaryPath = $file['tmp_name'] ?? null;
        $originalName = $file['name'] ?? null;
        $size = $file['size'] ?? null;
        if (!is_string($temporaryPath) || !is_string($originalName) || !is_int($size)
            || !is_uploaded_file($temporaryPath)) {
            throw new RuntimeException('Некорректные данные загруженного файла.');
        }
        if ($size <= 0 || $size > self::MAX_SIZE) {
            throw new RuntimeException('Размер файла должен быть от 1 байта до 1 МиБ.');
        }

        // MIME из $_FILES['type'] приходит от клиента. Fileinfo определяет тип по содержимому.
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        if ($mime === false || !isset(self::ALLOWED_TYPES[$mime])) {
            throw new RuntimeException('Разрешены только PNG, JPEG и PDF.');
        }

        // Хранилище вне public; оно создаётся при первом успешном приёме файла.
        if (!is_dir(STORAGE_PATH) && !mkdir(STORAGE_PATH, 0700, true) && !is_dir(STORAGE_PATH)) {
            throw new RuntimeException('Не удалось создать каталог хранения.');
        }

        // Имя от клиента используется только для отображения. Генерируем имя на сервере,
        // а расширение берём из таблицы проверенных типов.
        $storedName = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mime];
        $destination = STORAGE_PATH . DIRECTORY_SEPARATOR . $storedName;
        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException('Не удалось сохранить файл.');
        }

        $info = pathinfo($destination);
        $original = htmlspecialchars($originalName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return 'Сохранён файл: ' . $original . ' → ' . $info['basename']
            . ' (' . $mime . ', ' . $size . ' байт)';
    }
}
