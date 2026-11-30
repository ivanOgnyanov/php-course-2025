<?php
// Решение на упражнение 6
require_once __DIR__ . '/../lab.php';
require_once __DIR__ . '/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();   // ✅ публикуване само от нашата форма

    $mysqli->execute_query(
        'INSERT INTO messages (author, body) VALUES (?, ?)',
        [$_POST['author'] ?? 'гост', $_POST['body'] ?? '']
    );
    header('Location: guestbook.php');
    exit;
}

$messages = $mysqli->query('SELECT author, body, created_at FROM messages ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);

pageHeader('Съобщения', 'Решение на упражнение 6');
?>
<form method="POST" class="lab-form stacked">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
    <input type="text" name="author" value="<?= htmlspecialchars($_SESSION['username'] ?? 'гост') ?>" required>
    <textarea name="body" placeholder="Вашето съобщение" required></textarea>
    <button type="submit">Публикувай</button>
</form>

<?php foreach ($messages as $message): ?>
    <div class="post">
        <!-- ✅ екраниране при извеждане - <script> се показва като текст -->
        <div class="post-author"><?= htmlspecialchars($message['author']) ?></div>
        <div class="post-date"><?= $message['created_at'] ?></div>
        <?= nl2br(htmlspecialchars($message['body'])) ?>
    </div>
<?php endforeach; ?>
<?php
// Допълнителни защити (вж. ../../secure/): бисквитка на сесията с HttpOnly и заглавието
// Content-Security-Policy - тогава дори вмъкнат, скриптът не се изпълнява и не вижда сесията.
pageFooter();
