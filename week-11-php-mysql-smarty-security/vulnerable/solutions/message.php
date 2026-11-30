<?php
// Решение на упражнение 4
require_once __DIR__ . '/../lab.php';

// ✅ проверка на типа - номерът трябва да е цяло число
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

// ✅ execute_query() изпълнява точно една команда, а стойността е отделно от заявката
$message = $id === false ? null : $mysqli->execute_query(
    'SELECT id, author, body, created_at FROM messages WHERE id = ?',
    [$id]
)->fetch_assoc();

// ✅ и най-важното - в ../../secure/database.sql акаунтът на приложението няма право DROP

pageHeader('Съобщение', 'Решение на упражнение 4');
?>
<?php if ($message === null): ?>
    <p>Няма такова съобщение.</p>
<?php else: ?>
    <div class="post">
        <div class="post-author"><?= htmlspecialchars($message['author']) ?></div>
        <div class="post-date"><?= $message['created_at'] ?></div>
        <?= htmlspecialchars($message['body']) ?>
    </div>
    <p>
        <a href="message.php?id=<?= $id - 1 ?>">← предишно</a> ·
        <a href="message.php?id=<?= $id + 1 ?>">следващо →</a>
    </p>
<?php endif; ?>
<?php pageFooter();
