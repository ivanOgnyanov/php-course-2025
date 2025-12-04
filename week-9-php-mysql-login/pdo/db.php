<?php
$sql_host = 'localhost';
$sql_user = 'root';
$sql_pass = '';
$sql_db = 'lekcii';

try {
    $pdo = new PDO("mysql:host=$sql_host;dbname=$sql_db;charset=utf8mb4", $sql_user, $sql_pass);

    // Задаване на error mode на изключения
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Задаване на fetch mode по подразбиране
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if (ini_get('display_errors') == 1) {
        die('DB Error: ' . $e->getMessage());
    } else {
        die('Database connection error. Please contact the administrator.');
    }
}
?>
