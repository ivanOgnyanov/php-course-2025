<?php
// Решение на упражнение 8
require_once __DIR__ . '/../lab.php';
requireLogin();

// ✅ проверка на ролята на сървъра, при всяка заявка
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Нямате достъп до тази страница.');
}

// ✅ без колоната password - паролите не се показват (и в истинска база ги няма в явен вид)
$users = $mysqli->query('SELECT id, username, email, role FROM users ORDER BY id')->fetch_all(MYSQLI_ASSOC);

pageHeader('Администрация', 'Решение на упражнение 8');
?>
<table class="data-table">
    <tr><th>№</th><th>Име</th><th>Имейл</th><th>Роля</th></tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= $user['role'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php pageFooter();
