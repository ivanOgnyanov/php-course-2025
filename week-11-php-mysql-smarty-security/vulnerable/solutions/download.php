<?php
// Решение на упражнение 11
require_once __DIR__ . '/../lab.php';

const FILES_DIR = __DIR__ . '/../files';

// ✅ бял списък - само файловете, които наистина са в папката files/
$fileNames = array_values(array_diff(scandir(FILES_DIR), ['.', '..']));

if (isset($_GET['file'])) {
    if (!in_array($_GET['file'], $fileNames, true)) {   // ../lab.php не е в списъка
        http_response_code(404);
        exit('Няма такъв файл.');
    }
    header('Content-Type: text/plain; charset=utf-8');
    readfile(FILES_DIR . '/' . $_GET['file']);
    exit;
}

pageHeader('Файлове за изтегляне', 'Решение на упражнение 11');
?>
<ul>
    <?php foreach ($fileNames as $fileName): ?>
        <li><a href="download.php?file=<?= urlencode($fileName) ?>"><?= htmlspecialchars($fileName) ?></a></li>
    <?php endforeach; ?>
</ul>
<p class="hint">Още по-добре: файловете да са извън публичната папка и да се търсят по номер в базата, с проверка за собственост.</p>
<?php pageFooter();
