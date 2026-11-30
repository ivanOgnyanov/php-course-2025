<?php
// Решение на упражнение 7
require_once __DIR__ . '/../lab.php';
requireLogin();

// ✅ условие за собственост в самата заявка - чужда бележка просто „не съществува“
$note = $mysqli->execute_query(
    'SELECT title, body FROM notes WHERE id = ? AND user_id = ?',
    [$_GET['id'] ?? 0, $_SESSION['user_id']]
)->fetch_assoc();

if ($note === null) {
    http_response_code(404);   // ✅ 404, а не 403 - не издаваме, че бележка с този номер съществува
}

pageHeader('Бележка', 'Решение на упражнение 7');
?>
<?php if ($note === null): ?>
    <p>Няма такава бележка.</p>
<?php else: ?>
    <h2><?= htmlspecialchars($note['title']) ?></h2>
    <p><?= htmlspecialchars($note['body']) ?></p>
<?php endif; ?>
<p><a href="../notes.php">← всички бележки</a></p>
<?php pageFooter();
