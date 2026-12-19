# PHP The Right Way — учебный курс

Личный конспект и практика по курсу
[«Learn PHP The Right Way»](https://www.youtube.com/playlist?list=PLr3d3QYzkw2xabQRUpcZ_IBk9W50M9pe-)
от **Program With Gio**.

Курс состоит из 139 видео. В репозитории собраны **уроки 01–66**, включая итоговый проект второго раздела по импорту транзакций на PHP с MVC, MySQL и PDO.

## Содержание

### Уроки 01–30

Базовый курс PHP 8: от установки до работы с файловой системой. Уроки 31–32 образуют завершающий мини-проект базового раздела.

| # | Тема | Папка |
|---|---|---|
| 01 | Установка PHP и веб-серверы | [`01-php-setup`](./01-php-setup/) |
| 02 | Базовый синтаксис | [`02-basic-syntax`](./02-basic-syntax/) |
| 03 | Константы и переменные переменные | [`03-constants-variables`](./03-constants-variables/) |
| 04 | Типы данных и приведение типов | [`04-data-types-casting`](./04-data-types-casting/) |
| 05 | Логический тип (Boolean) | [`05-boolean`](./05-boolean/) |
| 06 | Целые числа (Integer) | [`06-integer`](./06-integer/) |
| 07 | Числа с плавающей запятой (Float) | [`07-float`](./07-float/) |
| 08 | Строки: Heredoc и Nowdoc | [`08-string-heredoc-nowdoc`](./08-string-heredoc-nowdoc/) |
| 09 | Тип данных Null | [`09-null`](./09-null/) |
| 10 | Массивы | [`10-array`](./10-array/) |
| 11 | Выражения | [`11-expressions`](./11-expressions/) |
| 12 | Операторы, часть 1 | [`12-operators-p1`](./12-operators-p1/) |
| 13 | Операторы, часть 2 | [`13-operators-p2`](./13-operators-p2/) |
| 14 | Приоритет и ассоциативность операторов | [`14-operator-precedence`](./14-operator-precedence/) |
| 15 | Условные операторы: if, else, elseif | [`15-control-structures-if-else`](./15-control-structures-if-else/) |
| 16 | Циклы: while, do-while, for, foreach. break и continue | [`16-loops-break-continue`](./16-loops-break-continue/) |
| 17 | Оператор switch | [`17-switch`](./17-switch/) |
| 18 | Выражение match | [`18-match`](./18-match/) |
| 19 | Оператор return и директива declare | [`19-return-declare-tickable`](./19-return-declare-tickable/) |
| 20 | Включение файлов: include, require, _once | [`20-include-require`](./20-include-require/) |
| 21 | Создание функций | [`21-functions`](./21-functions/) |
| 22 | Параметры функций: именованные аргументы, variadic, splat | [`22-function-params-variadic`](./22-function-params-variadic/) |
| 23 | Области видимости и статические переменные | [`23-variable-scope-static`](./23-variable-scope-static/) |
| 24 | Анонимные функции, замыкания, стрелочные функции | [`24-closures-arrow-functions`](./24-closures-arrow-functions/) |
| 25 | Работа с датами и часовыми поясами | [`25-dates-timezones`](./25-dates-timezones/) |
| 26 | Функции для работы с массивами | [`26-arrays-functions`](./26-arrays-functions/) |
| 27 | Конфигурация PHP: php.ini | [`27-php-ini`](./27-php-ini/) |
| 28 | Обработка ошибок | [`28-error-handling`](./28-error-handling/) |
| 29 | Настройка Apache и виртуальных хостов | [`29-apache-vhosts`](./29-apache-vhosts/) |
| 30 | Работа с файловой системой | [`30-filesystem`](./30-filesystem/) |
| 31 | Обзор мини-проекта | [`31-mini-project-overview`](./31-mini-project-overview/) |
| 32 | Реализация мини-проекта на процедурном PHP | [`32-building-procedural-app`](./32-building-procedural-app/) |

> Каждый урок содержит `README.md` с конспектом. Точка входа автономных примеров — `index.php`, а для мини-приложений используется отдельный каталог `public/`.

### Уроки 31–66

Уроки 33–66 охватывают ООП, веб-приложения и базы данных второго раздела.

| # | Тема | Папка |
|---|---|---|
| 33 | Введение в ООП | [`33-oop-intro`](./33-oop-intro/) |
| 34 | Docker, Nginx и PHP-FPM | [`34-docker-nginx-phpfpm`](./34-docker-nginx-phpfpm/) |
| 35 | Классы, объекты, типизированные свойства, конструкторы и деструкторы | [`35-classes-objects-constructors`](./35-classes-objects-constructors/) |
| 36 | Продвижение свойств конструктора и оператор `?->` | [`36-constructor-promotion-nullsafe`](./36-constructor-promotion-nullsafe/) |
| 37 | Пространства имён | [`37-namespaces`](./37-namespaces/) |
| 38 | Стандарты оформления, Composer и автозагрузка PSR-4 | [`38-autoloading-composer`](./38-autoloading-composer/) |
| 39 | Константы классов | [`39-class-constants`](./39-class-constants/) |
| 40 | Статические свойства и методы | [`40-static-properties-methods`](./40-static-properties-methods/) |
| 41 | Инкапсуляция и абстракция | [`41-encapsulation-abstraction`](./41-encapsulation-abstraction/) |
| 42 | Наследование | [`42-inheritance`](./42-inheritance/) |
| 43 | Абстрактные классы и методы | [`43-abstract-classes`](./43-abstract-classes/) |
| 44 | Интерфейсы и полиморфизм | [`44-interfaces-polymorphism`](./44-interfaces-polymorphism/) |
| 45 | Магические методы | [`45-magic-methods`](./45-magic-methods/) |
| 46 | Позднее статическое связывание | [`46-late-static-binding`](./46-late-static-binding/) |
| 47 | Трейты и их ограничения | [`47-traits`](./47-traits/) |
| 48 | Анонимные классы | [`48-anonymous-classes`](./48-anonymous-classes/) |
| 49 | Хранение переменных, `zval` и сравнение объектов | [`49-variable-storage-comparison`](./49-variable-storage-comparison/) |
| 50 | DocBlock для классов и методов | [`50-docblock`](./50-docblock/) |
| 51 | Клонирование объектов и `__clone()` | [`51-object-cloning`](./51-object-cloning/) |
| 52 | Сериализация объектов и связанные магические методы | [`52-serialize-objects`](./52-serialize-objects/) |
| 53 | Исключения и `try/catch/finally` | [`53-oop-error-handling`](./53-oop-error-handling/) |
| 54 | Объекты даты и времени | [`54-datetime-object`](./54-datetime-object/) |
| 55 | Итераторы и тип `iterable` | [`55-iterators-iterable`](./55-iterators-iterable/) |
| 56 | Суперглобальные переменные и базовая маршрутизация | [`56-superglobals-routing`](./56-superglobals-routing/) |
| 57 | Формы и обработка GET и POST | [`57-forms-get-post`](./57-forms-get-post/) |
| 58 | Сессии, cookies, буферизация вывода и предупреждение о заголовках | [`58-sessions-cookies`](./58-sessions-cookies/) |
| 59 | Загрузка файлов | [`59-file-uploads`](./59-file-uploads/) |
| 60 | MVC и безопасная передача параметров в представления | [`60-mvc-pattern`](./60-mvc-pattern/) |
| 61 | Заголовки запросов и ответов HTTP | [`61-http-headers`](./61-http-headers/) |
| 62 | Введение в MySQL | [`62-intro-to-mysql`](./62-intro-to-mysql/) |
| 63 | PDO, подготовленные выражения и защита от SQL-инъекций | [`63-pdo-part1-prepared-statements`](./63-pdo-part1-prepared-statements/) |
| 64 | PDO, транзакции, переменные окружения и PHPDotEnv | [`64-pdo-part2-transactions-env`](./64-pdo-part2-transactions-env/) |
| 65 | Модели и рефакторинг кода с PDO | [`65-pdo-part3-models-refactoring`](./65-pdo-part3-models-refactoring/) |
| 66 | Обзор второго раздела и итоговое упражнение: импорт транзакций CSV | [`66-section2-review-project`](./66-section2-review-project/) |

Урок 34 запускается через Docker Compose по [инструкции урока](./34-docker-nginx-phpfpm/#запуск-и-проверка).
Для установки зависимостей урока 38 используй Composer по [инструкции урока](./38-autoloading-composer/#запуск-и-проверка).
Для запуска MySQL и SQL-примеров урока 62 используй [инструкцию урока](./62-intro-to-mysql/#2-запуск-mysql-и-подключение).
Для запуска PHP с PDO и базы урока 63 используй [инструкцию урока](./63-pdo-part1-prepared-statements/#9-практика).
Для установки PHPDotEnv и проверки транзакций урока 64 используй [инструкцию урока](./64-pdo-part2-transactions-env/#8-практика).
Для запуска MVC-приложения с моделями PDO используй [инструкцию урока 65](./65-pdo-part3-models-refactoring/#11-запуск-и-проверка).
Для запуска итогового проекта второго раздела используй [инструкцию урока 66](./66-section2-review-project/#9-запуск-проекта).

### Алгоритмические задачи

Коллекция задач для закрепления базовых конструкций PHP: условия, циклы, массивы, функции.

Полный список — в папке [`php-algorithms`](https://github.com/SystemDataBaseAdministrator002/php-algorithms) (отдельный репозиторий).

## Требования

- PHP 8.2+
- Apache (XAMPP) или встроенный сервер PHP для локального запуска
- Composer для уроков 38 и 64–66
- MySQL 8.0 или совместимая MariaDB и расширение `pdo_mysql` для уроков 62–66
- Docker Compose для контейнерных вариантов запуска уроков 34 и 62–66

## Запуск

1. Клонируй репозиторий в выбранный рабочий каталог. Для Apache из XAMPP можно использовать `htdocs`.

   ```powershell
   git clone https://github.com/SystemDataBaseAdministrator002/php-the-right-way.git
   cd php-the-right-way
   ```

2. Открой автономный урок через Apache, если репозиторий находится в `htdocs`.

    ```text
    http://localhost/php-the-right-way/02-basic-syntax/
    ```

   Для встроенного сервера PHP из корня репозитория запусти:

   ```powershell
   php -S 127.0.0.1:8000 -t ./02-basic-syntax
   ```

   Открой `http://127.0.0.1:8000/`. В многофайловых приложениях указывай каталог `public/` соответствующего урока как корень сервера. Для уроков с Docker, Composer или MySQL используй инструкции в их собственных `README.md`.

3. Структура базовых уроков 01–30:

    ```text
    php-the-right-way/
    ├── README.md
    ├── .gitignore
    ├── 01-php-setup/
    │   ├── README.md
    │   ├── index.php
    │   └── info.php
    ├── 02-basic-syntax/
    │   ├── README.md
    │   └── index.php
    ├── 03-constants-variables/
    │   ├── README.md
    │   └── index.php
    ├── 04-data-types-casting/
    │   ├── README.md
    │   └── index.php
    ├── 05-boolean/
    │   ├── README.md
    │   └── index.php
    ├── 06-integer/
    │   ├── README.md
    │   └── index.php
    ├── 07-float/
    │   ├── README.md
    │   └── index.php
    ├── 08-string-heredoc-nowdoc/
    │   ├── README.md
    │   └── index.php
    ├── 09-null/
    │   ├── README.md
    │   └── index.php
    ├── 10-array/
    │   ├── README.md
    │   └── index.php
    ├── 11-expressions/
    │   ├── README.md
    │   └── index.php
    ├── 12-operators-p1/
    │   ├── README.md
    │   └── index.php
    ├── 13-operators-p2/
    │   ├── README.md
    │   └── index.php
    ├── 14-operator-precedence/
    │   ├── README.md
    │   └── index.php
    ├── 15-control-structures-if-else/
    │   ├── README.md
    │   └── index.php
    ├── 16-loops-break-continue/
    │   ├── README.md
    │   └── index.php
    ├── 17-switch/
    │   ├── README.md
    │   └── index.php
    ├── 18-match/
    │   ├── README.md
    │   └── index.php
    ├── 19-return-declare-tickable/
    │   ├── README.md
    │   └── index.php
    ├── 20-include-require/
    │   ├── README.md
    │   └── index.php
    ├── 21-functions/
    │   ├── README.md
    │   └── index.php
    ├── 22-function-params-variadic/
    │   ├── README.md
    │   └── index.php
    ├── 23-variable-scope-static/
    │   ├── README.md
    │   └── index.php
    ├── 24-closures-arrow-functions/
    │   ├── README.md
    │   └── index.php
    ├── 25-dates-timezones/
    │   ├── README.md
    │   └── index.php
    ├── 26-arrays-functions/
    │   ├── README.md
    │   └── index.php
    ├── 27-php-ini/
    │   ├── README.md
    │   └── index.php
    ├── 28-error-handling/
    │   ├── README.md
    │   └── index.php
    ├── 29-apache-vhosts/
    │   ├── README.md
    │   └── notes.md
    └── 30-filesystem/
        ├── README.md
        └── index.php
    ``` 

4. Структура уроков 31–66 (мини-проект первого раздела и второй раздел).

   В дереве перечислены 263 файла, предназначенные для хранения в Git. Каталоги `vendor/`, локальные `.env`, временные файлы загрузки и сессий исключены правилами `.gitignore`.

    ```text
    php-the-right-way/
    ├── 31-mini-project-overview/
    │   ├── README.md
    │   ├── app/
    │   │   └── app.php
    │   ├── public/
    │   │   └── index.php
    │   ├── transaction_files/
    │   │   └── data.csv
    │   └── views/
    │       └── transactions.php
    ├── 32-building-procedural-app/
    │   ├── README.md
    │   ├── app/
    │   │   ├── app.php
    │   │   └── helpers.php
    │   ├── public/
    │   │   └── index.php
    │   ├── transaction_files/
    │   │   └── data.csv
    │   └── views/
    │       └── transactions.php
    ├── 33-oop-intro/
    │   ├── README.md
    │   └── index.php
    ├── 34-docker-nginx-phpfpm/
    │   ├── README.md
    │   ├── Dockerfile
    │   ├── compose.yaml
    │   ├── nginx/
    │   │   └── default.conf
    │   └── src/
    │       └── public/
    │           ├── index.php
    │           └── status.txt
    ├── 35-classes-objects-constructors/
    │   ├── README.md
    │   ├── Transaction.php
    │   └── index.php
    ├── 36-constructor-promotion-nullsafe/
    │   ├── README.md
    │   ├── Customer.php
    │   ├── PaymentProfile.php
    │   ├── Transaction.php
    │   └── index.php
    ├── 37-namespaces/
    │   ├── README.md
    │   ├── Notification/
    │   │   └── Email.php
    │   ├── PaymentGateway/
    │   │   ├── Paddle/
    │   │   │   ├── CustomerProfile.php
    │   │   │   ├── Transaction.php
    │   │   │   └── names.php
    │   │   └── Stripe/
    │   │       └── Transaction.php
    │   └── index.php
    ├── 38-autoloading-composer/
    │   ├── README.md
    │   ├── .gitignore
    │   ├── app/
    │   │   └── PaymentGateway/
    │   │       ├── Paddle/
    │   │       │   └── Transaction.php
    │   │       └── Stripe/
    │   │           └── Transaction.php
    │   ├── composer.json
    │   ├── composer.lock
    │   ├── manual-autoload.php
    │   └── public/
    │       └── index.php
    ├── 39-class-constants/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Enums/
    │   │   │   └── Status.php
    │   │   └── PaymentGateway/
    │   │       └── Paddle/
    │   │           └── Transaction.php
    │   └── index.php
    ├── 40-static-properties-methods/
    │   ├── README.md
    │   ├── app/
    │   │   ├── DB.php
    │   │   ├── Formatter.php
    │   │   ├── PaymentGateway/
    │   │   │   └── Paddle/
    │   │   │       └── Transaction.php
    │   │   └── TransactionFactory.php
    │   └── index.php
    ├── 41-encapsulation-abstraction/
    │   ├── README.md
    │   ├── app/
    │   │   └── PaymentGateway/
    │   │       └── Paddle/
    │   │           └── Transaction.php
    │   └── index.php
    ├── 42-inheritance/
    │   ├── README.md
    │   ├── app/
    │   │   ├── FancyOven.php
    │   │   ├── Toaster.php
    │   │   └── ToasterPro.php
    │   └── index.php
    ├── 43-abstract-classes/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Boolean.php
    │   │   ├── Checkbox.php
    │   │   ├── Field.php
    │   │   ├── Radio.php
    │   │   └── Text.php
    │   └── index.php
    ├── 44-interfaces-polymorphism/
    │   ├── README.md
    │   ├── app/
    │   │   ├── CollectionAgency.php
    │   │   ├── DebtCollectionService.php
    │   │   ├── DebtCollector.php
    │   │   └── Rocky.php
    │   └── index.php
    ├── 45-magic-methods/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Invoice.php
    │   │   └── ProcessInvoice.php
    │   └── index.php
    ├── 46-late-static-binding/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Report.php
    │   │   └── SalesReport.php
    │   └── index.php
    ├── 47-traits/
    │   ├── README.md
    │   ├── app/
    │   │   ├── AllInOneCoffeeMaker.php
    │   │   ├── CappuccinoMaker.php
    │   │   ├── CappuccinoTrait.php
    │   │   ├── CoffeeMaker.php
    │   │   ├── LatteMaker.php
    │   │   ├── LatteTrait.php
    │   │   └── MilkCoffeeTrait.php
    │   └── index.php
    ├── 48-anonymous-classes/
    │   ├── README.md
    │   └── index.php
    ├── 49-variable-storage-comparison/
    │   ├── README.md
    │   ├── app/
    │   │   ├── CustomInvoice.php
    │   │   ├── Customer.php
    │   │   └── Invoice.php
    │   └── index.php
    ├── 50-docblock/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Customer.php
    │   │   ├── CustomerList.php
    │   │   └── Transaction.php
    │   └── index.php
    ├── 51-object-cloning/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Customer.php
    │   │   ├── DraftInvoice.php
    │   │   └── Invoice.php
    │   └── index.php
    ├── 52-serialize-objects/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Invoice.php
    │   │   ├── LegacyInvoice.php
    │   │   └── PlainInvoice.php
    │   └── index.php
    ├── 53-oop-error-handling/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Customer.php
    │   │   ├── Exception/
    │   │   │   └── MissingBillingInfoException.php
    │   │   └── Invoice.php
    │   └── index.php
    ├── 54-datetime-object/
    │   ├── README.md
    │   └── index.php
    ├── 55-iterators-iterable/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Collection.php
    │   │   ├── Invoice.php
    │   │   ├── InvoiceCollection.php
    │   │   └── InvoiceIterator.php
    │   └── index.php
    ├── 56-superglobals-routing/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Exception/
    │   │   │   └── RouteNotFoundException.php
    │   │   ├── InvoiceController.php
    │   │   └── Router.php
    │   └── public/
    │       └── index.php
    ├── 57-forms-get-post/
    │   ├── README.md
    │   ├── app/
    │   │   ├── Exception/
    │   │   │   └── RouteNotFoundException.php
    │   │   ├── InvoiceController.php
    │   │   └── Router.php
    │   └── public/
    │       └── index.php
    ├── 58-sessions-cookies/
    │   ├── README.md
    │   ├── .gitignore
    │   ├── app/
    │   │   ├── Exception/
    │   │   │   └── RouteNotFoundException.php
    │   │   ├── Router.php
    │   │   └── StateController.php
    │   └── public/
    │       ├── headers.php
    │       └── index.php
    ├── 59-file-uploads/
    │   ├── README.md
    │   ├── .gitignore
    │   ├── app/
    │   │   ├── Exception/
    │   │   │   └── RouteNotFoundException.php
    │   │   ├── Router.php
    │   │   └── UploadController.php
    │   └── public/
    │       └── index.php
    ├── 60-mvc-pattern/
    │   ├── README.md
    │   ├── .gitignore
    │   ├── app/
    │   │   ├── Controllers/
    │   │   │   ├── HomeController.php
    │   │   │   └── InvoiceController.php
    │   │   ├── Exception/
    │   │   │   ├── RouteNotFoundException.php
    │   │   │   └── ViewNotFoundException.php
    │   │   ├── Models/
    │   │   │   └── Invoice.php
    │   │   ├── Router.php
    │   │   └── View.php
    │   ├── public/
    │   │   └── index.php
    │   └── views/
    │       ├── index.php
    │       ├── invoices/
    │       │   ├── create.php
    │       │   ├── index.php
    │       │   └── result.php
    │       └── upload-result.php
    ├── 61-http-headers/
    │   ├── README.md
    │   ├── .gitignore
    │   ├── app/
    │   │   ├── Controllers/
    │   │   │   ├── HomeController.php
    │   │   │   └── InvoiceController.php
    │   │   ├── Exception/
    │   │   │   ├── RouteNotFoundException.php
    │   │   │   └── ViewNotFoundException.php
    │   │   ├── Models/
    │   │   │   └── Invoice.php
    │   │   ├── Router.php
    │   │   └── View.php
    │   ├── public/
    │   │   └── index.php
    │   ├── resources/
    │   │   └── receipt.pdf
    │   └── views/
    │       ├── error/
    │       │   └── 404.php
    │       ├── headers.php
    │       ├── index.php
    │       ├── invoices/
    │       │   ├── create.php
    │       │   ├── index.php
    │       │   └── result.php
    │       └── upload-result.php
    ├── 62-intro-to-mysql/
    │   ├── README.md
    │   ├── compose.yaml
    │   ├── index.php
    │   ├── queries.sql
    │   └── schema.sql
    ├── 63-pdo-part1-prepared-statements/
    │   ├── README.md
    │   ├── Dockerfile
    │   ├── app/
    │   │   └── database.php
    │   ├── compose.yaml
    │   ├── index.php
    │   ├── public/
    │   │   └── index.php
    │   └── schema.sql
    ├── 64-pdo-part2-transactions-env/
    │   ├── README.md
    │   ├── .dockerignore
    │   ├── .env.example
    │   ├── .gitignore
    │   ├── Dockerfile
    │   ├── app/
    │   │   ├── bootstrap.php
    │   │   ├── database.php
    │   │   └── registration.php
    │   ├── compose.yaml
    │   ├── composer.json
    │   ├── composer.lock
    │   ├── index.php
    │   ├── public/
    │   │   └── index.php
    │   └── schema.sql
    ├── 65-pdo-part3-models-refactoring/
    │   ├── README.md
    │   ├── .dockerignore
    │   ├── .env.example
    │   ├── .gitignore
    │   ├── Dockerfile
    │   ├── app/
    │   │   ├── App.php
    │   │   ├── Config.php
    │   │   ├── Controllers/
    │   │   │   ├── HomeController.php
    │   │   │   └── InvoiceController.php
    │   │   ├── DB.php
    │   │   ├── Exception/
    │   │   │   ├── RouteNotFoundException.php
    │   │   │   └── ViewNotFoundException.php
    │   │   ├── Model.php
    │   │   ├── Models/
    │   │   │   ├── Invoice.php
    │   │   │   ├── SignUp.php
    │   │   │   └── User.php
    │   │   ├── Router.php
    │   │   ├── View.php
    │   │   └── bootstrap.php
    │   ├── compose.yaml
    │   ├── composer.json
    │   ├── composer.lock
    │   ├── index.php
    │   ├── public/
    │   │   └── index.php
    │   ├── schema.sql
    │   └── views/
    │       ├── error/
    │       │   ├── 400.php
    │       │   └── 404.php
    │       ├── index.php
    │       └── invoices/
    │           └── show.php
    └── 66-section2-review-project/
        ├── README.md
        ├── .dockerignore
        ├── .env.example
        ├── .gitignore
        ├── Dockerfile
        ├── app/
        │   ├── App.php
        │   ├── Config.php
        │   ├── Controllers/
        │   │   └── TransactionController.php
        │   ├── DB.php
        │   ├── Exception/
        │   │   ├── RouteNotFoundException.php
        │   │   └── ViewNotFoundException.php
        │   ├── Model.php
        │   ├── Models/
        │   │   └── Transaction.php
        │   ├── Router.php
        │   ├── TransactionFormatter.php
        │   ├── View.php
        │   └── bootstrap.php
        ├── compose.yaml
        ├── composer.json
        ├── composer.lock
        ├── index.php
        ├── public/
        │   ├── index.php
        │   └── styles.css
        ├── schema.sql
        ├── transaction_files/
        │   └── transactions_sample.csv
        └── views/
            ├── error/
            │   └── 404.php
            └── transactions.php
    ```

5. Прогресс:

- [x] Уроки 01–30 (базовый курс);
- [x] Уроки 31–66 (второй раздел, ООП, Docker, Composer, MySQL, PDO, MVC и итоговый проект);
- [ ] Уроки 67+ (углублённый PHP и третий раздел);
- [x] Composer, PSR-4, автозагрузка;
- [ ] Тестирование (PHPUnit);
- [ ] DI-контейнер;
- [ ] Doctrine ORM;
- [ ] Slim Framework.

## Лицензия

Код — свободный, можно использовать как хочешь. Конспекты — мои личные заметки, могут содержать ошибки.

## Ссылки

- [Курс на YouTube](https://www.youtube.com/playlist?list=PLr3d3QYzkw2xabQRUpcZ_IBk9W50M9pe-)
- [Канал Program With Gio](https://www.youtube.com/@ProgramWithGio)
- [Официальная документация PHP](https://www.php.net/manual/ru/)
