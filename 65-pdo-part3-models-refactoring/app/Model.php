<?php

declare(strict_types=1);

namespace App;

/** Общий базовый класс моделей, работающих с одним подключением. */
abstract class Model
{
    // protected позволяет дочерним моделям использовать DB в своих методах.
    protected DB $db;

    public function __construct()
    {
        // Объект не создаёт второе соединение, а получает существующее из App.
        $this->db = App::db();
    }
}
