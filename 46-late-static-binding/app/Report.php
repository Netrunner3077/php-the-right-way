<?php

declare(strict_types=1);

namespace App;

/**
 * Базовый отчёт для сравнения привязки к классу и к объекту.
 */
class Report
{
    protected const KIND = 'отчёт';

    // У каждого объекта есть своё нестатическое свойство.
    protected string $name = 'Общий';

    // Это свойство принадлежит классу. Наследник в примере объявляет своё одноимённое свойство.
    protected static string $defaultName = 'Общий';

    public function nameFromInstance(): string
    {
        // $this — объект, на котором вызвали метод. У наследника здесь будет его собственное имя.
        return $this->name;
    }

    public static function nameWithSelf(): string
    {
        // self означает Report, поскольку метод объявлен в этом классе.
        return self::$defaultName;
    }

    public static function nameWithStatic(): string
    {
        // static учитывает, вызвали метод через Report или через класс-наследник.
        return static::$defaultName;
    }

    public function staticNameFromInstance(): string
    {
        // В нестатическом методе класс для static определяется по объекту.
        // Оператор :: обращается к статическому свойству класса этого объекта.
        return static::$defaultName;
    }

    public static function classNames(): array
    {
        // ::class и get_called_class() здесь дают полные имена с пространством имён.
        return [self::class, static::class, get_called_class()];
    }

    public static function label(): string
    {
        // Из вызванного класса берём и реализацию метода, и значение константы.
        return static::prefix() . static::KIND;
    }

    protected static function prefix(): string
    {
        // protected позволяет наследнику переопределить метод и сохраняет его внутри иерархии.
        return 'Основной ';
    }

    public static function makeWithSelf(): self
    {
        // new self всегда создаёт Report. Тип self допускает любой объект, который является Report.
        return new self();
    }

    public static function make(): static
    {
        // new static создаёт экземпляр вызванного класса. Тип static проверяет результат при возврате.
        return new static();
    }
}
