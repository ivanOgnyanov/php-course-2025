<?php
// Упражнения 3 и 5
require_once __DIR__ . '/lab.php';

$searchText = $_GET['q'] ?? '';
$messages = [];

if ($searchText !== '') {
    // ❌ A05: SQL инжекция - търсеният текст е част от заявката
    $messages = $mysqli->query(
        "SELECT author, body FROM messages WHERE body LIKE '%$searchText%'"
    )->fetch_all(MYSQLI_ASSOC);
}

pageHeader('Търсене в съобщенията', 'Упражнения 3 и 5');
?>
<form method="GET" class="lab-form">
    <!-- ❌ A05: XSS - стойността се извежда в атрибута без екраниране -->
    <input type="text" name="q" value="<?= $searchText ?>" size="40">
    <button type="submit">Търси</button>
</form>

<?php if ($searchText !== ''): ?>
    <!-- ❌ A05: reflected XSS - търсеният текст се извежда без екраниране -->
    <p>Резултати за „<?= $searchText ?>“: <?= count($messages) ?></p>

    <?php foreach ($messages as $message): ?>
        <div class="post">
            <div class="post-author"><?= htmlspecialchars($message['author']) ?></div>
            <?= htmlspecialchars($message['body']) ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php pageFooter();
