<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Invoice;
use App\Models\SignUp;
use App\Models\User;
use App\View;
use InvalidArgumentException;
use PDOException;

/** Принимает данные регистрации, вызывает модели и формирует HTTP-ответ. */
final class HomeController
{
    public function index(): View
    {
        // GET только отображает форму, без записи в базу.
        return View::make('index');
    }

    public function register(): string|View
    {
        $email = $_POST['email'] ?? null;
        $name = $_POST['name'] ?? null;
        $amount = $_POST['amount'] ?? null;

        // PHP разбирает email[] как массив. Модели ожидают строковые значения.
        if (!is_string($email) || !is_string($name) || !is_string($amount)) {
            http_response_code(400);
            return View::make('index', ['message' => 'Заполните все поля формы.']);
        }

        $params = ['email' => $email, 'name' => $name, 'amount' => $amount];

        try {
            // Контроллер делегирует SQL и транзакцию моделям SignUp, User и Invoice.
            $signUp = new SignUp(new User(), new Invoice());
            $invoiceId = $signUp->register(
                ['email' => $email, 'name' => $name],
                ['amount' => $amount],
            );
        } catch (InvalidArgumentException $exception) {
            http_response_code(400);
            return View::make('index', $params + ['message' => $exception->getMessage()]);
        } catch (PDOException $exception) {
            // Ошибка 1062 MySQL означает нарушение уникального ключа.
            // В нашей схеме email — единственное вводимое уникальное поле.
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            http_response_code(409);
            return View::make('index', $params + ['message' => 'Пользователь с таким email уже существует.']);
        }

        // После commit() браузер переходит к чтению готового счёта.
        // Обновление страницы GET не создаёт ещё одну регистрацию.
        header('Location: /invoice?id=' . $invoiceId, true, 303);
        return '';
    }
}
