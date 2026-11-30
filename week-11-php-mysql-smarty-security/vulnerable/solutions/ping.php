<?php
// Решение на упражнение 10 (за напреднали)
require_once __DIR__ . '/../lab.php';

$host = $_GET['host'] ?? '';
$output = '';
$error = '';

if ($host !== '') {
    // ✅ 1. проверка на формата - само име на домейн или IP адрес, без интервали, ; & | и др.
    $isValidHost = filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false
        || filter_var($host, FILTER_VALIDATE_IP) !== false;

    if (!$isValidHost) {
        $error = 'Невалиден адрес.';
    } else {
        $countOption = PHP_OS_FAMILY === 'Windows' ? '-n 1' : '-c 1';
        // ✅ 2. escapeshellarg() огражда стойността в кавички - командният ред я вижда като един аргумент
        $output = shell_exec("ping $countOption " . escapeshellarg($host)) ?? '';

        if (PHP_OS_FAMILY === 'Windows') {
            $output = iconv('CP' . sapi_windows_cp_get('oem'), 'UTF-8//IGNORE', $output) ?: $output;
        }
    }
}

pageHeader('Проверка на връзката (ping)', 'Решение на упражнение 10 - за напреднали');
?>
<form method="GET" class="lab-form">
    <input type="text" name="host" value="<?= htmlspecialchars($host) ?>" placeholder="напр. localhost" size="40">
    <button type="submit">Ping</button>
</form>

<?php if ($error !== ''): ?>
    <div class="message message-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($output !== ''): ?>
    <pre class="output"><?= htmlspecialchars($output) ?></pre>
<?php endif; ?>
<?php pageFooter();
