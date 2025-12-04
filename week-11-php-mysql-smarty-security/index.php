<?php
/**
 * Main Page - Image Gallery with Upload
 */

define('APP_RUNNING', true);
require_once 'bootstrap.php';

use App\Auth\Auth;
use App\Security\CSRF;
use App\FileUpload\ImageUpload;
use App\Database\Connection;
use Smarty\Smarty;

$auth = new Auth();
$auth->requireAuth();

$message = null;
$messageType = 'info';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['mainpic']['name'])) {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
        $message = 'Невалидна заявка';
        $messageType = 'error';
    } else {
        $uploader = new ImageUpload();
        $filePath = $uploader->upload($_FILES['mainpic']);

        if ($filePath === false) {
            $message = $uploader->getError();
            $messageType = 'error';
        } else {
            // Save to database
            try {
                $db = Connection::getInstance();
                $db->query(
                    'INSERT INTO users_pics (id_user, pic_src) VALUES (?, ?)',
                    [$auth->getUserId(), $filePath]
                );
                $message = 'Файлът беше качен успешно!';
                $messageType = 'success';
            } catch (\PDOException $e) {
                error_log('Failed to insert uploaded file: ' . $e->getMessage());
                $message = 'Грешка при запис в базата данни';
                $messageType = 'error';
            }
        }
    }
}

// Load user images
$images = [];
try {
    $db = Connection::getInstance();
    $stmt = $db->query(
        'SELECT id, pic_src FROM users_pics WHERE id_user = ? ORDER BY id DESC',
        [$auth->getUserId()]
    );
    $images = $stmt->fetchAll();
} catch (\PDOException $e) {
    error_log('Failed to load images: ' . $e->getMessage());
}

// Smarty setup
$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__ . '/templates/');
$smarty->setCompileDir(__DIR__ . '/templates_c/');
$smarty->setCacheDir(__DIR__ . '/cache/');

// Escape HTML by default in Smarty
$smarty->setEscapeHtml(true);

$smarty->assign('username', $auth->getUsername());
$smarty->assign('csrf_token', CSRF::generateToken());
$smarty->assign('message', $message);
$smarty->assign('messageType', $messageType);
$smarty->assign('images', $images);

$smarty->display('index.tpl');
