<?php
// Упражнение 10 (за напреднали)
require_once __DIR__ . '/lab.php';

$host = $_GET['host'] ?? '';
$output = '';

if ($host !== '') {
    $countOption = PHP_OS_FAMILY === 'Windows' ? '-n 1' : '-c 1';

    // ❌ A05: инжекция на команди - въведеното се добавя към командата без проверка
    $output = shell_exec("ping $countOption $host") ?? '';

    if (PHP_OS_FAMILY === 'Windows') {
        // командният ред на Windows връща текста в кодова таблица на конзолата (напр. CP866), а не в UTF-8
        $output = iconv('CP' . sapi_windows_cp_get('oem'), 'UTF-8//IGNORE', $output) ?: $output;
    }
}

pageHeader('Проверка на връзката (ping)', 'Упражнение 10 - за напреднали');
?>
<form method="GET" class="lab-form">
    <input type="text" name="host" value="<?= htmlspecialchars($host) ?>" placeholder="напр. localhost" size="40">
    <button type="submit">Ping</button>
</form>

<?php if ($output !== ''): ?>
    <pre class="output"><?= htmlspecialchars($output) ?></pre>
<?php endif; ?>
<?php pageFooter();
