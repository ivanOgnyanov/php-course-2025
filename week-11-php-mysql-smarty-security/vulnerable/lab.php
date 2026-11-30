<?php
// Общ файл на лабораторията: грешки, сесия, връзка с базата и оформление на страниците.
//
// ВНИМАНИЕ: кодът в тази папка е НАРОЧНО уязвим. Уязвимите места са отбелязани с ❌.
// Не го копирайте в истински проекти - правилните варианти са в solutions/ и в ../secure/.
require_once __DIR__ . '/localhost_only.php';

// ❌ A02: грешките се показват в браузъра - заедно с части от SQL заявките и пътищата до файловете
ini_set('display_errors', '1');
error_reporting(E_ALL);

// ❌ бисквитката на сесията е достъпна за JavaScript (HttpOnly е изключен) - вж. упражнение 6
session_name('vulnerable_lab_session');
session_set_cookie_params(['httponly' => false]);
session_start();

// ❌ A02: паролата за базата е в PHP файл в публичната папка - вж. упражнение 11
const DB_HOST = 'localhost';
const DB_USER = 'vulnerable_lab_app';
const DB_PASS = 'Vulnerable-Lab-2026!';
const DB_NAME = 'vulnerable_lab';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$mysqli->set_charset('utf8mb4');

/**
 * Пренасочва към login.php, ако потребителят не е влязъл.
 */
function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . labUrl('login.php'));
        exit;
    }
}

/**
 * Адрес спрямо главната папка на лабораторията - работи и от solutions/.
 */
function labUrl(string $page): string
{
    return (isSolutionPage() ? '../' : '') . $page;
}

function isSolutionPage(): bool
{
    return basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'solutions';
}

// Оформлението на страниците е написано правилно (с htmlspecialchars) -
// уязвимостите са само в самите упражнения.
function pageHeader(string $title, string $exercise = ''): void
{
    $username = $_SESSION['username'] ?? null;
    ?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - уязвима лаборатория</title>
    <link rel="stylesheet" href="<?= labUrl('lab.css') ?>">
</head>
<body>
    <div class="lab-banner">⚠ Учебно приложение с нарочно уязвим код. Работи само на localhost.</div>
    <nav class="lab-nav">
        <a href="<?= labUrl('index.php') ?>">Упражнения</a>
        <a href="<?= labUrl('search.php') ?>">Търсене</a>
        <a href="<?= labUrl('guestbook.php') ?>">Съобщения</a>
        <a href="<?= labUrl('notes.php') ?>">Бележки</a>
        <a href="<?= labUrl('profile.php') ?>">Профил</a>
        <a href="<?= labUrl('admin.php') ?>">Администрация</a>
        <a href="<?= labUrl('ping.php') ?>">Ping</a>
        <a href="<?= labUrl('download.php') ?>">Файлове</a>
        <span class="lab-user">
            <?php if ($username !== null): ?>
                <?= htmlspecialchars($username) ?> · <a href="<?= labUrl('logout.php') ?>">Изход</a>
            <?php else: ?>
                <a href="<?= labUrl('login.php') ?>">Вход</a>
            <?php endif; ?>
        </span>
    </nav>
    <main class="lab-main<?= isSolutionPage() ? ' solution' : '' ?>">
        <?php if ($exercise !== ''): ?><p class="lab-exercise"><?= htmlspecialchars($exercise) ?></p><?php endif; ?>
        <h1><?= htmlspecialchars($title) ?></h1>
    <?php
}

function pageFooter(): void
{
    ?>
    </main>
</body>
</html>
    <?php
}
