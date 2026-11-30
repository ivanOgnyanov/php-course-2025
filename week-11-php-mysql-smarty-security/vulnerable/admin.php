<?php
// Упражнение 8
require_once __DIR__ . '/lab.php';

// ❌ A01: проверява се само дали потребителят е влязъл, но не и дали е администратор.
// Връзка към страницата има в менюто за всички - но дори да я нямаше, адресът може да бъде отгатнат.
requireLogin();

// ❌ A04: паролите се показват, защото се пазят в явен вид
$users = $mysqli->query('SELECT id, username, password, email, role FROM users ORDER BY id')->fetch_all(MYSQLI_ASSOC);

pageHeader('Администрация', 'Упражнение 8');
?>
<table class="data-table">
    <tr><th>№</th><th>Име</th><th>Парола</th><th>Имейл</th><th>Роля</th></tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['password']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= $user['role'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php pageFooter();
