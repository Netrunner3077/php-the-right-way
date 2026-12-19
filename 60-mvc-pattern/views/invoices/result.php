<h1>Результат обработки счёта</h1>
<?php if (isset($params['invoice'])): ?>
    <p>Получена сумма: <?= $params['invoice']->amountInCents ?> центов.</p>
<?php else: ?>
    <p><?= htmlspecialchars($params['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<?php endif; ?>
<a href="/invoices/create">Назад</a>
