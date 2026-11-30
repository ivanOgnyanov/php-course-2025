<?php
// Връща таблиците в началното им състояние - изпълнява частта от database.sql
// между редовете „-- BEGIN LAB DATA“ и „-- END LAB DATA“.
require_once __DIR__ . '/lab.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$script = file_get_contents(__DIR__ . '/database.sql');
preg_match('/-- BEGIN LAB DATA.*?\n(.*)-- END LAB DATA/s', $script, $matches);

$mysqli->multi_query($matches[1]);
while ($mysqli->more_results()) {   // изчакваме всички команди да завършат
    $mysqli->next_result();
}

$_SESSION = [];
session_destroy();

header('Location: index.php?reset=1');
exit;
