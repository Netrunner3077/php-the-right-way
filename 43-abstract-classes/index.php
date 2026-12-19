<?php

declare(strict_types=1);

use App\Checkbox;
use App\Field;
use App\Radio;
use App\Text;

/**
 * Урок 43. Разные поля формы с общим методом render().
 */

// Подключаем базовый класс раньше его наследников. __DIR__ задаёт путь от папки урока.
require_once __DIR__ . '/app/Field.php';
require_once __DIR__ . '/app/Boolean.php';
require_once __DIR__ . '/app/Text.php';
require_once __DIR__ . '/app/Checkbox.php';
require_once __DIR__ . '/app/Radio.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/html; charset=UTF-8');
}

// 1. Создаём конкретные поля. Подписи заданы в коде и используются только для вывода.
$fields = [
    'Текстовое поле' => new Text('textField'),
    'Флажок' => new Checkbox('checkboxField'),
    'Радиокнопка' => new Radio('radioField'),
];

function renderField(Field $field): string
{
    // В типе параметра указываем общий класс. PHP вызывает метод конкретного объекта.
    return $field->render();
}

// 2. Один цикл работает с любым конкретным Field. label связывает подпись с элементом.
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Абстрактные классы и методы</title>
</head>
<body>
    <h1>Поля формы</h1>
    <?php foreach ($fields as $label => $field): ?>
        <p><label><?= $label ?> <?= renderField($field) ?></label></p>
    <?php endforeach; ?>
</body>
</html>
