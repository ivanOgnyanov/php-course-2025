<?php

declare(strict_types=1);

/**
 * Main Gallery Page
 *
 * Clean Code: Thin controller - delegates to services
 */

define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/bootstrap.php';

use App\Exceptions\AuthenticationException;
use App\Exceptions\FileUploadException;
use App\Http\Container;
use App\Http\FlashMessage;
use App\Services\CsrfTokenService;
use App\ValueObjects\UploadedFile;
use Smarty\Smarty;

$container = Container::getInstance();
$auth = $container->getAuthenticator();
$csrf = $container->getCsrfService();
$gallery = $container->getGalleryService();

// Require authentication
try {
    $user = $auth->getCurrentUser();
    if ($user === null) {
        throw AuthenticationException::notAuthenticated();
    }
} catch (AuthenticationException) {
    redirect('login.php');
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['image']['name'])) {
    handleImageUpload($container, $user);
}

// Load user images
$images = $gallery->getUserImages($user);

// Render view
renderGalleryView($user, $images, $csrf);

/**
 * Handle image upload request.
 */
function handleImageUpload(Container $container, $user): void
{
    $csrf = $container->getCsrfService();
    $gallery = $container->getGalleryService();

    try {
        $csrf->validateOrFail($_POST['csrf_token'] ?? '');

        $uploadedFile = UploadedFile::fromGlobal($_FILES['image']);
        $gallery->uploadImage($user, $uploadedFile);

        FlashMessage::success('Файлът беше качен успешно!');
    } catch (FileUploadException $e) {
        FlashMessage::error($e->getUserMessage());
    } catch (\App\Exceptions\ValidationException $e) {
        FlashMessage::error($e->getUserMessage());
    }

    redirect('index.php');
}

/**
 * Render gallery view with Smarty.
 */
function renderGalleryView($user, array $images, CsrfTokenService $csrf): void
{
    $smarty = new Smarty();
    $smarty->setTemplateDir(APP_ROOT . '/templates/');
    $smarty->setCompileDir(APP_ROOT . '/storage/compiled/');
    $smarty->setCacheDir(APP_ROOT . '/storage/cache/');
    $smarty->setEscapeHtml(true);

    $flash = FlashMessage::get();

    $smarty->assign('username', $user->getUsername());
    $smarty->assign('csrf_token', $csrf->generate());
    $smarty->assign('images', $images);
    $smarty->assign('flash', $flash);

    $smarty->display('gallery.tpl');
}
