<?php
/**
 * Logout
 */

define('_VALID_PHP', true);
require_once('../includes/init.inc.php');

$appsec->writeLog("Logout [{$user->username}]: SUCCESS", 'login');
$locks->purgeExpiredLocks();
$locks->purgeUserLocks();

if ($user->logged_in)
	$user->logout();
 
redirect_to('login.php');