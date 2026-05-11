<?php

/**
 * Debug Class
 * Gestore del debug del db e interno
 * TODO: Migliori implementazioni e aggiunta di funzionalità
 *
 * @version Revisione 2018-09-24
 *
 * @author Facchin Stefano
 */
if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Debug{
    private $DEBUG;
    public $minified;

    function __construct($debug) {
        $this->DEBUG=$debug;
        if($debug){
            error_reporting(E_ALL ^ E_NOTICE);
            ini_set('xdebug.show_exception_trace', 1);
            ini_set('display_errors', 1);
            ini_set('display_startup_errors', 1);
            $this->minified = "";
        }else{
            error_reporting(0);
            ini_set('xdebug.show_exception_trace', 0);
            ini_set('display_errors', 0);
            ini_set('display_startup_errors', 0);
            $this->minified = ".min";
        }
    }

    /** 
     * Show system error
	 *
	 * @param msg message to show
	 * @param source function that trigger error
	 */
	public function systemError($msg, $source){
        if($this->DEBUG){
            print "<div class='msgError'> <span>System ERROR!</span><br/> 
                DB Error: ".$msg." <br/> 
                More Information: <br/> 
                    <ul> 
                        <li> Date : ".date("F j, Y, g:i a")."</li>
                        <li> Function: ".$source."</li> 
                        <li> Script: ".$_SERVER['REQUEST_URI']."</li> 
                        <li>&lsaquo; <a href=\"javascript:history.go(-1)\"><strong>Go Back to previous page</strong></a></li>
                    </ul>
                </div>";
            die();
        }
    }

    /** 
     * Show db error
     * 
     * @param errd_data data of error, useful for mysql data
     * @param msg message to show, for error
     */
    public function errorDb($err_data, $msg = ''){

        if ($this->DEBUG){
            $stack_trace = array();
            foreach(debug_backtrace() as $stack) {
                if(!empty($stack['file']) && !empty($stack['line'])){
                    $stack_trace[] = "{$stack['file']}: {$stack['line']}";
                }else{
                    $stack_trace[] = "N/A: ". print_r($stack, true);
                }
            }

            $msg = str_replace("\n", "<br>", $msg);
            $msg = str_replace("    ", "&nbsp;&nbsp;&nbsp;&nbsp;", $msg);

            $error = "<div style='background-color:#FFF; border: 3px solid #999; padding:10px'>
                <b>Database ERROR!</b>
                <br/> $msg <br/> 
                More Information: <br/> 
                <ul>";

            if(!empty($err_data->errno)){
                $error .= "<li> Mysql Error no #: " . $err_data->errno . "</li>";
            }

            if(!empty($err_data->error)){
                $error .= "<li> Mysql Error: " . $err_data->error . "</li>";
            }

            $error .= "<li> Date : " . date("F j, Y, g:i a") . "</li> 
                <li> URI: {$_SERVER['REQUEST_URI']}</li> 
                <li> Referer: " . (!empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'N/A') . "</li> 
                <li> Stacktrace: <ul>";

            foreach($stack_trace as $trace)
                $error .= "<li>$trace</li>";
            $error .= "</ul></div>";

            echo $error;
        }

        die();
    }
}

?>