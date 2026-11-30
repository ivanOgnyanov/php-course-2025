<?php
// CSRF защита за решенията - същата като в ../../secure/src/security.php

function csrfToken(): string
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}

function requireValidCsrfToken(): void
{
    $sentToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($sentToken) || $sessionToken === '' || !hash_equals($sessionToken, $sentToken)) {
        http_response_code(403);
        exit('Невалидна заявка.');
    }
}
