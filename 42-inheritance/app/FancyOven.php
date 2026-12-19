<?php

declare(strict_types=1);

namespace App;

/**
 * Духовка делегирует функцию поджаривания переданному тостеру.
 */
class FancyOven
{
    public function __construct(private ToasterPro $toaster)
    {
        // Продвижение свойств сохраняет готовый объект ToasterPro в поле $toaster.
    }

    public function toast(): void
    {
        // Передаём операцию компоненту, у которого уже есть общий режим тостера.
        $this->toaster->toast();
    }

    public function toastBagel(): void
    {
        // Компонент ToasterPro также предоставляет режим бейгла.
        $this->toaster->toastBagel();
    }
}
