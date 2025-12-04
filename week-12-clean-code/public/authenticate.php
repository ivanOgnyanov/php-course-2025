<?php

declare(strict_types=1);

/**
 * Authentication Handler
 *
 * Clean Code:
 * - Guard clauses for early returns
 * - Single responsibility: only handles login POST
 * - Delegates to services
 */

define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/bootstrap.php';

use App\Exceptions\AuthenticationException;
use App\Exceptions\ValidationException;
use App\Http\Container;
use App\Http\FlashMessage;

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$container = Container::getInstance();
$csrf = $container->getCsrfService();
$auth = $container->getAuthenticator();

try {
    // Validate CSRF token
    $csrf->validateOrFail($_POST['csrf_token'] ?? '');

    // Validate input presence
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        throw AuthenticationException::invalidCredentials();
    }

    // Attempt authentication
    $auth->authenticate($username, $password);

    // Success
    redirect('index.php');

} catch (ValidationException $e) {
    FlashMessage::error($e->getUserMessage());
    redirect('login.php');

} catch (AuthenticationException $e) {
    FlashMessage::error($e->getUserMessage());
    redirect('login.php');
}
