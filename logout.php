<?php

/**
 * Logout
 */

define('_VALID_PHP', true);
require_once('includes/init.inc.php');

$appsec->writeLog("LOGOUT " . $user->username, 'user');
$locks->purgeExpiredLocks();
$locks->purgeUserLocks();

if ($user->logged_in)
	$user->logout();

redirect_to('index.php');
