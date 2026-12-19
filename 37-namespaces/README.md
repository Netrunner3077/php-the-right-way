# Пространства имён в PHP

> Учебное пособие по PHP 8 · [Видеоурок](https://www.youtube.com/watch?v=Jni9c0-NjrY)

В [уроке 36](../36-constructor-promotion-nullsafe/) класс `Transaction` объявлялся в глобальном пространстве. Program With Gio начинает этот урок с двух одноимённых классов в каталогах Stripe и Paddle. При подключении обоих файлов PHP сообщает о повторном объявлении. Директива `namespace` даёт каждому классу своё полное имя. Тот же принцип применяется к интерфейсам, трейтам, перечислениям, функциям и константам.

## Объявление пространства

В [демонстрации](https://www.youtube.com/watch?v=Jni9c0-NjrY&t=110s) автор добавляет `namespace` в файлы обоих классов. Следующий файл объявляет `PaymentGateway\Paddle\Transaction`.

```php
<?php

declare(strict_types=1);

namespace PaymentGateway\Paddle;

class Transaction
{
}
```

Если файл использует пространство имён, объявление ставится в начале файла. Перед ним допустима инструкция `declare`. Вывод и другие инструкции располагаются после `namespace`. Обратный слеш `\` разделяет части имени. В практическом примере имена каталогов совпадают с частями пространства для навигации по файлам. PHP берёт имя из объявления и загружает файл по пути, переданному в `require_once`. Автозагрузка разбирается в следующем уроке. [Объявление пространств имён в руководстве PHP](https://www.php.net/manual/ru/language.namespaces.definition.php)

При отсутствии `namespace` классы из любых каталогов попадают в глобальное пространство. Два объявления `class Transaction` там вызывают фатальную ошибку. Повторное объявление функции с тем же именем тоже завершает выполнение. При повторном объявлении константы в примере PHP выводит предупреждение.

## Как PHP разрешает имя

Внутри `PaymentGateway\Paddle` автор создаёт `CustomerProfile` коротким именем, потому что класс объявлен в том же пространстве. Вариант `new DateTime()` без импорта ищет `PaymentGateway\Paddle\DateTime`. Если такого класса нет, PHP сообщает об ошибке, даже когда встроенный `DateTime` доступен. Для встроенного класса подойдут `new \DateTime()` и `use DateTime;` с последующим `new DateTime()`. Если объявить локальный `DateTime`, без импорта короткое имя будет указывать на этот локальный класс. [Примеры в ролике](https://www.youtube.com/watch?v=Jni9c0-NjrY&t=340s)

| Вид имени | Пример в `PaymentGateway\Paddle` | Как PHP определяет полное имя |
|---|---|---|
| Неквалифицированное | `CustomerProfile` | Для класса PHP проверяет импорт короткого имени. Если его нет, добавляет текущее пространство. Получается `PaymentGateway\Paddle\CustomerProfile`. |
| Квалифицированное | `Notification\Email` | PHP проверяет импорт первой части `Notification`. Без такого импорта имя становится `PaymentGateway\Paddle\Notification\Email`. |
| Полностью квалифицированное | `\Notification\Email` | Начальный `\` задаёт поиск от глобального пространства. Целевое имя `Notification\Email`. |
| Относительное | `namespace\CustomerProfile` | `namespace\` явно подставляет текущее пространство. Получается `PaymentGateway\Paddle\CustomerProfile`. |

Когда класс уже загружен, `new \Notification\Email()` создаёт объект из соседнего пространства. В примере автора `new Notification\Email()` без импорта приводит к ошибке с именем `PaymentGateway\Paddle\Notification\Email`. Это имя в сообщении помогает понять, откуда PHP начал поиск. Выражение `CustomerProfile::class` выводит разрешённое имя строкой. Оно подходит для проверки того, как PHP прочитал запись, даже если такого класса ещё нет. [Разбор ошибки с Notification\Email](https://www.youtube.com/watch?v=Jni9c0-NjrY&t=595s) · [Правила разрешения имён PHP](https://www.php.net/manual/ru/language.namespaces.rules.php)

## Импорт имён и псевдонимы

`use` связывает короткое имя с полным внутри файла. Директива обрабатывается при компиляции и не загружает код класса. В глобальном `index.php` обычный импорт `use PaymentGateway\Paddle\Transaction;` даёт короткое имя `Transaction`. Второй импорт с таким же коротким именем вызовет ошибку ещё до создания объектов. Псевдоним `as StripeTransaction` устраняет конфликт. Этот же приём применим, когда короткое имя импорта совпадает с классом, объявленным в файле. [Псевдонимы в ролике](https://www.youtube.com/watch?v=Jni9c0-NjrY&t=894s)

```php
use PaymentGateway\Paddle\{CustomerProfile, Transaction};
use PaymentGateway\Stripe\Transaction as StripeTransaction;
use Notification as Notifications;

$paddle = new Transaction();
$stripe = new StripeTransaction();
$profile = new CustomerProfile();
$email = new Notifications\Email();
```

Фигурные скобки в групповом импорте раскрываются в отдельные импорты с общим префиксом. Импорт пространства задаёт сокращённый префикс. Префикс `Notifications` раскрывается при обращении `Notifications\Email`, а для короткого `Email` нужен отдельный импорт. Подключённый файл использует собственные объявления пространства и импорта. Например, псевдоним `StripeTransaction`, заданный в `index.php`, внутри `PaymentGateway/Paddle/names.php` без собственного импорта разрешится в `PaymentGateway\Paddle\StripeTransaction`. [Групповой импорт и область действия в ролике](https://www.youtube.com/watch?v=Jni9c0-NjrY&t=1044s) · [Импорт имён в PHP](https://www.php.net/manual/ru/language.namespaces.importing.php)

## Функции и константы

Для неквалифицированных имён функций и констант без импорта PHP сначала проверяет текущее пространство, а при отсутствии локального определения обращается к глобальному. В ролике `explode(',', 'hello,world')` сначала вызывает встроенную функцию и возвращает массив. После добавления `PaymentGateway\Paddle\explode()` тот же вызов выбирает локальную функцию. Запись `\explode()` явно обращается к встроенной. В практике `strlen('PHP')` и `PHP_EOL` показывают глобальный поиск функции и константы при отсутствии локальных определений. Для квалифицированных имён с префиксом, например `Library\explode()`, такого запасного поиска нет. [Пример с explode в ролике](https://www.youtube.com/watch?v=Jni9c0-NjrY&t=728s) · [Глобальный поиск функций и констант](https://www.php.net/manual/ru/language.namespaces.fallback.php)

Короткие имена для функции и константы задаются отдельными директивами.

```php
use function PaymentGateway\Paddle\showNameResolution;
use const PaymentGateway\Paddle\GATEWAY;

echo GATEWAY, PHP_EOL; // Paddle
showNameResolution();
```

В [names.php](PaymentGateway/Paddle/names.php) функция выполняется внутри `PaymentGateway\Paddle`, где она объявлена. Место вызова или импорта не меняет правила разрешения её внутренних имён.

## Практика

В [index.php](index.php) загружаются определения двух `Transaction`, профиля клиента, класса `Email` и учебных функций. Пример автономен. Запусти его из корня репозитория.

```powershell
Get-ChildItem ./37-namespaces -Recurse -Filter '*.php' | ForEach-Object { php -l $_.FullName }
php ./37-namespaces/index.php
```

| Проверка | Ожидаемый результат |
|---|---|
| Создание двух транзакций | `PaymentGateway\Paddle\Transaction` и `PaymentGateway\Stripe\Transaction`. |
| Короткое имя `CustomerProfile` внутри Paddle | `PaymentGateway\Paddle\CustomerProfile`. |
| Встроенный `\DateTime` | `DateTime`. |
| Импорт класса `Email`, его полное имя и импорт префикса | Во всех трёх случаях `Notification\Email`. |
| Вызовы `explode()` и `\explode()` из Paddle | Сначала строка с меткой локальной функции, затем `hello \| world` через встроенную. |
| Импорт имени в одном файле | В `index.php` псевдоним создаёт объект Stripe. В `names.php` отсутствие импорта видно по строке `PaymentGateway\Paddle\StripeTransaction`. |

Для воспроизведения ошибки из ролика в отдельной копии убери `as StripeTransaction` из импорта и выполни `php -l index.php`. PHP сообщит, что имя `Transaction` уже используется. В другой копии верни псевдоним, убери начальный `\` перед `new \DateTime(...)` в файле Paddle и запусти `php index.php`. PHP будет искать `PaymentGateway\Paddle\DateTime`.
