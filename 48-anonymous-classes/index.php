<?php

declare(strict_types=1);

/**
 * Урок 48. Создание анонимных объектов, типизация по интерфейсу и передача данных.
 */

interface NoticeFormatter
{
    // Любая реализация принимает текст и возвращает строку для вывода.
    public function format(string $message): string;
}

trait AddsNoticePrefix
{
    private function addPrefix(string $prefix, string $message): string
    {
        return $prefix . ' ' . $message;
    }
}

function formatNotice(NoticeFormatter $formatter, string $message): string
{
    // Функции достаточно интерфейса. Конкретный класс форматтера ей знать не нужно.
    return $formatter->format($message);
}

class Coordinates
{
    public function __construct(
        private int $x,
        protected int $y,
    ) {
        // PHP создаёт свойства $x и $y и заполняет их аргументами конструктора.
    }

    protected function sum(): int
    {
        // Метод родителя видит оба свойства, включая его собственное private-свойство $x.
        return $this->x + $this->y;
    }

    public function describe(): string
    {
        return "Точка ($this->x, $this->y)";
    }

    public function snapshot(): object
    {
        // Здесь $this — внешний объект Coordinates. Передаём значения его полей явно.
        return new class($this->x, $this->y) {
            public function __construct(
                private int $x,
                private int $y,
            ) {
            }

            public function describe(): string
            {
                // Здесь $this — объект анонимного класса со своими свойствами.
                return "Снимок ($this->x, $this->y)";
            }
        };
    }

    public function asSumView(): Coordinates
    {
        // Анонимный объект наследует Coordinates и подходит под возвращаемый тип.
        return new class($this->x, $this->y) extends Coordinates {
            public function __construct(int $x, int $y)
            {
                // Собственный конструктор наследника явно инициализирует свойства родителя.
                parent::__construct($x, $y);
            }

            public function describe(): string
            {
                // Наследник видит protected-свойство $y и protected-метод sum().
                return 'Подкласс — y=' . $this->y . ', сумма=' . $this->sum();
            }
        };
    }
}

if (PHP_SAPI !== 'cli') {
    // Браузер покажет тот же UTF-8-текст с переносами строк, что и командная строка.
    header('Content-Type: text/plain; charset=UTF-8');
}

// 1. new class объявляет класс и сразу создаёт объект. Числа передаются конструктору.
$point = new class(1, 2, 3) {
    public function __construct(
        public int $x,
        public int $y,
        public int $z,
    ) {
        // Продвижение свойств создаёт три публичных поля с переданными значениями.
    }
};
echo 'Публичные свойства: ', $point->x, ', ', $point->y, ', ', $point->z, PHP_EOL;

// 2. Создаём реализацию интерфейса прямо в аргументе функции и подключаем в неё трейт.
echo formatNotice(
    new class('[проверка]') implements NoticeFormatter {
        use AddsNoticePrefix;

        public function __construct(private string $prefix)
        {
        }

        public function format(string $message): string
        {
            // Метод трейта становится частью класса и доступен внутри него.
            return $this->addPrefix($this->prefix, $message);
        }
    },
    'Интерфейс работает',
), PHP_EOL;

// 3. Вложенное объявление создаёт новый объект. Данные попадают в него через конструктор.
$coordinates = new Coordinates(4, 7);
$snapshot = $coordinates->snapshot();
$sumView = $coordinates->asSumView();
echo 'Исходный объект: ', $coordinates->describe(), PHP_EOL;
echo 'Передача значений: ', $snapshot->describe(), PHP_EOL;
echo 'Через наследование: ', $sumView->describe(), PHP_EOL;

// 4. Повторный вызов той же фабрики создаёт новый объект уже объявленного анонимного класса.
$anotherSnapshot = $coordinates->snapshot();
echo 'Класс снимков совпадает: ', (get_class($snapshot) === get_class($anotherSnapshot) ? 'да' : 'нет'), PHP_EOL;
echo 'Это один объект: ', ($snapshot === $anotherSnapshot ? 'да' : 'нет'), PHP_EOL;
