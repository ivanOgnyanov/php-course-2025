<?php
// Упражнение 11
require_once __DIR__ . '/lab.php';

if (isset($_GET['file'])) {
    // ❌ A01/A05: path traversal - ../ в името излиза от папката files/
    header('Content-Type: text/plain; charset=utf-8');
    readfile(__DIR__ . '/files/' . $_GET['file']);
    exit;
}

$fileNames = array_diff(scandir(__DIR__ . '/files'), ['.', '..']);

pageHeader('Файлове за изтегляне', 'Упражнение 11');
?>
<ul>
    <?php foreach ($fileNames as $fileName): ?>
        <li><a href="download.php?file=<?= urlencode($fileName) ?>"><?= htmlspecialchars($fileName) ?></a></li>
    <?php endforeach; ?>
</ul>
<?php pageFooter();
