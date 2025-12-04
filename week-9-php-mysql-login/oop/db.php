<?php
$sql_host = 'localhost';
$sql_user = 'root';
$sql_pass = '';
$sql_db = 'lekcii';

// Конфигурация на mysqli да показва грешки като изключения
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $link = new mysqli($sql_host, $sql_user, $sql_pass, $sql_db);

    // Задаване на charset utf8mb4
    if (!$link->set_charset('utf8mb4')) {
        throw new mysqli_sql_exception('Грешка при задаване на charset');
    }
} catch (mysqli_sql_exception $e) {
    if (ini_get('display_errors') == 1) {
        die('DB Error: ' . $e->getMessage());
    } else {
        die('Database connection error. Please contact the administrator.');
    }
}
?>
