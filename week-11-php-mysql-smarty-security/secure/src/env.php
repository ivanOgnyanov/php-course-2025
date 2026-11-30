<?php
/**
 * Зарежда настройките от файла .env в $_ENV.
 * Форматът е КЛЮЧ=стойност, по един на ред; редовете, които започват с #, са коментари.
 * В по-голям проект за това се използва библиотеката vlucas/phpdotenv.
 */
function loadEnv(string $path): void
{
    if (!is_file($path)) {
        http_response_code(500);
        exit('Липсва файлът .env - копирайте .env.example като .env и попълнете стойностите.');
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $_ENV[$key] = trim($value, '"\'');
    }
}
