<?php
/**
 * Login Form
 * ЗАБЕЛЕЖКА: Security подобрения:
 * - CSRF защита
 * - Escaping на output
 * - Generic error messages
 */

define('APP_RUNNING', true);
require_once 'bootstrap.php';

use App\Auth\Auth;
use App\Security\CSRF;

$auth = new Auth();

// Ако вече е логнат, redirect
if ($auth->isLoggedIn()) {
    redirect('index.php');
}

// Генериране на CSRF token
$csrfToken = CSRF::generateToken();
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Secure Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Вход в системата</h2>

        <form method="POST" action="check_login.php">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="user">Потребителско име:</label>
                <input type="text" id="user" name="user" required
                       autocomplete="username"
                       minlength="3" maxlength="50"
                       pattern="[a-zA-Z0-9_]+"
                       title="Само букви, цифри и подчертавка">
            </div>

            <div class="form-group">
                <label for="pass">Парола:</label>
                <input type="password" id="pass" name="pass" required
                       autocomplete="current-password"
                       minlength="6">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="remember_me" id="remember_me">
                    Запомни ме
                </label>
            </div>

            <div class="form-group">
                <button type="submit">Вход</button>
            </div>
        </form>

        <?php if (isset($_GET['err'])): ?>
            <div class="alert alert-<?= intval($_GET['err']) === 2 ? 'success' : 'error' ?>">
                <?php
                // ЗАБЕЛЕЖКА: Generic съобщения, не разкриваме дали username или password е грешен
                switch (intval($_GET['err'])) {
                    case 1:
                        echo 'Грешно потребителско име или парола';
                        break;
                    case 2:
                        echo 'Излязохте успешно от системата';
                        break;
                    case 3:
                        echo 'Невалидна заявка. Моля, опитайте отново.';
                        break;
                    default:
                        echo 'Възникна грешка. Моля, опитайте отново.';
                }
                ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
