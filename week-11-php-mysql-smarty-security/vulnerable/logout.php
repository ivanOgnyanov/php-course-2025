<?php
require_once __DIR__ . '/lab.php';

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
