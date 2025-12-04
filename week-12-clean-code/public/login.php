<?php

declare(strict_types=1);

/**
 * Login Page
 *
 * Clean Code: Thin controller pattern
 */

define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/bootstrap.php';

use App\Http\Container;
use App\Http\FlashMessage;
use Smarty\Smarty;

$container = Container::getInstance();
$auth = $container->getAuthenticator();
$csrf = $container->getCsrfService();

// Redirect if already logged in
if ($auth->isAuthenticated()) {
    redirect('index.php');
}

// Render login form
$smarty = new Smarty();
$smarty->setTemplateDir(APP_ROOT . '/templates/');
$smarty->setCompileDir(APP_ROOT . '/storage/compiled/');
$smarty->setCacheDir(APP_ROOT . '/storage/cache/');
$smarty->setEscapeHtml(true);

$smarty->assign('csrf_token', $csrf->generate());
$smarty->assign('flash', FlashMessage::get());

$smarty->display('login.tpl');
