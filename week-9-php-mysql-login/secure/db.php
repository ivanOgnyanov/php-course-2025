<?php
// Връзка с базата - създава $mysqli (ООП синтаксис на mysqli)
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // по подразбиране от PHP 8.1, пише се за яснота

try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $mysqli->set_charset('utf8mb4');   // при грешка също хвърля изключение
} catch (mysqli_sql_exception $e) {
    if (APP_DEBUG) {
        throw $e;   // разработка - PHP показва пълното съобщение, файла и реда
    }
    error_log('DB connection failed: ' . $e->getMessage());   // продукция - подробностите в лога
    http_response_code(500);
    exit('Възникна проблем с базата от данни. Опитайте по-късно.');
}
