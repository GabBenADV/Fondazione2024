<?php

/**
 *  Dispatcher frontend, si occupa di richiamare la funzione desiderata 
 * 
 * 	Per chiamare la giusta classe etc si usa 'req' a cui si passa il nome della classe da richiamare
 * 	'args' permette di inserire i parametri della funzione da richiamare e 'crypt' è un array che contiene i $_POST
 *  da decriptare. Un esempio: se in crypt ho 'email' allora decripto la variabile $_POST['email'] e metto lì dentro il risultato
 * 
 * 	ritorna array(
 * 		'type' => tipo messaggio (success, error, process)
 * 		'data' => messaggio da mostrare/ dato
 * 		'rtype' => tipo di ritorno ('message', 'data')
 * 	)
 */

define("_VALID_PHP", true);
define('_FRONTEND', true);

require_once('../includes/init.inc.php');

if (!isset($_POST['req']) || !isset($_POST['action'])) {
	header('404 Not Found', true, 404);
	exit;
}
try {
	if(file_exists(LIB . "/{$_POST['req']}.class.php")) {
		require_once("../lib/{$_POST['req']}.class.php");
		$classObj = new $_POST['req']();
		if(!empty($_POST['class'])) {
			if (class_exists($_POST['class'])) {
				$classObj = new $_POST['class']();
			}
		}
		$args = empty($_POST['args']) ? array() : $_POST['args'];

		// 2022-09-26 aggiunto controllo sul metodo richiamato
    	// 2022-09-27 aggiunto controllo su numero di parametri passati al metodo
		if(method_exists($classObj,$_POST['action'])) {
			$reflection = new ReflectionMethod($classObj,$_POST['action']);
			$parameters = $reflection->getNumberOfRequiredParameters();
			if(!is_callable(array($classObj, $_POST['action']))){
				die("RealController: Method not callable");
			}
			if($parameters > 0 && count($args) !== $parameters) {
				if(count($args) < $parameters) {
					die("RealController: Too few arguments to function " . get_class($classObj) . "::" . $_POST['action'] . "().");
				}
				else {
					die("RealController: Too many arguments to function " . get_class($classObj) . "::" . $_POST['action'] . "().");
				}
			}
			$return = call_user_func_array(array($classObj, $_POST['action']), $args);
		}
		else {
			die("RealController: Method not defined in class " . get_class($classObj) . ".");
		}
		
		if (intval($_POST['testDebug']) === 1)
			return;
		switch ($return['rtype']) {
			case 'message':
				switch ($return['type']) {
					case 'success':
						$type = 'alert-success';
						$icon = '<i class="icon-check-circle"></i>';
						break;
					case 'error':
						$type = 'alert-danger';
						$icon = '<i class="icon-exclamation-sign"></i>';
						break;
					case 'process':
						$type = 'alert-warning';
						$icon = '<i class="icon-exclamation-sign"></i>';
						break;
				}
				echo '<div class="alert ' . $type .  ' fade show" role="alert">' . $icon . " " . $return['data'] . '</div>';
				break;
			case 'data':
				echo json_encode($return['data'], JSON_NUMERIC_CHECK);
				break;
		}
	}
	else {
		die("RealController: Class not exists.");
	}
} 
catch (Exception $e) {
	header('404 Not Found', true, 404);
}
