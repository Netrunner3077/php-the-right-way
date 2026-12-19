<h1>404 — страница не найдена</h1>
<p><?= htmlspecialchars($params['message'] ?? 'Запрошенный маршрут отсутствует.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<a href="/">Главная страница</a>
