<?php

declare(strict_types=1);

namespace App;

/**
 * Тостер на четыре ломтика с дополнительным режимом для бейглов.
 */
class ToasterPro extends Toaster
{
    public function __construct()
    {
        // PHP вызывает этот конструктор. Инициализацию свойств базового класса
        // запускаем явно, а затем меняем вместимость у того же экземпляра.
        parent::__construct();
        $this->size = 4;
    }

    public function toastBagel(): void
    {
        // Наследуемый список protected доступен внутри ToasterPro.
        // Методы addSlice() и toast() уже определены в Toaster.
        foreach ($this->slices as $index => $slice) {
            echo $index + 1, '. Режим бейгла: ', $slice, PHP_EOL;
        }
    }
}
