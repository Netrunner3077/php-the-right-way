<h1>Главная страница</h1>
<p>Параметр foo: <?= htmlspecialchars($params['foo'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<p><a href="/invoices">Список счетов</a></p>
<p><a href="/headers">HTTP-заголовки</a> | <a href="/redirect">Перенаправление</a> |
    <a href="/download">Скачать учебный PDF</a></p>

<h2>Один чек</h2>
<form action="/upload" method="post" enctype="multipart/form-data">
    <input type="file" name="receipt" accept=".png,.jpg,.jpeg,.pdf" required>
    <button>Загрузить</button>
</form>

<h2>Два отдельных поля</h2>
<form action="/upload" method="post" enctype="multipart/form-data">
    <label>Чек <input type="file" name="receipt" required></label>
    <label>Изображение <input type="file" name="myImage" required></label>
    <button>Загрузить</button>
</form>

<h2>Массив чеков</h2>
<form action="/upload" method="post" enctype="multipart/form-data">
    <input type="file" name="receipt[]" multiple required>
    <button>Загрузить</button>
</form>
