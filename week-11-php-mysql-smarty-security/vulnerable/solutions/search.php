<?php
// Решение на упражнения 3 и 5
require_once __DIR__ . '/../lab.php';

$searchText = $_GET['q'] ?? '';
$messages = [];

if ($searchText !== '') {
    // ✅ prepared statement - знаците % се добавят към стойността, а не към заявката
    $messages = $mysqli->execute_query(
        'SELECT author, body FROM messages WHERE body LIKE ?',
        ['%' . $searchText . '%']
    )->fetch_all(MYSQLI_ASSOC);
}

pageHeader('Търсене в съобщенията', 'Решение на упражнения 3 и 5');
?>
<form method="GET" class="lab-form">
    <!-- ✅ екраниране и в атрибута - кавичката става &quot; -->
    <input type="text" name="q" value="<?= htmlspecialchars($searchText) ?>" size="40">
    <button type="submit">Търси</button>
</form>

<?php if ($searchText !== ''): ?>
    <p>Резултати за „<?= htmlspecialchars($searchText) ?>“: <?= count($messages) ?></p>

    <?php foreach ($messages as $message): ?>
        <div class="post">
            <div class="post-author"><?= htmlspecialchars($message['author']) ?></div>
            <?= htmlspecialchars($message['body']) ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php pageFooter();
