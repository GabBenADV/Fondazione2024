<?php

define('_VALID_PHP', true);

if(isset($_GET['url'])){
    require_once('../includes/init.inc.php');
    require_once('../lib/seo.class.php');
}else{
    $path = str_replace("comp_123123/sitemap.php", '', realpath(__FILE__));
    require_once($path. 'includes/init.script.php');
    require_once($path . 'lib/seo.class.php');
}

$sitemap = new Seo();
$sitemap->createSitemap();
