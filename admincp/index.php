<?php
/**
 * AdminCP Index
 */

define('_VALID_PHP', true);

require_once('../includes/init.inc.php');

if(!$user->is_Admin())
    redirect_to('login.php');

require_once(LIB . 'admincp.class.php');
$admincp = new AdminCP();

$locks->purgeExpiredLocks();
$locks->purgeUserLocks();

// l'accesso può arrivare da sottodomini diversi perciò salvo il sottodominio corrente in $_SESSION
$parsedUrl = parse_url('https://'.$_SERVER["SERVER_NAME"]);
$host = explode('.', $parsedUrl['host']);
$subdomain = $host[0];
if($subdomain == 'www')
    $subdomain = $host[1];
$_SESSION['subdomain'] = $subdomain;

include(ADMINVIEWSPATH . 'container.php');
?>
