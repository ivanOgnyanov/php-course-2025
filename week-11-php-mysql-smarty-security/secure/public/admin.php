<?php
// Администраторски панел - потребители и последните събития по сигурността
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/auth.php';
require_once APP_ROOT . '/src/smarty.php';

const SHOWN_SECURITY_EVENTS = 20;

requireLogin($mysqli);
requireRole('admin');   // без тази проверка всеки влязъл потребител би отворил страницата директно (A01)

$users = $mysqli->query(
    'SELECT u.username, u.role, u.created_at, COUNT(p.id) AS photo_count
     FROM users u
     LEFT JOIN photos p ON p.user_id = u.id
     GROUP BY u.id
     ORDER BY u.id'
)->fetch_all(MYSQLI_ASSOC);

/**
 * Последните $count реда от logs/security.log - най-новите първи.
 */
function readLatestSecurityEvents(int $count): array
{
    $logFile = APP_ROOT . '/logs/security.log';
    if (!is_file($logFile)) {
        return [];
    }
    $lines = array_slice(file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -$count);

    return array_reverse(array_map(fn(string $line) => json_decode($line, true) ?? [], $lines));
}

$smarty = createSmarty();
$smarty->assign('users', $users);
$smarty->assign('securityEvents', readLatestSecurityEvents(SHOWN_SECURITY_EVENTS));
$smarty->display('admin.tpl');
