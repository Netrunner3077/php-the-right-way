<?php
// Шаблон получает данные модели только через $params.
$invoice = $params['invoice'];
?>
<h1>Счёт успешно найден</h1>

<dl>
    <dt>ID счёта</dt>
    <dd><?= htmlspecialchars((string) $invoice['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
    <dt>Сумма</dt>
    <dd><?= htmlspecialchars($invoice['amount'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
    <dt>Пользователь</dt>
    <dd><?= htmlspecialchars($invoice['full_name'] ?? 'нет пользователя', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
</dl>

<a href="/">Главная страница</a>
