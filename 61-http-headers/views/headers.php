<h1>HTTP-заголовки</h1>
<h2>Выбранные заголовки запроса</h2>
<ul>
    <?php foreach ($params['incoming'] as $name => $value): ?>
        <li><?= htmlspecialchars($name . ': ' . $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ul>
<h2>Заголовки ответа, подготовленные PHP в контроллере</h2>
<ul>
    <?php foreach ($params['outgoing'] as $header): ?>
        <li><?= htmlspecialchars($header, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ul>
<a href="/">Главная страница</a>
