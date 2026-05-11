<?php
/**
 * Test Class
 */
if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Test
{

    function __construct(){}
    
    public function validate($action){
        global $admincp;
        switch($action){
            case 'test':
                $admincp->msgs['prova'] = "Problema mentale";
                $admincp->msgs['provafile'] = "Problema mentale";
                break;
        } 
        $admincp->msgStatus();
    }

    public function test(){
        /*global $admincp;
        require_once('files.class.php');
        $docs = new Files();*/

        //var_dump( $docs->uploadFile($_FILES['provafile'], 'featured', '5bc703309b871.jpeg', true, 10, 10));
        //$docs->saveImg($_POST['prova'], 'base64', 'featured',null, null, 12,12);
        //$admincp->response('process', 'ciaooooo', 'index.php?do=test-view&action=add' );

        $out = [];
        $out[] = array('id' => 1, 'name' => 'Uno');
        $out[] = array('id' => 2, 'name' => 'Due');

        echo json_encode($out);
    }

    public function get($nome) {
        require_once('files.class.php');
        $docs = new Files();
        var_dump($_POST['req']);
        var_dump($nome);
    }

    public function getUsersName()
    {
        global $core, $db;

        $name = $db->select($core->t_fe_users,'A',"1 AND 1","fname");

        $out = array();

        if (is_array($name)) {
            foreach ($name as $id => $n) {
                $out[] = array('id' => $id, 'name' => paranoia($n['fname']));
            }
        }

        echo json_encode($out);
    }
    
}
?>