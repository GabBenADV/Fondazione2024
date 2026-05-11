<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $langs, $core, $frontend;
require_once(APP.'lib/feusers.class.php');

$feuser = new Feusers();
if(isset($_GET["confirm"])){
    if($feuser->confirmSubscription($_GET["confirm"])){ ?>
        <div class="alert alert-success fade show" role="alert"><i class="fa fa-check-circle"></i><?= getLabel('_ACCOUNT_CONFIRMED') ?></div>
    <?php }else{ ?>
        <div class="alert alert-danger fade show" role="alert"><i class="fa fa-check-circle"></i><?= getLabel('_ACCOUNT_NO_CONFIRMED') ?></div>
    <?php }
} ?>