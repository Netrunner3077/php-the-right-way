# PHP Algorithms

Учебный проект на PHP 8.2+ для закрепления базовых конструкций языка, алгоритмов, объектно-ориентированного программирования и обработки HTTP-запросов.

В репозитории 19 самостоятельных задач. В каждом каталоге есть README с условием, разбором синтаксиса PHP, объяснением каждого подхода, полным кодом и примерами проверки. Основное решение обычно находится в `index.php`, альтернативные реализации вынесены в отдельные PHP-файлы. Задачи 16–18 используют несколько подключаемых файлов.

## Список задач

| № | Задача и разбор | Основной скрипт | Дополнительные варианты и модули |
|---|---|---|---|
| 01 | [Проверка на чётность](01-even-check/README.md) | [index.php](01-even-check/index.php) | [Функция](01-even-check/function-version.php) |
| 02 | [Проверка возраста](02-age-check/README.md) | [index.php](02-age-check/index.php) | — |
| 03 | [Наибольшее число](03-max-of-three/README.md) | [index.php](03-max-of-three/index.php) | [Вариативная функция](03-max-of-three/variadic-version.php) |
| 04 | [Определение сезона по месяцу](04-season-by-month/README.md) | [index.php](04-season-by-month/index.php) | [Ранний выход](04-season-by-month/early-return-version.php), [match](04-season-by-month/match-version.php) |
| 05 | [Калькулятор](05-calculator/README.md) | [index.php](05-calculator/index.php) | — |
| 06 | [Вывод чисел от 1 до 10](06-numbers-1-to-10/README.md) | [index.php](06-numbers-1-to-10/index.php) | — |
| 07 | [Чётные числа от 1 до 20](07-even-1-to-20/README.md) | [index.php](07-even-1-to-20/index.php) | [Шаг цикла 2](07-even-1-to-20/step-version.php) |
| 08 | [Факториал числа](08-factorial/README.md) | [index.php](08-factorial/index.php) | [Рекурсия](08-factorial/recursive-version.php) |
| 09 | [Таблица умножения](09-multiplication-table/README.md) | [index.php](09-multiplication-table/index.php) | [Матрица](09-multiplication-table/matrix-version.php) |
| 10 | [Последовательность чисел Фибоначчи](10-fibonacci/README.md) | [index.php](10-fibonacci/index.php) | [Итеративный вариант](10-fibonacci/iterative-version.php) |
| 11 | [Массив чисел от 1 до 5](11-array-1-to-5/README.md) | [index.php](11-array-1-to-5/index.php) | — |
| 12 | [Сумма элементов массива](12-array-sum/README.md) | [index.php](12-array-sum/index.php) | [array_reduce](12-array-sum/reduce-version.php) |
| 13 | [Максимальный элемент массива](13-array-max/README.md) | [index.php](13-array-max/index.php) | [array_walk](13-array-max/walk-version.php) |
| 14 | [Переворот массива](14-array-reverse/README.md) | [index.php](14-array-reverse/index.php) | [Обратный обход](14-array-reverse/reverse-iteration-version.php) |
| 15 | [Проверка делимости на 3 и на 5](15-divisible-by-3-and-5/README.md) | [index.php](15-divisible-by-3-and-5/index.php) | [Логические операторы](15-divisible-by-3-and-5/logical-operators-version.php) |
| 16 | [Светофор](16-traffic-light/README.md) | [index.php](16-traffic-light/index.php) | [if](16-traffic-light/if-version.php), [switch](16-traffic-light/switch-version.php), [match](16-traffic-light/match-version.php) |
| 17 | [Магазин животных](17-pet-shop/README.md) | [index.php](17-pet-shop/index.php) | Классы и интерфейс |
| 18 | [Банковский счёт](18-bank-account/README.md) | [index.php](18-bank-account/index.php) | Класс BankAccount |
| 19 | [Форма регистрации](19-registration-form/README.md) | [index.php](19-registration-form/index.php) | Форма и серверная валидация |

## Требования

- PHP 8.2 или новее.
- Терминал для CLI-запуска.
- Для просмотра HTML и работы с формой регистрации — встроенный сервер PHP или Apache (например, XAMPP).

Внешние библиотеки, Composer и база данных для выполнения учебных примеров не требуются.

## Запуск из терминала

Клонируйте ветку и перейдите в каталог проекта:

~~~powershell
git clone --branch php-algorithms --single-branch https://github.com/Netrunner3077/php-the-right-way.git php-algorithms
cd php-algorithms
php -v
~~~

Запустите нужный скрипт из корня проекта:

~~~powershell
php 01-even-check/index.php
php 08-factorial/recursive-version.php
php 09-multiplication-table/matrix-version.php
~~~

Матрица умножения выводится в CLI с табуляциями. В некоторых демонстрациях текст включает HTML-теги, которые предназначены для отображения в браузере.

## Запуск в браузере

В корне проекта выполните:

~~~powershell
php -S 127.0.0.1:8000
~~~

Откройте нужную задачу:

- [Проверка чётности](http://127.0.0.1:8000/01-even-check/).
- [Магазин животных](http://127.0.0.1:8000/17-pet-shop/).
- [Банковский счёт](http://127.0.0.1:8000/18-bank-account/).
- [Форма регистрации](http://127.0.0.1:8000/19-registration-form/).

Для альтернативного решения укажите полное имя скрипта в URL, например [рекурсивный факториал](http://127.0.0.1:8000/08-factorial/recursive-version.php).

Если используется XAMPP, разместите проект в `C:\xampp\htdocs\php-algorithms`, запустите Apache и откройте `http://localhost/php-algorithms/01-even-check/`. При другом имени каталога измените соответствующую часть URL.

## Проверка синтаксиса

В PowerShell из корня репозитория:

~~~powershell
foreach ($file in (git ls-files -- '*.php')) {
    php -l $file
    if ($LASTEXITCODE -ne 0) { throw "Ошибка синтаксиса: $file" }
}
~~~

## Связанные ветки

- [main](https://github.com/Netrunner3077/php-the-right-way/tree/main) — конспекты и практические примеры учебного курса PHP.
- [php-algorithms](https://github.com/Netrunner3077/php-the-right-way/tree/php-algorithms) — коллекция алгоритмических задач, примеров ООП и обработки HTTP-запросов.

Справочные материалы по языку: [официальная документация PHP](https://www.php.net/manual/ru/).
