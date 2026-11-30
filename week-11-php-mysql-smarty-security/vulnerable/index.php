<?php
require_once __DIR__ . '/lab.php';

// Упражнения: номер => [уязвимост, OWASP, страница, решение]
$exercises = [
    1  => ['SQL инжекция - вход без парола', 'A05', 'login.php', 'solutions/login.php'],
    2  => ['Изброяване на потребители и подбор на парола (brute force)', 'A07', 'login.php', 'solutions/login.php'],
    3  => ['SQL инжекция с UNION - изтегляне на паролите', 'A05', 'search.php', 'solutions/search.php'],
    4  => ['Няколко SQL команди - изтриване на таблица', 'A05', 'message.php?id=1', 'solutions/message.php?id=1'],
    5  => ['Reflected XSS - код в адреса', 'A05', 'search.php', 'solutions/search.php'],
    6  => ['Stored XSS и кражба на сесия', 'A05', 'guestbook.php', 'solutions/guestbook.php'],
    7  => ['IDOR - чужди бележки', 'A01', 'notes.php', 'solutions/note.php?id=2'],
    8  => ['Липса на проверка на ролята', 'A01', 'admin.php', 'solutions/admin.php'],
    9  => ['CSRF - смяна на имейла от чужда страница', 'A01', 'profile.php', 'solutions/profile.php'],
    10 => ['Инжекция на команди (за напреднали)', 'A05', 'ping.php', 'solutions/ping.php'],
    11 => ['Path traversal - четене на файлове извън папката', 'A01', 'download.php', 'solutions/download.php'],
];

pageHeader('Упражнения по сигурност');
?>
<p>Всяка страница съдържа една или няколко уязвимости от лекцията „Сигурност в PHP приложения“.
   Подробните задачи и подсказки са в <code>README.md</code> на тази папка.</p>
<p>Потребители за упражненията: <code>georgi</code> / <code>georgi123</code>.
   Паролите на <code>maria</code> и <code>admin</code> трябва да откриете сами.</p>
<p>Задачите и подсказките са в <code>README.md</code>, а пълните решения стъпка по стъпка - в <code>WALKTHROUGH.md</code>.</p>

<?php if (isset($_GET['reset'])): ?>
    <div class="message message-success">Базата е възстановена в началното си състояние.</div>
<?php endif; ?>

<table class="data-table">
    <tr><th>№</th><th>Уязвимост</th><th>OWASP</th><th>Страница</th><th>Решение</th></tr>
    <?php foreach ($exercises as $number => [$title, $owaspCategory, $page, $solution]): ?>
        <tr>
            <td><?= $number ?></td>
            <td><?= htmlspecialchars($title) ?></td>
            <td><?= $owaspCategory ?></td>
            <td><a href="<?= htmlspecialchars($page) ?>"><?= htmlspecialchars($page) ?></a></td>
            <td><a href="<?= htmlspecialchars($solution) ?>">решение</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<form method="POST" action="reset.php" class="lab-form">
    <button type="submit">Възстанови базата</button>
    <span class="hint">изтрива промените от упражненията (вкл. изтрити таблици) и изкарва от системата</span>
</form>
<?php pageFooter();
