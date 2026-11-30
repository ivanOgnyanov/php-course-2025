<?php
// Упражнение 7 - списъкът е правилен, уязвимостта е в note.php
require_once __DIR__ . '/lab.php';
requireLogin();

$notes = $mysqli->execute_query(
    'SELECT id, title FROM notes WHERE user_id = ? ORDER BY id',
    [$_SESSION['user_id']]
)->fetch_all(MYSQLI_ASSOC);

pageHeader('Моите бележки', 'Упражнение 7');
?>
<ul>
    <?php foreach ($notes as $note): ?>
        <li><a href="note.php?id=<?= $note['id'] ?>"><?= htmlspecialchars($note['title']) ?></a></li>
    <?php endforeach; ?>
</ul>
<?php pageFooter();
