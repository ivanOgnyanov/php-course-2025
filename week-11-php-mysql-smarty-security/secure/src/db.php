<?php
/**
 * Връзка с базата. Данните за достъп са в .env, а акаунтът има само правата,
 * които са нужни на приложението (вж. database.sql).
 */
function connectToDatabase(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // грешките в заявките хвърлят изключения

    $mysqli = new mysqli($_ENV['DB_HOST'], $_ENV['DB_USER'], $_ENV['DB_PASS'], $_ENV['DB_NAME']);
    $mysqli->set_charset('utf8mb4');

    return $mysqli;
}
