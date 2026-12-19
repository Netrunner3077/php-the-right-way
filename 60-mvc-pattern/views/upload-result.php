<h1>Результат загрузки</h1>
<ul>
    <?php foreach ($params['results'] as $result): ?>
        <li><?= htmlspecialchars($result, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ul>
<a href="/">Назад</a>
