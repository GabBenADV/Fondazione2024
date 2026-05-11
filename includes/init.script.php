<?php

/**
 * Init
 */
error_reporting(E_ALL);
ini_set("display_errors", 1);

ini_set('memory_limit', '-1');

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

$APP = str_replace("includes/init.script.php", '', realpath(__FILE__));
define('APP', $APP);

define('LIB', APP . 'lib/');

ini_set('browscap', $APP . 'php_browscap.ini');

if (!file_exists(APP . 'includes/config.ini.php')) {
    die('Missing configuration file: config.ini.php not found!');
}
require_once(APP . 'includes/config.ini.php');

//Load DEBUG Class
require_once(APP . 'lib/debug.class.php');
$debug = new Debug(true);

//Load Database Class
require_once(APP . 'lib/database.class.php');
$db = new Database(DB_SERVER, DB_USER, DB_PASS, DB_DATABASE);

//Load Filter
require_once(APP . 'lib/filter.class.php');
$filter = new Filter();

//Include Functions
require_once(APP . 'includes/functions.inc.php');
require_once(APP . 'includes/seo.inc.php');

//Start Core Class
require_once(APP . 'lib/core.class.php');
$core = new Core();
define('SITEURL', $core->site_url);
define('ADMINURL', $core->site_url . 'admincp/');

//Load Langs Class
require_once(APP . 'lib/langs.class.php');
$langs = new Langs();

define('UPLOADS', 'uploads/');
define('UPLOADURL', SITEURL . UPLOADS);
define('UPLOADPATH', APP . UPLOADS);

define('THEME', 'theme/');
define('THEMEURL', SITEURL . THEME . $core->theme . '/');
define('THEMEDIR', APP . THEME . $core->theme . '/');