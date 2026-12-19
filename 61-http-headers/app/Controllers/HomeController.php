<?php

declare(strict_types=1);

namespace App\Controllers;

use App\View;
use finfo;
use RuntimeException;

/** Демонстрирует заголовки запроса, перенаправление и скачивание файла. */
final class HomeController
{
    private const MAX_SIZE = 1024 * 1024; // 1 МиБ на один файл.
    private const ALLOWED_TYPES = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'application/pdf' => 'pdf',
    ];

    public function index(): View
    {
        // HTTP-запрос может содержать произвольные ключи. Выбираем только foo
        // и проверяем тип: параметр foo[]=bar приходит массивом.
        $foo = $_GET['foo'] ?? 'bar';
        return View::make('index', ['foo' => is_string($foo) ? $foo : 'bar']);
    }

    public function upload(): View
    {
        if ($_FILES === []) {
            http_response_code(400);
            return View::make('upload-result', ['results' => ['Файлы не получены. Проверьте форму и лимит POST.']]);
        }

        $results = [];
        $hasError = false;
        // Поле receipt[] имеет другую структуру массива. Приводим файлы к единому виду.
        foreach ($_FILES as $field => $data) {
            if (!in_array($field, ['receipt', 'myImage'], true)) {
                $hasError = true;
                $results[] = 'Неизвестное поле загрузки.';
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
                    $results[] = $this->save($file);
                } catch (RuntimeException $exception) {
                    $hasError = true;
                    $results[] = 'Ошибка: ' . $exception->getMessage();
                }
            }
        }

        // Если не все файлы приняты, выводим результаты с HTTP 400, как в уроке 60.
        if ($hasError) {
            http_response_code(400);
            return View::make('upload-result', ['results' => $results]);
        }

        // После успешного POST возвращаем браузер на главную страницу.
        $this->redirect();
    }

    public function redirect(): never
    {
        // Location сообщает клиенту, куда выполнить новый запрос. 302 явно указан для примера.
        header('Location: /', true, 302);
        // header() не завершает PHP-скрипт. exit предотвращает дальнейший вывод и действия.
        exit;
    }

    public function headers(): View
    {
        // Имена заголовков нечувствительны к регистру. Выбираем несколько учебных полей.
        $incoming = array_change_key_case(getallheaders() ?: [], CASE_LOWER);
        $selected = array_intersect_key($incoming, array_flip(['accept', 'user-agent', 'content-type', 'x-lesson']));

        // true заменяет предыдущую запись с тем же именем; false добавляет следующую.
        header('X-Lesson-Mode: first');
        header('X-Lesson-Mode: final', true);
        header('X-Lesson-Demo: one');
        header('X-Lesson-Demo: two', false);

        return View::make('headers', ['incoming' => $selected, 'outgoing' => headers_list()]);
    }

    public function download(): never
    {
        // Упражнение выдаёт фиксированный учебный файл вне public.
        // Пользовательские параметры не используются для построения пути или имени скачивания.
        $path = RESOURCE_PATH . '/receipt.pdf';
        // Открываем файл до отправки заголовков, чтобы обработать ошибку чтения.
        // На Windows проверка is_readable() не всегда совпадает с результатом fopen().
        $file = is_file($path) ? @fopen($path, 'rb') : false;
        if ($file === false) {
            http_response_code(404);
            exit('Учебный файл не найден.');
        }
        $stat = fstat($file);
        if ($stat === false) {
            fclose($file);
            http_response_code(500);
            exit('Не удалось получить размер учебного файла.');
        }

        // Content-Type сообщает формат тела, Content-Disposition предлагает имя при скачивании.
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="myfile.pdf"');
        header('Content-Length: ' . $stat['size']);
        // fpassthru() отправляет байты уже открытого файла, как readfile() в ролике.
        fpassthru($file);
        fclose($file);
        exit;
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
        // Возвращаем данные как текст. Экранирование выполняет представление upload-result.php.
        return 'Сохранён файл: ' . $originalName . ' → ' . $info['basename']
            . ' (' . $mime . ', ' . $size . ' байт)';
    }
}
