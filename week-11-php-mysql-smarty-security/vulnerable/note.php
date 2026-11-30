<?php
// Упражнение 7
require_once __DIR__ . '/lab.php';
requireLogin();

// Заявката е с prepared statement - SQL инжекция няма.
// ❌ A01 (IDOR): не се проверява дали бележката е на влезлия потребител
$note = $mysqli->execute_query(
    'SELECT title, body FROM notes WHERE id = ?',
    [$_GET['id'] ?? 0]
)->fetch_assoc();

pageHeader('Бележка', 'Упражнение 7');
?>
<?php if ($note === null): ?>
    <p>Няма такава бележка.</p>
<?php else: ?>
    <h2><?= htmlspecialchars($note['title']) ?></h2>
    <p><?= htmlspecialchars($note['body']) ?></p>
<?php endif; ?>
<p><a href="notes.php">← всички бележки</a></p>
<?php pageFooter();
