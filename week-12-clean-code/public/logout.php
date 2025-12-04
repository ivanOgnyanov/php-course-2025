<?php

declare(strict_types=1);

/**
 * Logout Handler
 *
 * Clean Code: Simple, single-purpose script
 */

define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/bootstrap.php';

use App\Http\Container;
use App\Http\FlashMessage;

$container = Container::getInstance();
$auth = $container->getAuthenticator();

$auth->logout();

FlashMessage::success('Излязохте успешно от системата');
redirect('login.php');
