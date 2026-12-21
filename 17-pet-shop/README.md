# 17. Магазин животных: классы, наследование, интерфейсы

Требуется описать домашних животных через систему классов. Каждое животное имеет имя и возраст, умеет издавать свой звук и может обладать дополнительным уникальным поведением.

## Файловая структура

| Файл | Назначение |
|---|---|
| `animal.php` | Базовый класс Animal |
| `soundable.php` | Интерфейс Soundable |
| `dog.php` | Класс Dog |
| `cat.php` | Класс Cat |
| `parrot.php` | Класс Parrot |
| `index.php` | Создание объектов и вызов методов |

Каждый класс-наследник подключает `animal.php` и `soundable.php` через `require_once __DIR__ . '/имя.php';`. Магическая константа `__DIR__` указывает каталог текущего файла, поэтому подключение работает независимо от каталога, из которого запущен скрипт. `require_once` выполняет включение каждого файла только один раз.

## Интерфейс Soundable

Интерфейс объявляется через `interface` и задаёт обязательную сигнатуру метода `public function makeSound(): string;`. Тела метода здесь нет. Класс, реализующий интерфейс через `implements Soundable`, должен предоставить совместимую реализацию.

## Базовый класс Animal

Класс объявляется ключевым словом `class`. Свойства `protected string $name;` и `protected int $age;` типизированы. Модификатор `protected` разрешает доступ из самого класса и его наследников. Конструктор `__construct(string $name, int $age)` вызывается при создании объекта, сохраняет принятые значения через `$this->name = $name;` и `$this->age = $age;`.

`$this` относится к текущему объекту. Оператор `->` даёт доступ к его свойствам и методам. Метод `public function getInfo(): string` формирует строку с именем и возрастом. В двойных кавычках конструкции `{$this->name}` и `{$this->age}` интерполируют значения свойств.

## Классы-наследники и полиморфизм

`class Dog extends Animal implements Soundable` одновременно наследует общие свойства и методы Animal и реализует интерфейс Soundable. Аналогично устроены Cat и Parrot. Собственных конструкторов у них нет, поэтому применяется унаследованный конструктор Animal.

| Класс | makeSound() | Дополнительный метод |
|---|---|---|
| Dog | Гав | guardHouse() |
| Cat | Мяу | catchMouse() |
| Parrot | Привет! | repeatPhrase(string $phrase) |

Полиморфизм позволяет обработать разные объекты в одном цикле, вызывая одинаковые по имени методы. Каждый вызов `makeSound()` возвращает звук своего класса. При этом `getInfo()` выполняет унаследованную реализацию.

## Демонстрация (index.php)

`new Dog('Бобик', 3)` создаёт объект и передаёт аргументы конструктору. Аналогично создаются кот Мурзик и попугай Кеша. Массив `[$dog, $cat, $parrot]` содержит три объекта. Через `foreach` выводятся общие сведения и звуки, затем уникальные методы вызываются у конкретных объектов.

~~~text
Имя: Бобик, Возраст: 3
Гав
Имя: Мурзик, Возраст: 2
Мяу
Имя: Кеша, Возраст: 1
Привет!

Собака охраняет дом
Кот ловит мышь
Доброе утро!
~~~

`repeatPhrase()` принимает строку и возвращает её без изменения. Попробуйте заменить фразу или создать второй объект класса Dog с другими именем и возрастом. У каждого объекта собственные значения свойств. В этом учебном примере отдельная предметная проверка возраста животного не предусмотрена.

## Общие конструкции

`<?php` открывает PHP-код. `declare(strict_types=1);` включает строгую проверку скалярных типов при вызове функций из этого файла и ограничивает неявные преобразования. В чистом PHP-файле закрывающий тег обычно опускается, чтобы случайные символы после него не попадали в вывод.

В демонстрациях `echo` отправляет данные в вывод. `PHP_VERSION` содержит версию интерпретатора. Теги `<br>` и `<hr>` отображаются в браузере как перевод строки и горизонтальная линия. В CLI HTML-разметка обычно видна как текст.

## Запуск

Выполните из корня репозитория:

~~~powershell
php 17-pet-shop/index.php
~~~

Для просмотра в браузере запустите встроенный сервер PHP из корня проекта:

~~~powershell
php -S 127.0.0.1:8000
~~~

Откройте [основной вариант](http://127.0.0.1:8000/17-pet-shop/).

Остановите сервер сочетанием Ctrl+C.

## Полный код

Ниже приведено содержимое файлов задачи.

### index.php

~~~php
<?php

declare(strict_types=1);

require_once __DIR__ . '/dog.php';
require_once __DIR__ . '/cat.php';
require_once __DIR__ . '/parrot.php';

$dog = new Dog('Бобик', 3);
$cat = new Cat('Мурзик', 2);
$parrot = new Parrot('Кеша', 1);

foreach ([$dog, $cat, $parrot] as $animal) {
    echo $animal->getInfo(), '<br>';
    echo $animal->makeSound(), '<br>';
}

echo '<hr>';

echo $dog->guardHouse(), '<br>';
echo $cat->catchMouse(), '<br>';
echo $parrot->repeatPhrase('Доброе утро!');

echo '<hr>';
echo 'Версия PHP: ' . PHP_VERSION;
~~~

### soundable.php

~~~php
<?php

declare(strict_types=1);

interface Soundable
{
    public function makeSound(): string;
}
~~~

### animal.php

~~~php
<?php

declare(strict_types=1);

class Animal
{
    protected string $name;
    protected int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function getInfo(): string
    {
        return "Имя: {$this->name}, Возраст: {$this->age}";
    }
}
~~~

### dog.php

~~~php
<?php

declare(strict_types=1);

require_once __DIR__ . '/animal.php';
require_once __DIR__ . '/soundable.php';

class Dog extends Animal implements Soundable
{
    public function makeSound(): string
    {
        return 'Гав';
    }

    public function guardHouse(): string
    {
        return 'Собака охраняет дом';
    }
}
~~~

### cat.php

~~~php
<?php

declare(strict_types=1);

require_once __DIR__ . '/animal.php';
require_once __DIR__ . '/soundable.php';

class Cat extends Animal implements Soundable
{
    public function makeSound(): string
    {
        return 'Мяу';
    }

    public function catchMouse(): string
    {
        return 'Кот ловит мышь';
    }
}
~~~

### parrot.php

~~~php
<?php

declare(strict_types=1);

require_once __DIR__ . '/animal.php';
require_once __DIR__ . '/soundable.php';

class Parrot extends Animal implements Soundable
{
    public function makeSound(): string
    {
        return 'Привет!';
    }

    public function repeatPhrase(string $phrase): string
    {
        return $phrase;
    }
}
~~~

[К оглавлению проекта](../README.md)
