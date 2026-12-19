<h1>Регистрация пользователя и создание счёта</h1>

<?php if (isset($params['message'])): ?>
    <p><?= htmlspecialchars($params['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<?php endif; ?>

<form action="/register" method="post">
    <p>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="255"
               value="<?= htmlspecialchars($params['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    </p>
    <p>
        <label for="name">Полное имя</label>
        <input id="name" name="name" type="text" required maxlength="150"
               value="<?= htmlspecialchars($params['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    </p>
    <p>
        <label for="amount">Сумма счёта</label>
        <input id="amount" name="amount" type="text" inputmode="decimal" required maxlength="11"
               value="<?= htmlspecialchars($params['amount'] ?? '49.9500', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    </p>
    <button type="submit">Зарегистрировать</button>
</form>
