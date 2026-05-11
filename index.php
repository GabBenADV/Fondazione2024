<?php
  /**
   * Index
   */
define("_VALID_PHP", true);
define('_FRONTEND', true);

require_once('includes/init.inc.php');
if ($core->offline === '0' || $user->is_Admin()){
	require_once(THEMEDIR . "/composer/theme.php"); // Load the theme composer
	require_once(THEMEDIR . "/index.php"); // Let's start!
}else{
	require_once(THEMEDIR . "page/maintenance.php");
}