<?php
// HTTP заглавия за сигурност, CSRF защита, входни данни и журнал на събитията по сигурността

function sendSecurityHeaders(): void
{
    // Скриптове, стилове и картинки - само от същия сайт. Затова JavaScript кодът е в public/js/,
    // а не в <script> вътре в страниците. Сайтът не може да бъде вграден в <iframe> на чужд сайт.
    header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    if (isHttps()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

function isHttps(): bool
{
    return ($_SERVER['HTTPS'] ?? 'off') !== 'off';
}

/**
 * Връща CSRF токена на сесията - един за цялата сесия, създава се при първото извикване.
 */
function csrfToken(): string
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}

/**
 * Спира заявката, ако изпратеният CSRF токен липсва или не съвпада с токена в сесията.
 */
function requireValidCsrfToken(): void
{
    $sentToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    // hash_equals('', '') е true - затова празният токен в сесията се проверява отделно
    if (!is_string($sentToken) || $sessionToken === '' || !hash_equals($sessionToken, $sentToken)) {
        logSecurityEvent('invalid_csrf_token', ['page' => $_SERVER['SCRIPT_NAME']]);
        http_response_code(403);
        exit('Невалидна заявка. Презаредете страницата и опитайте отново.');
    }
}

/**
 * Действията, които променят данни, се приемат само с POST.
 */
function requirePostRequest(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit;
    }
}

/**
 * Текстово поле от формата. Ако вместо текст е изпратен масив (name[]=...), връща празен низ.
 */
function postedString(string $name): string
{
    $value = $_POST[$name] ?? '';

    return is_string($value) ? trim($value) : '';
}

/**
 * Записва събитие в logs/security.log - по един JSON обект на ред.
 * Пароли, токени и идентификатори на сесии не се записват.
 */
function logSecurityEvent(string $event, array $details = []): void
{
    $entry = [
        'time'    => date('Y-m-d H:i:s'),
        'event'   => $event,
        'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
        'user_id' => $_SESSION['user_id'] ?? null,
    ] + $details;

    // json_encode екранира новите редове - въведеното име не може да добави фалшив ред в лога
    error_log(json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL, 3, APP_ROOT . '/logs/security.log');
}
