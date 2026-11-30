<?php
// Включва се в началото на всяка страница от public/:
//   require_once __DIR__ . '/../src/bootstrap.php';
// Зарежда настройките, задава обработката на грешките, заглавията за сигурност, сесията и връзката с базата.
// Папката src/ е извън public/ - файловете ѝ не могат да бъдат отворени от браузъра.

define('APP_ROOT', dirname(__DIR__));

require_once __DIR__ . '/env.php';
require_once __DIR__ . '/errors.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

loadEnv(APP_ROOT . '/.env');
// (bool) 'false' е true - затова стойността от .env се преобразува с filter_var
define('APP_DEBUG', filter_var($_ENV['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOLEAN));

configureErrorHandling(APP_DEBUG);
sendSecurityHeaders();
startSecureSession();

$mysqli = connectToDatabase();
