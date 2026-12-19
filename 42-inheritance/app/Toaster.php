<?php

declare(strict_types=1);

namespace App;

/**
 * Базовый тостер с двумя местами для ломтиков.
 */
class Toaster
{
    // protected даёт доступ самому классу и его наследникам.
    /** @var list<string> */
    protected array $slices;
    protected int $size;

    public function __construct()
    {
        // У каждого объекта свой массив и свой предел вместимости.
        // До выполнения конструктора у этих типизированных свойств ещё нет значений.
        $this->slices = [];
        $this->size = 2;
    }

    public function addSlice(string $slice): void
    {
        // $this — тот объект, у которого вызван метод. У ToasterPro предел будет равен 4.
        if (count($this->slices) < $this->size) {
            $this->slices[] = $slice;
        }
    }

    public function toast(): void
    {
        // Ключи списка начинаются с нуля, а номера для вывода начинаются с единицы.
        foreach ($this->slices as $index => $slice) {
            echo $index + 1, '. Обычный режим: ', $slice, PHP_EOL;
        }
    }
}
