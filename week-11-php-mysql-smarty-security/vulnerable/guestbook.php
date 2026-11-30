<?php
// Упражнение 6
require_once __DIR__ . '/lab.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Записът е с prepared statement - тук няма SQL инжекция.
    // ❌ A01: без CSRF токен - чужда страница може да публикува от името на потребителя
    $mysqli->execute_query(
        'INSERT INTO messages (author, body) VALUES (?, ?)',
        [$_POST['author'] ?? 'гост', $_POST['body'] ?? '']
    );
    header('Location: guestbook.php');   // след POST - пренасочване, за да не се изпрати формата повторно при F5
    exit;
}

$messages = $mysqli->query('SELECT author, body, created_at FROM messages ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);

pageHeader('Съобщения', 'Упражнение 6');
?>
<form method="POST" class="lab-form stacked">
    <input type="text" name="author" value="<?= htmlspecialchars($_SESSION['username'] ?? 'гост') ?>" required>
    <textarea name="body" placeholder="Вашето съобщение" required></textarea>
    <button type="submit">Публикувай</button>
</form>

<?php foreach ($messages as $message): ?>
    <div class="post">
        <!-- ❌ A05: stored XSS - записаните данни се извеждат без екраниране -->
        <div class="post-author"><?= $message['author'] ?></div>
        <div class="post-date"><?= $message['created_at'] ?></div>
        <?= $message['body'] ?>
    </div>
<?php endforeach; ?>
<?php pageFooter();
