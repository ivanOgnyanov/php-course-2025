<?php
// Упражнение 4
require_once __DIR__ . '/lab.php';

$id = $_GET['id'] ?? '1';

// ❌ A05: SQL инжекция и multi_query() - изпълнява всички команди, разделени с ;
$mysqli->multi_query("SELECT id, author, body, created_at FROM messages WHERE id = '$id'");
$message = $mysqli->store_result()->fetch_assoc();
while ($mysqli->more_results()) {   // останалите команди (ако има такива) също се изпълняват
    $mysqli->next_result();
}

pageHeader('Съобщение', 'Упражнение 4');
?>
<?php if ($message === null): ?>
    <p>Няма съобщение с номер <?= htmlspecialchars($id) ?>.</p>
<?php else: ?>
    <div class="post">
        <div class="post-author"><?= htmlspecialchars($message['author']) ?></div>
        <div class="post-date"><?= $message['created_at'] ?></div>
        <?= htmlspecialchars($message['body']) ?>
    </div>
<?php endif; ?>
<p>
    <a href="message.php?id=<?= (int) $id - 1 ?>">← предишно</a> ·
    <a href="message.php?id=<?= (int) $id + 1 ?>">следващо →</a>
</p>
<?php pageFooter();
