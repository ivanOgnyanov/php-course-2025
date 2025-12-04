<?php
/**
 * Logout
 */

define('APP_RUNNING', true);
require_once 'bootstrap.php';

use App\Auth\Auth;

$auth = new Auth();
$auth->logout();

redirect('login_forma.php?err=2');
