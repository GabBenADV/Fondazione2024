<?php
/**
 * AdminCP RealController
 * Controller per i richiami dei metodi nelle classi
 *
 * @version Revisione 2023-01-18
 *
 * @author Angellaro Nicolò
 * @author Facchin Stefano
 * @author Spadafora Simone
 */

define('_VALID_PHP', true);

require_once '../../includes/init.inc.php';
require_once(LIB . 'admincp.class.php');

$admincp = new AdminCP(true);

if (!$user->is_Admin()) {
    print 'NO_LOGGED';
    die();
}

$method = !empty($_POST) ? $_POST : $_GET;

if (!empty($method['realcontroller'])) {
    // qui ci finisce la richiesta dell'utente ed essendo via HTTP è meglio effettuare alcuni controlli
    if (!preg_match('/^[a-zA-Z0-9:]+$/i', $method['realcontroller']))
        die("RealController: Controller name not valid.");
    
    if (empty($method['action']))
        die("RealController: Action not specified.");
    
    // 2022-09-27 aggiunto controllo su esistenza della classe
    if(!file_exists(LIB . "/{$method['realcontroller']}.class.php"))
        die("RealController: Class not exists.");

    // se non vengono specificati argomenti allora passo un array vuoto
    $args = empty($method['args']) ? array() : $method['args'];

    // posso passare anche files caricati nell'array degli argomenti tramite la chiave $_files
    if (($pos = array_search('$_files', $args)) !== false)
        $args[$pos] = $_FILES;

    // 2022-07-06 modifica per gestione classi multiple all'interno di un file
    $req = explode(':', $method['realcontroller']);
    if(!isset($req[1]))
        $req[1] = $req[0];

    require_once APP . 'lib/' . $req[0] . '.class.php';
    $obj = new $req[1]();
    if(!empty($method['class'])) 
        if (class_exists($method['class'])) 
            $obj = new $method['class']();

    // TODO: non sarebbe male fare qualche controllo in più prima di sparare del codice
    // 2022-09-26 aggiunto controllo sul metodo richiamato
    // 2022-09-27 aggiunto controllo su numero di parametri passati al metodo
    // 2023-01-18 modificato metodo da getNumberOfParameters() a getNumberOfRequiredParameters()
    if(method_exists($obj, $method['action'])) {
        $reflection_method = new ReflectionMethod($obj, $method['action']);
        $parameters = $reflection_method->getNumberOfRequiredParameters();
        if(!is_callable(array($obj, $method['action']))) 
            die("RealController: Method not callable.");
        if(($parameters > 0) && (count($args) !== $parameters)) {
            if(count($args) < $parameters)
                die("RealController: Too few arguments to function " . get_class($obj) . "::" . $method['action'] . "().");
            else
                die("RealController: Too many arguments to function " . get_class($obj) . "::" . $method['action'] . "().");
        }
        $return = call_user_func_array(array($obj, $method['action']), $args);
    }
    else {
        die("RealController: Method not definied in class " . get_class($obj) . ".");
    }

    // TODO: non sarebbe male predisporre qualcosa per ritornare i dati, magari in JSON
    unset($obj);
}
else {
    header('404 Not Found',true,404);
    exit;
}




/*if (!empty($_POST['realcontroller'])) {


    // Qui ci finisce la richiesta dell'utente ed essendo via HTTP è meglio effettuare alcuni controlli
    if (!preg_match('/^[a-zA-Z0-9:]+$/i', $_POST['realcontroller'])) {
        die("RealController: Controller name not valid");
    }
    if (empty($_POST['action'])) {
        die("RealController: Action not specified");
    }

    // Se non vengono specificati argomenti allora passo un array vuoto
    $args = empty($_POST['args']) ? array() : $_POST['args'];

    //Posso passare anche files caricati nell'array degli argomenti tramite la chiave $_files.
    if (($pos = array_search('$_files', $args)) !== false) {
        $args[$pos] = $_FILES;
    }

    /*require_once APP . 'lib/' . $_POST['realcontroller'] . '.class.php';
    $obj = new $_POST['realcontroller']();*/

    //2022-07-06 modifica per gestione classi multiple all'interno di un file
    /*$req = explode(':', $_POST['realcontroller']);
    if(!isset($req[1])){
        $req[1] = $req[0];
    }

    require_once APP . 'lib/' . $req[0] . '.class.php';
    $obj = new $req[1]();
    if(!empty($_POST['class'])) {
        if (class_exists($_POST['class'])) {
            $obj = new $_POST['class']();
        }
    }

    // TODO: Non sarebbe male fare qualche controllo in più prima di sparare del codice

    if(method_exists($obj,$_POST['action'])) {
        if(!is_callable(array($obj, $_POST['action']))){
            die("RealController: Method not callable");
        }
        $return = call_user_func_array(array($obj, $_POST['action']), $args);
    }
    else {
        die("RealController: Method not definied in class " . get_class($obj) . ".");
    }


    // TODO: e non sarebbe neanche male predisporre qualcosa per ritornare i dati, magari in JSON.
    unset($obj);
}

if (!empty($_GET['realcontroller'])) {

    // Qui ci finisce la richiesta dell'utente ed essendo via HTTP è meglio effettuare alcuni controlli
    if (!preg_match('/^[a-zA-Z0-9]+$/i', $_GET['realcontroller'])) {
        die("RealController: Controller name not valid");
    }

    if (empty($_GET['action'])) {
        die("RealController: Action not specified");
    }

    // Se non vengono specificati argomenti allora passo un array vuoto
    $args = empty($_GET['args']) ? array() : $_GET['args'];

    // Posso passare anche files caricati nell'array degli argomenti tramite la chiave $_files.
    if (($pos = array_search('$_files', $args)) !== false) {
        $args[$pos] = $_FILES;
    }

    require_once APP . 'lib/' . $_GET['realcontroller'] . '.class.php';
    $obj = new $_GET['realcontroller']();

    // TODO: Non sarebbe male fare qualche controllo in più prima di sparare del codice
    
    if(!is_callable(array($obj, $_GET['action']))){
        die("RealController: Method not callable");
    }

    $return = call_user_func_array(array($obj, $_GET['action']), $args);

    // TODO: e non sarebbe neanche male predisporre qualcosa per ritornare i dati, magari in JSON.

    unset($obj);
}*/
?>
