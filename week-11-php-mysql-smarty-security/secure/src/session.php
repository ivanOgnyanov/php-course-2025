<?php
// Срокът на сесията се избира според риска. Сайтът има администраторски панел, затова тук е показан
// по-строгият вариант - изход при неактивност. Обикновен сайт (форум, магазин) не изкарва потребителите
// при неактивност: достатъчен е общият срок, а дългият вход се постига с „Запомни ме“.
const SESSION_IDLE_TIMEOUT = 30 * 60;        // изход след 30 минути без действие
const SESSION_MAX_LIFETIME = 8 * 60 * 60;    // и най-много 8 часа след входа

function startSecureSession(): void
{
    // Собствено име на бисквитката. Всички примери на localhost споделят един домейн и
    // с общото име PHPSESSID входът в един пример би се „пренесъл“ в друг.
    session_name('secure_gallery_session');

    session_start([
        'cookie_httponly'  => true,    // JavaScript не може да прочете бисквитката
        'cookie_secure'    => true,    // само по HTTPS (браузърите приемат и http://localhost)
        'cookie_samesite'  => 'Lax',   // не се изпраща при POST от чужд сайт
        'use_strict_mode'  => true,    // непознат идентификатор се отхвърля (session fixation)
        'use_only_cookies' => true,    // идентификаторът не може да се подаде в адреса
    ]);

    $now = time();
    $isExpired = isset($_SESSION['last_activity'])
        && ($now - $_SESSION['last_activity'] > SESSION_IDLE_TIMEOUT
            || $now - $_SESSION['started_at'] > SESSION_MAX_LIFETIME);

    if ($isExpired) {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    $_SESSION['started_at'] ??= $now;
    $_SESSION['last_activity'] = $now;
}
