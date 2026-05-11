 <?php
    define('_VALID_PHP', true);
    require_once('../../../includes/init.inc.php');
    
    $templates = array();
    
    //Carico i template
    $templates[] = array("title" => 'In linea', "description" => "In linea", "content" => "<h2>My content</h2>");
    $templates[] = array("title" => 'HTML', "description" => "HTML", "url" => ADMINURL . "plugin/templates/development.html");

    header("Content-Type: application/json");
    echo json_encode($templates);
    ?>