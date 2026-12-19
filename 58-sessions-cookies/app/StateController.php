<?php

declare(strict_types=1);

namespace App;

/** Наблюдаем данные сессии и cookies в разных HTTP-запросах. */
final class StateController
{
    private const COOKIE_NAME = 'lesson58_username';

    public function index(): string
    {
        // Если счётчик ещё не создан, берём ноль. PHP запишет новое значение в сессию.
        $_SESSION['count'] = ($_SESSION['count'] ?? 0) + 1;
        return $this->status('Главная страница: счётчик увеличен.');
    }

    public function invoices(): string
    {
        // Другой маршрут видит ту же сессию, но не изменяет счётчик.
        return $this->status('Страница счетов: счётчик сохранён.');
    }

    public function reset(): string
    {
        // Удаляем только один ключ, сохраняя идентификатор сессии и остальные данные.
        unset($_SESSION['count']);
        return $this->status('Счётчик удалён.');
    }

    public function setCookie(): string
    {
        // Срок действия — абсолютная метка Unix. Через 10 секунд клиент перестанет отправлять cookie.
        setcookie(self::COOKIE_NAME, 'Gio', [
            'expires' => time() + 10,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        // $_COOKIE описывает входящий запрос. Новое значение будет видно при следующем.
        return $this->status('Cookie отправлен клиенту на 10 секунд.');
    }

    public function deleteCookie(): string
    {
        // Совпадающие имя и путь, истёкший срок — указание браузеру удалить cookie.
        setcookie(self::COOKIE_NAME, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return $this->status('Cookie удаляется после получения ответа.');
    }

    private function status(string $message): string
    {
        $count = $_SESSION['count'] ?? 'нет';

        // Cookie контролируется клиентом, поэтому проверяем тип и экранируем значение для HTML.
        $incoming = $_COOKIE[self::COOKIE_NAME] ?? null;
        $cookie = is_string($incoming) ? $incoming : 'нет';
        $cookie = htmlspecialchars($cookie, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<h1>' . $message . '</h1>'
            . '<p>Счётчик сессии: ' . $count . '</p>'
            . '<p>Входящий cookie: ' . $cookie . '</p>'
            . '<p><a href="/">Главная</a> | <a href="/invoices">Счета</a></p>'
            . '<form method="post" action="/session/reset"><button>Сбросить счётчик</button></form>'
            . '<form method="post" action="/cookie/set"><button>Установить cookie</button></form>'
            . '<form method="post" action="/cookie/delete"><button>Удалить cookie</button></form>';
    }
}
