<?php
/**
 * Configuration
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

/**
 * Database Constants - these constants refer to
 * the database configuration settings.
 */
define('DB_SERVER', '172.31.0.3');
define('DB_USER', 'root');
define('DB_PASS', 'cpq99(cml21)');
define('DB_DATABASE', 'cf_fondazione_2024');

/**
 * Per agevolare l'utilizzo delle datatable
 */

 $dbData = array(
	'user' => DB_USER,
	'pass' => DB_PASS,
	'host' => DB_SERVER,
	'db' => DB_DATABASE
 );

/**
 * Altre inizializzazioni
 */
define('DOWNLOADER_PATH', 'download/');
