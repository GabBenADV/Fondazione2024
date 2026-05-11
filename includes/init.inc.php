<?php

/**
 * Init
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

$APP = str_replace("includes/init.inc.php", '', realpath(__FILE__));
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

//Load Cache Class
require_once(APP . 'lib/cache.class.php');
$cache = new Cache();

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

//StartUser Class
require_once(APP . 'lib/users.class.php');
$user = new Users();

//Load Langs Class
require_once(APP . 'lib/langs.class.php');
$langs = new Langs();

require_once(APP . "lib/contentLoader.class.php");

define('UPLOADS', 'uploads/');
define('UPLOADURL', SITEURL . UPLOADS);
define('UPLOADPATH', APP . UPLOADS);

define('THEME', 'theme/');
define('THEMEURL', SITEURL . THEME . $core->theme . '/');
define('THEMEDIR', APP . THEME . $core->theme . '/');

define('PDFPATH', APP . 'pdf/');
define('PDFURL', SITEURL . '/pdf');
define('TCPDF_URL', SITEURL . '/lib/tcpdf');

define('ADMINPATH', APP . 'admincp/');
define('ADMINVIEWSPATH', APP . 'admincp/views/');

//Load Security Class
require_once(APP . 'lib/security.class.php');
$appsec = new Security($core->attempt, $core->flood);

//Load Content Class
if (defined('_FRONTEND')) {
    require_once(APP . 'lib/frontend.class.php');
    $frontend = new Frontend();
} else {
    //Start Locks Class
    require_once(APP . 'lib/locks.class.php');
    $locks = new Locks();
}

/**
 * Localizations
 */
setlocale(LC_ALL, $langs->locale);
date_default_timezone_set("Europe/Rome");
header('Content-Type: text/html; charset=utf-8');
