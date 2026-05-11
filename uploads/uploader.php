<?php
    define('_VALID_PHP', true);

    require_once('../includes/init.inc.php');

    global $core, $db;

    //var_dump($_FILES['files']);

    if(move_uploaded_file($_FILES['files']['tmp_name'][0], UPLOADPATH.'files/'.$_FILES['files']['name'][0])){
        echo json_encode(array('data' => array(UPLOADURL.'files/'.$_FILES['files']['name'][0])));
    }




?>