# PDO, подготовленные выражения и защита от SQL-инъекций

> Учебное пособие по PHP 8 · [Видеоурок](https://www.youtube.com/watch?v=wcD5HlEHrnc)

В [предыдущем уроке](../62-intro-to-mysql/) мы создали реляционную базу MySQL, таблицы пользователей и счетов, научились выбирать, добавлять и изменять данные при помощи SQL. Теперь подключим PHP к базе через PDO, разберём способы получения результатов и научимся передавать значения в запрос безопасно.

## 1. Что такое PDO

PDO (PHP Data Objects) предоставляет объектно-ориентированный интерфейс доступа к базам данных. Драйверы PDO обеспечивают работу с MySQL, SQLite, PostgreSQL и другими СУБД. Методы подключения, отправки запросов, получения строк и обработки ошибок имеют общий интерфейс.

В PHP с MySQL можно работать также через расширение MySQLi.

| Возможность | PDO | MySQLi |
|---|---|---|
| Стиль API | Объектно-ориентированный | Объектно-ориентированный и процедурный |
| Поддерживаемые базы | Различные драйверы | MySQL и совместимые серверы |
| Подготовленные выражения | Позиционные и именованные параметры | Позиционные параметры |

PDO унифицирует доступ к данным, но синтаксис SQL и возможности конкретной СУБД могут различаться. При смене базы часть запросов и настроек может потребовать адаптации.

[Руководство PHP по PDO](https://www.php.net/manual/ru/book.pdo.php)

## 2. Установка и проверка драйвера

([Демонстрация настройки](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=71s))

Наличие расширения PDO само по себе означает доступность общего интерфейса. Для MySQL нужен драйвер `pdo_mysql`.

Проверяем драйверы в PHP CLI:

```powershell
php -v
php --ini
php -m
php -r 'print_r(PDO::getAvailableDrivers());'
```

В выводе ожидаем `mysql`. В XAMPP можно найти загруженный php.ini, включить строку `extension=pdo_mysql`, перезапустить Apache и проверить информацию о PHP. Автор делает это через временный вызов `phpinfo()`, затем удаляет диагностический код. У CLI и веб-сервера могут быть разные конфигурационные файлы.

Если PHP для Windows содержит `php_pdo_mysql.dll`, расширение можно включить на время одного запуска.

```powershell
php -d extension=pdo_mysql -r 'print_r(PDO::getAvailableDrivers());'
```

В ролике Джио работает с PHP-FPM в Docker. Он добавляет в Dockerfile официальный вспомогательный скрипт для установки драйвера:

```dockerfile
RUN docker-php-ext-install pdo_mysql
```

Затем пересобирает образы через Docker Compose и проверяет наличие драйвера. В нашем самостоятельном [Dockerfile](./Dockerfile) используется PHP 8.3 CLI с тем же способом установки. База запускается отдельным сервисом в [compose.yaml](./compose.yaml).

[Драйвер PDO_MYSQL](https://www.php.net/manual/ru/ref.pdo-mysql.php)

## 3. Подключение к базе данных

([Демонстрация PDO и DSN](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=170s))

Создаём объект класса PDO.

```php
$dsn = 'mysql:host=127.0.0.1;port=33063;dbname=php_lesson_63;charset=utf8mb4';
$password = getenv('DB_PASSWORD');

if ($password === false || $password === '') {
    throw new RuntimeException('Задайте DB_PASSWORD.');
}

$pdo = new PDO($dsn, 'lesson63', $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
```

Первый аргумент конструктора называется DSN (Data Source Name). Он описывает, куда подключаться.

| Часть DSN | Назначение |
|---|---|
| `mysql:` | Выбор драйвера MySQL |
| `host=127.0.0.1` | Адрес сервера |
| `port=33063` | TCP-порт сервера на локальном компьютере |
| `dbname=php_lesson_63` | Имя учебной базы |
| `charset=utf8mb4` | Кодировка соединения |

После DSN указываются имя пользователя, пароль и ассоциативный массив параметров подключения. В нашем примере используется отдельный пользователь урока, пароль читается из окружения терминала. Общая функция подключения находится в [app/database.php](./app/database.php).

### Адрес базы в Docker

В демонстрации Джио сначала пытается соединиться через localhost, получает исключение, затем пробует 127.0.0.1 и сталкивается с отказом подключения. Причина в том, что PHP работает внутри собственного контейнера. Адрес 127.0.0.1 относится к нему, а сервер MySQL работает в контейнере db.

| Где запущен PHP | Адрес сервера | Порт |
|---|---|---|
| На компьютере | 127.0.0.1 | 33063 |
| В сервисе app сети Compose | db | 3306 |

Внутри общей сети Compose имя сервиса db разрешается в адрес контейнера. На локальном компьютере порт 33063 перенаправляется в контейнер на 3306. На Linux указание localhost для PDO_MYSQL может означать подключение через Unix-сокет, поэтому для TCP-соединения используется IP-адрес или имя сервиса.

Соединение обычно существует, пока на него остаются ссылки в PHP. При необходимости PDOStatement и объект PDO можно освободить, присвоив переменным null. После завершения скрипта обычное непостоянное соединение закрывается.

### Исключения и параметры PDO

([Демонстрация ошибки подключения](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=285s))

При неправильном пароле или недоступном сервере конструктор PDO выбрасывает PDOException. В видео трассировка исключения содержит DSN и параметры подключения. Эти сведения могут попасть в HTML-ответ, журнал или сторонний сервис мониторинга.

```php
try {
    $pdo = connectToDatabase();
} catch (PDOException $exception) {
    // Пользователь получает заранее определённое сообщение.
    // Сырые аргументы конструктора и трассировку исключения не выводим.
    http_response_code(500);
    exit('Не удалось подключиться к базе.');
}
```

В PHP 8 можно настроить `zend.exception_ignore_args=On`, чтобы исключить аргументы функций из трассировки. В рабочем приложении вывод диагностических ошибок пользователю отключают, а журналы защищают. Сообщения самого исключения тоже могут содержать технические или чувствительные сведения.

Параметры передаются в конструктор или изменяются методом `setAttribute()`.

| Режим | Реакция на ошибку SQL |
|---|---|
| `PDO::ERRMODE_SILENT` | Возвращает признак ошибки, подробности доступны через errorCode() и errorInfo() |
| `PDO::ERRMODE_WARNING` | Дополнительно генерирует предупреждение E_WARNING |
| `PDO::ERRMODE_EXCEPTION` | Выбрасывает PDOException |

Начиная с PHP 8.0, режим исключений используется по умолчанию. В PHP 7 по умолчанию был тихий режим. Ошибка подключения вызывает PDOException независимо от настроенного режима.

Джио пытается создать новое PDOException с прежним кодом ошибки. Он обнаруживает TypeError, поскольку getCode() может возвращать строковый SQLSTATE (например, `23000` или `HY093`), а конструктор Exception ожидает целочисленный код. Приведение к int может потерять буквенную часть SQLSTATE. Для диагностики полезно отдельно учитывать SQLSTATE и собственный код драйвера, а наружу передавать публичное сообщение.

[Подключение PDO](https://www.php.net/manual/ru/pdo.connections.php) · [Режимы обработки ошибок](https://www.php.net/manual/ru/pdo.error-handling.php)

## 4. Выполнение запросов и получение данных

([query(), fetchAll() и режимы выборки](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=395s))

```php
$statement = $pdo->query('SELECT id, email FROM users ORDER BY id');
$users = $statement->fetchAll(PDO::FETCH_ASSOC);
```

`query()` сразу отправляет готовый SQL-запрос и при успехе возвращает PDOStatement. Объект содержит результат и методы для получения строк. `fetchAll()` возвращает массив всех оставшихся строк.

```php
foreach ($pdo->query('SELECT id, email FROM users ORDER BY id') as $user) {
    echo $user['email'] . PHP_EOL;
}
```

PDOStatement поддерживает обход через foreach. Это позволяет читать строки последовательно. Драйвер может буферизовать результат в памяти, поэтому потоковый обход сам по себе не гарантирует отсутствие буферизации.

### Режимы выборки

В видео Джио показывает результат query() с режимом по умолчанию FETCH_BOTH, переключение на FETCH_OBJ и глобальную настройку режима извлечения.

| Режим | Представление одной строки |
|---|---|
| `PDO::FETCH_BOTH` | Массив с числовыми ключами и именами столбцов |
| `PDO::FETCH_ASSOC` | Ассоциативный массив с именами столбцов |
| `PDO::FETCH_NUM` | Числовой массив |
| `PDO::FETCH_OBJ` | Объект stdClass |
| `PDO::FETCH_CLASS` | Объект указанного класса |

```php
$statement = $pdo->query('SELECT id, email FROM users WHERE id = 1');
var_dump($statement->fetch(PDO::FETCH_BOTH));
```

При FETCH_BOTH поле email доступно одновременно через индекс 1 и ключ email. При FETCH_ASSOC остаются только именованные ключи.

```php
$user = $pdo->query('SELECT id, email FROM users WHERE id = 1')
    ->fetch(PDO::FETCH_OBJ);

echo $user->email; // john@example.com
```

В конструкторе PDO можно установить `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`, чтобы не повторять режим в каждом вызове.

### Получение объектов заданного класса

```php
class UserRow
{
    public int $id;
    public string $email;
}

$users = $pdo->query('SELECT id, email FROM users ORDER BY id')
    ->fetchAll(PDO::FETCH_CLASS, UserRow::class);

echo $users[0]->email; // john@example.com
```

PDO сопоставляет имена столбцов со свойствами объекта. Если свойство отсутствует и класс имеет магический метод __set(), PDO может обратиться к нему. Создание динамических свойств обычного класса начиная с PHP 8.2 устарело, поэтому лучше явно объявлять свойства. По умолчанию FETCH_CLASS заполняет свойства перед вызовом конструктора, а флаг FETCH_PROPS_LATE меняет этот порядок.

### fetch() и fetchAll()

```php
$statement = $pdo->query('SELECT id, email FROM users ORDER BY id');
$first = $statement->fetch();
$rest = $statement->fetchAll();
```

В first будет первая запись, а в rest — оставшаяся. После исчерпания результата fetch() возвращает false, а fetchAll() — пустой массив. Для нового прохода запрос выполняют заново. Метод closeCursor() освобождает оставшийся результат перед повторным выполнением выражения.

[PDOStatement::fetch()](https://www.php.net/manual/ru/pdostatement.fetch.php)

## 5. SQL-инъекция и опасность конкатенации

([Демонстрация SQL Injection](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=555s))

SQL-инъекция возникает, когда введённое извне значение становится частью синтаксиса SQL. Например, разработчик принимает параметр email из query string и вставляет в текст запроса с помощью интерполяции.

Условие поиска выглядит примерно так:

```sql
SELECT id, email FROM users WHERE email = 'john@example.com'
```

В ролике автор показывает, как кавычка, условие OR и комментарий изменяют смысл такого запроса. Для демонстрации на двух вымышленных учебных записях используется фиксированное значение.

```php
// Учебный пример уязвимости, который не принимает внешний ввод.
$example = "missing@example.com' OR 1 = 1 -- ";
$sql = "SELECT id, email FROM users WHERE email = '$example'";
```

Получается SQL:

```sql
SELECT id, email FROM users WHERE email = 'missing@example.com' OR 1 = 1 -- '
```

Первая кавычка из значения завершает строковый литерал. Условие 1 = 1 всегда истинно, поэтому OR делает всё условие WHERE истинным. Два дефиса с пробелом начинают комментарий MySQL, который скрывает завершающую кавычку. Запрос возвращает обе учебные строки.

В настоящем приложении подобная ошибка способна привести к утечке данных, обходу условий доступа и изменениям базы в пределах полномочий подключённого пользователя. Веб-форма урока использует параметризацию во всех запросах. Небезопасный пример можно воспроизвести только в CLI на фиксированной учебной строке.

### Почему одного prepare() недостаточно

```php
$statement = $pdo->prepare($sql);
$statement->execute();
```

Если стороннее значение уже встроено в sql, prepare() получает SQL с изменённой структурой. В демонстрации результат остаётся таким же, как при query(). Для исправления требуется разделить шаблон выражения и передаваемые данные.

```php
$statement = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');
$statement->execute([$example]);
$rows = $statement->fetchAll();
```

В SQL остаётся один маркер параметра. Значение передаётся отдельно, обрабатывается драйвером как строка для сравнения с email. Результат — пустой массив, потому что такого адреса нет.

| Способ запроса с фиксированным примером | Количество строк |
|---|---|
| `query()` после конкатенации | 2 |
| `prepare()` после конкатенации | 2 |
| Подстановка значения в `?` | 0 |

Для внешнего ввода используйте подготовленные выражения. Проверка допустимых значений на уровне приложения дополняет их. Экранирование HTML через htmlspecialchars() решает отдельную задачу при выводе в браузере.

[Рекомендации OWASP по предотвращению SQL-инъекций](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)

## 6. Подготовленные SQL-выражения

([Демонстрация prepare() и execute()](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=783s))

Подготовленное выражение содержит SQL с параметрами. Использование PDO происходит в два шага.

1. prepare() создаёт объект PDOStatement с шаблоном SQL.
2. execute() передаёт значения и выполняет выражение.

Такой объект можно использовать повторно с различными параметрами.

```php
$statement = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');

foreach (['john@example.com', 'jane@example.com'] as $email) {
    $statement->execute([$email]);
    $user = $statement->fetch();

    if ($user !== false) {
        echo $user['email'] . PHP_EOL;
    }

    $statement->closeCursor();
}
```

Шаблон подготовлен один раз за пределами цикла. Сервер или драйвер может повторно использовать подготовленное выражение. Выигрыш производительности зависит от драйвера, числа выполнений и конкретного запроса.

### Позиционные параметры

```php
$statement = $pdo->prepare(
    'INSERT INTO users (email, full_name, is_active, created_at)
     VALUES (?, ?, ?, ?)'
);

$statement->execute([
    'positional@example.com',
    'Positional User',
    1,
    '2025-01-03 10:00:00',
]);
```

Значения передаются в том же порядке, что и маркеры. Кавычки вокруг вопросительного знака не нужны. При перемене порядка имя может оказаться в поле email, а адрес — в full_name. SQL успешно выполнится, если ограничения таблицы формально соблюдены, даже если данные перепутаны.

### Получение идентификатора созданной записи

INSERT обычно не предоставляет набора строк для fetch(). PDOStatement::execute() возвращает true при успехе, а для получения назначенного AUTO_INCREMENT используем PDO::lastInsertId().

```php
$id = $pdo->lastInsertId();
$statement = $pdo->prepare('SELECT id, email, full_name FROM users WHERE id = ?');
$statement->execute([$id]);
$user = $statement->fetch();
```

Метод lastInsertId() возвращает строку или false. В MySQL при успешной вставке одной записи с AUTO_INCREMENT получаем её id на том же соединении. При массовой вставке семантика зависит от драйвера и сервера; в MySQL возвращается первый автоматически назначенный идентификатор. В примере вызываем метод сразу после вставки.

Количество затронутых строк INSERT, UPDATE или DELETE можно получить с помощью `rowCount()`. Для подсчёта строк SELECT надёжнее использовать COUNT(*) либо count() после получения всех строк.

[PDO::lastInsertId()](https://www.php.net/manual/ru/pdo.lastinsertid.php) · [PDOStatement::rowCount()](https://www.php.net/manual/ru/pdostatement.rowcount.php)

### Именованные параметры

([Демонстрация именованных параметров](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=990s))

```php
$statement = $pdo->prepare(
    'INSERT INTO users (email, full_name, is_active, created_at)
     VALUES (:email, :name, :active, :date)'
);

$statement->execute([
    'name' => 'Named User',
    'date' => '2025-01-03 10:00:00',
    'active' => 1,
    'email' => 'named@example.com',
]);
```

PDO сопоставляет имена параметров с ключами массива независимо от их расположения в массиве. Используйте один стиль параметров в каждом выражении. Именованные маркеры в SQL начинаются с двоеточия. В официальных примерах PHP допускаются ключи execute() как с двоеточием, так и без него. В ролике автор проверяет поведение с помощью исходного кода расширения PDO.

При повторной вставке уже существующего email сработает UNIQUE. Для нашей таблицы MySQL возвращает SQLSTATE 23000 и код 1062. В практическом скрипте вставки заключены в транзакцию с откатом, чтобы исходные строки после выполнения сохранились. Транзакции подробно изучим в уроке 64.

[PDO::prepare()](https://www.php.net/manual/ru/pdo.prepare.php) · [PDOStatement::execute()](https://www.php.net/manual/ru/pdostatement.execute.php)

## 7. bindValue() и bindParam()

([Демонстрация связывания параметров](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=1068s))

Вместо массива в execute() можно заранее связать параметры, указав в том числе типы значений.

```php
$statement = $pdo->prepare(
    'INSERT INTO users (email, full_name, is_active, created_at)
     VALUES (:email, :name, :active, :date)'
);

$name = 'Original Name';
$isActive = true;
$date = '2025-01-03 10:00:00';

$statement->bindValue(':email', 'binding@example.com');
$statement->bindValue(':name', $name);
$statement->bindParam(':active', $isActive, PDO::PARAM_BOOL);
$statement->bindValue(':date', $date);

$name = 'Changed Name';
$isActive = false;

$statement->execute();
```

bindValue() сохраняет значение в момент связывания. bindParam() связывает маркер с PHP-переменной по ссылке. При вызове execute() используется её текущее значение.

В таблицу будет записано имя Original Name и активность 0.

| Метод | Когда берётся значение | Что можно передать |
|---|---|---|
| bindValue() | В момент вызова | Переменную, литерал или выражение |
| bindParam() | В момент execute() | Переменную, которую можно передать по ссылке |
| execute() с массивом | В момент execute() | Массив значений |

Так как bindParam() требует ссылку на переменную, вызов `bindParam(':active', true)` недопустим. Для литерала используется bindValue().

### Типы параметров

| Константа | Применение |
|---|---|
| `PDO::PARAM_STR` | Строка, тип по умолчанию |
| `PDO::PARAM_INT` | Целое число |
| `PDO::PARAM_BOOL` | Логическое значение |
| `PDO::PARAM_NULL` | SQL NULL |
| `PDO::PARAM_LOB` | Большие двоичные или текстовые данные |

Согласно документации PDO, значения массива execute() обрабатываются как PARAM_STR. Для передачи конкретного типа полезны bindValue() и bindParam(). Например, логический false следует связать как PARAM_BOOL, а ограничение LIMIT — как PARAM_INT.

### Позиционные маркеры при связывании

```php
$statement = $pdo->prepare(
    'INSERT INTO users (email, full_name, is_active, created_at)
     VALUES (?, ?, ?, ?)'
);

$statement->bindValue(1, 'indexed@example.com');
$statement->bindValue(2, 'Indexed User');
$statement->bindValue(3, 1, PDO::PARAM_INT);
$statement->bindValue(4, '2025-01-03 10:00:00');
$statement->execute();
```

Номера маркеров для bindValue() и bindParam() начинаются с единицы. В обычном позиционном массиве execute() ключи начинаются с нуля.

Если часть параметров одинаковая для всех запросов внутри цикла, их можно связать заранее. При новых значениях изменяются переменные, связанные через bindParam(), либо выполняется очередное связывание. После ручного связывания вызывают execute() без массива, чтобы использовать заданные значения и типы.

[PDOStatement::bindValue()](https://www.php.net/manual/ru/pdostatement.bindvalue.php) · [PDOStatement::bindParam()](https://www.php.net/manual/ru/pdostatement.bindparam.php)

## 8. Нативные и эмулируемые подготовленные выражения

([Демонстрация ATTR_EMULATE_PREPARES](https://www.youtube.com/watch?v=wcD5HlEHrnc&t=1323s))

PDO_MYSQL по умолчанию использует эмуляцию. При эмуляции драйвер обрабатывает шаблон и подготавливает SQL к отправке серверу. В нативном режиме сервер MySQL получает подготовленный шаблон и затем отдельно получает параметры при выполнении.

```php
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
```

Такую настройку можно передать при создании PDO. Для поддерживаемых нативных запросов контроль параметров происходит на стороне сервера. Для отдельных выражений, которые сервер не умеет подготавливать, PDO_MYSQL может прибегнуть к эмуляции.

### Повтор одного имени параметра

В видео автор добавляет новый столбец users.updated_at:

```sql
ALTER TABLE users ADD COLUMN updated_at DATETIME DEFAULT NULL;
```

В нашей схеме столбец уже объявлен. Джио хочет записать одно и то же время в created_at и updated_at. При эмуляции следующий запрос с повторяющимся именем может выполниться.

```php
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
$statement = $pdo->prepare('SELECT :date AS created_at, :date AS updated_at');
$statement->execute(['date' => '2025-01-03 10:00:00']);
```

При выключенной эмуляции этот вариант в PDO_MYSQL вызывает ошибку HY093 (Invalid parameter number). У каждого места подстановки должно быть отдельное имя.

```php
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$statement = $pdo->prepare(
    'SELECT :created_at AS created_at, :updated_at AS updated_at'
);
$date = '2025-01-03 10:00:00';
$statement->execute([
    'created_at' => $date,
    'updated_at' => $date,
]);
```

Обе колонки содержат одну и ту же дату. При позиционном варианте можно передать `[$date, $date]` двум маркерам ?.

### LIMIT и возвращаемые типы

```php
$statement = $pdo->prepare('SELECT id, email FROM users ORDER BY id LIMIT ?');
$statement->bindValue(1, 1, PDO::PARAM_INT);
$statement->execute();
$user = $statement->fetch();
```

В нативном режиме MySQL понимает маркер LIMIT. При эмуляции выражение также работает, если параметр связан как целое число. При передаче массива execute([1]) в эмулируемом режиме значение может быть оформлено как строковый литерал, что вызовет синтаксическую ошибку в LIMIT. Явное связывание PARAM_INT подходит для обоих вариантов.

В видео 2021 года Джио показывает, что после отключения эмуляции id возвращается как int вместо string. Результат зависит от драйвера, версии PHP и параметра PDO::ATTR_STRINGIFY_FETCHES. Начиная с PHP 8.1 драйвер MySQL с mysqlnd возвращает целые числа как int, а числа с плавающей точкой как float и при эмулированных выражениях, если строковое приведение отключено. DECIMAL обычно возвращается строкой, что позволяет сохранить точность суммы.

Сравнивать режимы стоит на одной версии PHP и одном драйвере, проверяя результат через get_debug_type() или var_dump().

[Изменения драйвера PDO_MYSQL в PHP 8.1](https://www.php.net/manual/ru/migration81.incompatible.php)

### Где можно использовать маркеры

Параметр заменяет целое значение. Он не может заменять имя таблицы, название столбца, ключевое слово SQL или несколько значений в одном IN(). При выборе направления сортировки или имени столбца используйте соответствующий список заранее допустимых вариантов, а значения условий по-прежнему передавайте параметрами.

```php
$allowed = ['name' => 'full_name', 'email' => 'email'];
$sort = 'name'; // Учебный пример выбора из списка.
$column = $allowed[$sort] ?? 'full_name';
$statement = $pdo->query("SELECT id, email, full_name FROM users ORDER BY $column");
```

Переменная column в SQL принимает только одно из фиксированных имён. Идентификаторы и выражения нельзя брать напрямую из GET.

## 9. Практика

Практические файлы образуют отдельный урок, основанный на таблице users предыдущего занятия.

| Файл | Назначение |
|---|---|
| [compose.yaml](./compose.yaml) | Сервисы MySQL и PHP, постоянное хранилище, локальные порты |
| [Dockerfile](./Dockerfile) | PHP 8.3 CLI с драйвером pdo_mysql |
| [schema.sql](./schema.sql) | Учебная таблица users и две исходные записи |
| [app/database.php](./app/database.php) | Настройка подключения к базе |
| [index.php](./index.php) | Примеры всех основных методов PDO |
| [public/index.php](./public/index.php) | Поиск пользователя по значению из GET с параметризацией и экранированием HTML |

### Запуск с локальным PHP

Из корневого каталога репозитория в PowerShell:

```powershell
cd 63-pdo-part1-prepared-statements
$env:MYSQL_ROOT_PASSWORD = [guid]::NewGuid().ToString('N')
$env:MYSQL_PASSWORD = [guid]::NewGuid().ToString('N')
$env:DB_PASSWORD = $env:MYSQL_PASSWORD
docker compose up -d db
docker compose logs db
```

При повторном запуске существующего тома используйте первоначальные пароли. После сообщения о готовности сервера откройте консоль под учебным пользователем:

```powershell
docker compose exec db mysql -u lesson63 -p php_lesson_63
```

Введите MYSQL_PASSWORD и выполните команды клиента mysql:

```sql
SOURCE /lesson/schema.sql;
EXIT;
```

Создание таблицы и первоначальное заполнение выполняются один раз. При использовании XAMPP откройте phpMyAdmin или MySQL-клиент под локальным администратором и создайте отдельную базу с собственным пользователем. В примере ниже замените обозначение пароля на созданный вами случайный пароль.

```sql
CREATE DATABASE php_lesson_63 CHARACTER SET utf8mb4;
CREATE USER 'lesson63'@'127.0.0.1' IDENTIFIED BY '<случайный пароль>';
GRANT ALL ON php_lesson_63.* TO 'lesson63'@'127.0.0.1';
```

Выполните schema.sql в новой базе. Задайте DB_PORT согласно порту MariaDB (обычно 3306). В DB_PASSWORD укажите пароль учебного пользователя. При подключении к XAMPP контейнер MySQL запускать не требуется.

```powershell
php -l ./index.php
php -l ./app/database.php
php -l ./public/index.php
php ./index.php
```

Если расширение не включено в CLI, используйте `php -d extension=pdo_mysql ./index.php`.

Основные фрагменты ожидаемого вывода:

```text
FETCH_BOTH: john@example.com = john@example.com
Осталось строк: 1; следующая: jane@example.com
FETCH_OBJ: john@example.com (stdClass)
FETCH_CLASS: john@example.com (UserRow)
FETCH_ASSOC: 1 | john@example.com
FETCH_ASSOC: 2 | jane@example.com

Конкатенация, число строк: 2
prepare() после конкатенации, число строк: 2
Подготовленный запрос, число строк: 0
Поиск john@example.com: john@example.com
Поиск jane@example.com: jane@example.com
Поиск missing@example.com: не найден

INSERT с ?: positional@example.com | lastInsertId(): string
Перепутанные значения: Positional User | positional@example.com
INSERT с именами: named@example.com | Named User | строк: 1
Имя: Original Name | активность: 0
Позиционное связывание: 1 строка
Повторный email: SQLSTATE 23000

Эмуляция: 2025-01-03 10:00:00 | 2025-01-03 10:00:00
Повтор имени в нативном режиме: SQLSTATE HY093
Нативный режим: 2025-01-03 10:00:00 | 2025-01-03 10:00:00
LIMIT 1 (эмуляция): john@example.com (id: int)
LIMIT 1 (нативный): john@example.com (id: int)
После отката: 2 пользователя
```

Вставки откатываются даже при исключении. Счётчик AUTO_INCREMENT может продвинуться, однако исходные две записи сохраняются.

### Проверка через браузер

Из папки урока:

```powershell
php -S 127.0.0.1:8000 -t public
```

Если требуется включить расширение на время запуска, добавьте `-d extension=pdo_mysql` перед `-S`. Откройте http://127.0.0.1:8000/ и введите john@example.com. Страница показывает одну запись с именем John Doe. Для отсутствующего адреса появится сообщение о нулевом результате. Фиксированная строка из раздела об SQL-инъекции также должна дать нулевой результат.

Веб-корнем является public. Функция подключения в app и SQL-файл расположены вне доступной браузеру директории. Проверяются тип и длина входного параметра. Все пользовательские значения участвуют в запросах через execute(), а при выводе строк применяется htmlspecialchars().

### Запуск PHP в контейнере

После первого запуска базы и выполнения schema.sql можно выполнить консольный пример через сервис app:

```powershell
docker compose run --rm --build app php index.php
```

Для веб-примера вместо этого запустите встроенный сервер PHP в контейнере:

```powershell
docker compose run --rm --service-ports app php -S 0.0.0.0:8000 -t public
```

Снаружи опубликован только адрес 127.0.0.1:8000. Контейнер app подключается к MySQL через db:3306. После остановки веб-сервера командой Ctrl+C выполните `docker compose down`, чтобы остановить сервис базы с сохранением тома.

### Результаты проверки

Все три PHP-файла прошли синтаксическую проверку на PHP 8.3.3. Консольный пример дважды запущен с драйвером pdo_mysql и одинаковым выводом в отдельной временной базе MariaDB 10.4.32 из XAMPP. После отката остались исходные две записи.

| Проверка | Результат |
|---|---|
| Конкатенация и prepare() после конкатенации | Обе записи |
| Подстановка той же строки через параметр | 0 записей |
| bindValue() и bindParam() | Исходное имя, активность 0 |
| Повтор email | SQLSTATE 23000 |
| Повтор имени в нативном режиме | SQLSTATE HY093 |
| LIMIT с PARAM_INT | Успех в обоих режимах |
| LIMIT через execute([1]) в эмуляции | SQLSTATE 42000 |
| int, float и DECIMAL | int, float и string в обоих режимах |
| ATTR_STRINGIFY_FETCHES | Числовой результат как string |
| Тихий режим, предупреждение и исключение | false / E_WARNING / PDOException |

Через встроенный сервер PHP проверены обычный поиск, отсутствующий email, строка с SQL-инъекцией, адрес с апострофом, экранирование HTML во вводе и в записи базы, пустой, слишком длинный и вложенный параметр, обращение к app/database.php извне public и ошибка подключения. Ответы содержат ожидаемые HTTP-статусы 200, 400, 404 и 500. Сырые сведения о подключении и исключении не попадают в ответ. Временная база и тестовые файлы удалены.

Конфигурация Compose с профилем php прошла `docker compose config --quiet`. Запуск MySQL 8.0 и образа PHP в Docker не выполнен из-за отказа доступа к Docker API. Практика проверена через локальный CLI PHP и MariaDB.

В следующем уроке перейдём к транзакциям, переменным окружения, PHPDotEnv и постепенному выделению работы с базой из контроллеров.
