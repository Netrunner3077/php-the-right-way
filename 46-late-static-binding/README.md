# Позднее статическое связывание в PHP

> Учебное пособие по PHP 8 · [Видеоурок](https://www.youtube.com/watch?v=4W5t8g3Rp_0)

Унаследованный метод может обратиться к статическому свойству родителя или к одноимённому свойству наследника. Выбор зависит от того, написано внутри метода `self::$property` или `static::$property`. В этом уроке проверим оба варианта, а затем применим то же правило к константам, методам и созданию объектов. [Статические свойства и методы](../40-static-properties-methods/) · [Наследование](../42-inheritance/)

## Класс объявления и класс вызова

В первом примере класс `ClassA` задаёт свойство `$name` со значением `A` и метод `getName()`, который возвращает `$this->name`. Наследник `ClassB` задаёт для свойства значение `B` и наследует метод. Вызов на первом объекте даёт `A`, на втором `B`. Тело метода в обоих случаях находится в `ClassA`, а `$this` в каждом случае указывает на объект, получивший вызов. Это можно увидеть, если вывести `get_class($this)` внутри метода. [Демонстрация с 0:42](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=42s)

Затем автор делает свойство и метод статическими. В статическом методе нет `$this`, поэтому он обращается к свойству через `self::$name`. Теперь оба вызова дают `A`. Ссылка `self` привязана к классу, где написан метод. Автор показывает, что повторное объявление метода в `ClassB` с тем же телом восстановило бы результат `A`, `B`. В таком варианте пришлось бы повторять реализацию в каждом наследнике. [Демонстрация с 2:37](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=157s)

| Выражение в методе | Что выбирает PHP |
| --- | --- |
| `$this->name` | Свойство объекта, на котором вызван нестатический метод |
| `self::$name` | Статическое свойство через класс, в котором объявлен метод |
| `static::$name` | Статическое свойство через класс, определённый при вызове |
| `parent::method()` | Реализацию метода через родителя класса объявления с сохранением класса вызова для последующих обращений через `static::` |

Такое различие называют ранним и поздним связыванием. С `self` класс известен по месту объявления. С `static` PHP выбирает класс во время выполнения, учитывая, через какой класс или объект вызвали метод. Название «статическое» связано с тем, что механизм применяется в том числе к статическим вызовам. В объявлении `public static function` слово `static` означает, что метод можно вызвать на классе без создания экземпляра. [Позднее статическое связывание в документации PHP](https://www.php.net/manual/ru/language.oop5.late-static-bindings.php)

## Что меняется при переходе на static

Автор выводит `get_called_class()` внутри унаследованного метода и видит сначала `ClassA`, затем `ClassB`. Затем он меняет `self::$name` на `static::$name`. При тех же вызовах вывод снова становится `A`, `B`. [Проверка класса вызова с 4:48](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=288s) · [Переход на `static` с 5:41](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=341s)

В упражнении роль этих классов играют `Report` и `SalesReport`. Следующие имена выводит метод `SalesReport::classNames()`.

| Выражение внутри `Report::classNames()` | Результат |
| --- | --- |
| `self::class` | `App\Report` |
| `static::class` | `App\SalesReport` |
| `get_called_class()` | `App\SalesReport` |

`static::` работает и внутри нестатического метода. При вызове `$salesReport->staticNameFromInstance()` класс берётся у объекта `$salesReport`, а `static::$defaultName` читает статическое свойство этого класса. Оператор `->` используется для свойства объекта, например `$this->name`. Вызов метода через `static::` также учитывает правила видимости. Если наследник объявляет одноимённый закрытый метод, выбор может отличаться от вызова через `$this->` из области родителя. [Демонстрация с 6:31](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=391s) · [Примеры видимости в документации PHP](https://www.php.net/manual/ru/language.oop5.late-static-bindings.php)

Правило распространяется на `static::KIND` и `static::prefix()`. В примере метод `label()` написан один раз в `Report`. Когда его вызывают через `SalesReport`, он берёт и значение константы, и реализацию `prefix()` из `SalesReport`. Отдельное статическое значение `$defaultName` доступно наследнику благодаря повторному объявлению свойства. Если наследник просто наследует статическое свойство, оба класса обращаются к одному значению. [Статические свойства](https://www.php.net/manual/ru/language.oop5.static.php)

## Как класс вызова сохраняется при передаче управления

Явный вызов `SalesContext::method()` устанавливает класс вызова. Внутренние вызовы через `self::`, `parent::` и `static::` передают дальше уже установленный класс. При этом `self::` и `parent::` по-прежнему управляют тем, где PHP ищет сам вызываемый метод. Следующий самостоятельный пример дополняет объяснение автора. [Объяснение с 5:58](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=358s)

```php
<?php

declare(strict_types=1);

class ReportContext
{
    protected static function calledClass(): string
    {
        return static::class;
    }

    public static function viaSelf(): string
    {
        return self::calledClass();
    }
}

class SalesContext extends ReportContext
{
    public static function viaParent(): string
    {
        return parent::calledClass();
    }

    public static function viaStatic(): string
    {
        return static::calledClass();
    }

    public static function viaExplicitClass(): string
    {
        return ReportContext::calledClass();
    }
}

echo SalesContext::viaSelf(), PHP_EOL;          // SalesContext
echo SalesContext::viaParent(), PHP_EOL;        // SalesContext
echo SalesContext::viaStatic(), PHP_EOL;        // SalesContext
echo SalesContext::viaExplicitClass(), PHP_EOL; // ReportContext
```

В первых трёх вызовах PHP доходит до одного тела `ReportContext::calledClass()` и внутри него видит исходный класс вызова `SalesContext`. В последней строке явное обращение к `ReportContext::calledClass()` задаёт новый класс вызова. [Перенаправляющие вызовы в документации PHP](https://www.php.net/manual/ru/language.oop5.late-static-bindings.php)

## Создание объекта через new static

В последней демонстрации автор добавляет фабричный метод `make()`, то есть метод, который создаёт объект и возвращает его. Выражения `new ClassA()` и `new self()` внутри `ClassA` создают объект `ClassA` при вызове через любой из двух классов. С `new static()` вызов через `ClassB` создаёт объект `ClassB`. В практике это видно по результатам `SalesReport::makeWithSelf()` и `SalesReport::make()`. [Демонстрация с 8:22](https://www.youtube.com/watch?v=4W5t8g3Rp_0&t=502s)

Начиная с PHP 8.0, `static` можно указать как тип возвращаемого значения. При вызове `SalesReport::make()` PHP требует, чтобы результат был экземпляром `SalesReport` или его наследника. Если заменить выражение в теле `make(): static` на `return new self();`, вызов через `SalesReport` завершится с `TypeError`. Тип `self` внутри `Report` допускает любой результат, который является экземпляром `Report`, в том числе `SalesReport`. Конструктор класса, который выбирает `new static()`, должен принимать аргументы, переданные фабрикой. [Относительные типы классов](https://www.php.net/manual/ru/language.types.relative-class-types.php)

## Запуск примера

Из корня репозитория запусти скрипт на PHP 8.2 или новее. Для запуска через встроенный сервер открой `http://127.0.0.1:8000/`.

```powershell
php -l ./46-late-static-binding/app/Report.php
php -l ./46-late-static-binding/app/SalesReport.php
php -l ./46-late-static-binding/index.php
php -d error_reporting=E_ALL ./46-late-static-binding/index.php
php -S 127.0.0.1:8000 -t ./46-late-static-binding
```

```text
$this->name: Общий / Продажи
self::$defaultName: Общий / Общий
static::$defaultName: Общий / Продажи
static::$defaultName из объекта: Продажи
Классы внутри SalesReport::classNames(): App\Report / App\SalesReport / App\SalesReport
Метка Report: Основной отчёт
Метка SalesReport: Месячный отчёт о продажах
SalesReport::makeWithSelf(): App\Report
Report::make(): App\Report
SalesReport::make(): App\SalesReport
```

## Практика

1. В отдельной копии удали объявление `$defaultName` из `SalesReport`. Проверь, что изменилось в выводе `static::$defaultName` и сохранилось ли имя, получаемое через `$this->name`.
2. В `label()` поочерёдно замени `static::KIND` и `static::prefix()` на обращения через `self::`. Предскажи, какая часть метки `SalesReport` изменится в каждом случае.
3. В отдельной копии фабрики замени `new static()` на `new self()` и сравни вызовы `Report::make()` и `SalesReport::make()`. Затем верни `new static()`.

