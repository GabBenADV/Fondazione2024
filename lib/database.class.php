<?php
/**
 * Database Class
 * Utilizza il connettore mysqli
 *
 * @version Revisione 2018-09-21
 * 
 * @author Angellaro Nicolò
 * @author Facchin Stefano
 * @author Spadafora Simone
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Database{

	private $server = "";
	private $user = "";
	private $pass = "";
	private $database = "";
    private $mysqli = null;
    protected $link_id = 0;
    protected $query_id = 0;

    /**
     * Database::__construct()
     *
     * @param mixed $server
     * @param mixed $user
     * @param mixed $pass
     * @param mixed $database
     * @return
     */
    function __construct($server, $user, $pass, $database, $port = 3306){

        global $debug; 

        $driver = new mysqli_driver();
        $driver->report_mode = MYSQLI_REPORT_STRICT;

        try{
            $this->mysqli = new mysqli($server, $user, $pass, $database, $port);
        }catch(mysqli_sql_exception $e){
            $debug->errorDb($this->mysqli,"Failed to connect");
        }

        $this->query("SET NAMES 'utf8'");
        $this->query("SET CHARACTER SET 'utf8'");
        $this->query("SET CHARACTER_SET_CONNECTION=utf8");
        $this->query("SET SQL_MODE = ''");
        $this->query("SET lc_time_names = 'it_IT';");
    }

    /**
     * Database::__destruct()
     * Chiude la connessione prima di deallocare l'istanza
     */
    function __destruct(){
        $this->mysqli->close();
    }

    /**
     * Database::query()
     * Esegue una query SQL con o senza ritorno di tuple.
     * ATTENZIONE: Questa funzione *NON* effettua validazione dell'input.
     * @param mixed $sql
     * @return boolean | mysqli_result
     */
    public function query($sql){
        global $debug; 

        if(empty($sql)){
            $debug->errorDb($this->mysqli,"Database::query: sql parameter empty.");
        }

        try{
            $result = $this->mysqli->query($sql, MYSQLI_STORE_RESULT);
        }catch(mysqli_sql_exception $e) {
            $debug->errorDb($this->mysqli,"Errore SQL {$sql}.");
        }

        if($result === FALSE){
            $debug->errorDb($this->mysqli,"Resultset failed for query {$sql}.");
        }

        if($result === TRUE){
            return true;
        }

        if($result->num_rows == 0){
            return array();
        }

        $rows = array();
        while($row = $result->fetch_array(MYSQLI_ASSOC)){
            $rows[] = $row;
        }

        $result->free();

        return $rows;
    }

    /**
     * Database::select()
     * Legge un valore singolo, una riga o un array di righe
     * Modalità: 'S' => valore singolo, 'R' => riga singola, default: tutto
     */

    public function select($from, $mode = 'A', $where = '1=1', $select = '*'){

        $limit = $mode!='A' ? 'LIMIT 1' : '';

        $sql = "SELECT {$select} FROM {$from} WHERE {$where} {$limit}";
        $results = $this->query($sql);

        if(empty($results)){
            return null;
        }
        else{
            $results = $mode==='A' ? $results : $results[0];
            if($mode==='S'){
                $field = end(explode('.', $select));
                return $results[$field];
            }
            return $results;
        }

    }

    /**
     * Database::insert()
     * Inserisce una tupla a partire da un array colonna => valore
     * @param string $table
     * @param array $data optional, se non fornito inserisce una riga vuota
     * @param boolean $ignore optional se vero effettua una INSERT IGNORE
     * @return integer chiave primaria numerica della tupla inserita
     */
    public function insert($table, $data = array(), $ignore = false){

        global $debug; 

        if(empty($table) || !is_string($table)){
            $debug->errorDb($this->mysqli,"Database::insert: 'table' non specificata o non valida.");
        }

        if(!is_array($data)){
            $debug->errorDb($this->mysqli,"Database::insert: 'data' non è un array.");
        }

        $query = "INSERT ";
        if($ignore){
            $query .= "IGNORE ";
        }

        $query .= "INTO `{$table}` (";

        // Colonne
        if(!empty($data)){
            $query .= "`" . implode("`, `", array_keys($data)) . "`";
        }

        $query .= ") VALUES (";

        // Valori
        $separation = false;
        foreach($data as $d){
            if($separation){
                $query .= ", ";
            }

            $value = $this->isSQLCommand($d);
            if($value !== FALSE){
                $query .= $value;
            }else{
                $query .= "?";
            }

            $separation = true;
        }

        $query .= ")";

        $stmt = $this->mysqli->prepare($query);
        if($stmt === FALSE){
            $debug->errorDb($this->mysqli,"Database::insert: prepare failed, {$this->mysqli->error} for {$query}.");
        }

        if(!empty($data)){

            $binding_types = "";
            $bindings = array();

            foreach($data as $column => $value){
                if($this->isSQLCommand($value) === FALSE){
                    $binding_types .= $this->getBindingType($value);
                    $bindings[] = $value;
                }
            }

            array_unshift($bindings, $binding_types);

            /* Sopprimo il warning perché la bind_param non lancia l'eccezione e non ho altri modi per gestirla.
             * Se qualcun altro ha idee migliori, ben venga :) */
            if(@call_user_func_array(array($stmt, 'bind_param'), $this->refValues($bindings)) === FALSE){
                $debug->errorDb($this->mysqli,"Database::insert bind_param failed.");
            }
        }

        if($stmt->execute() === FALSE){
            $debug->errorDb($this->mysqli,"Database::insert execute fallita ". $stmt->error);
        }

        return $this->mysqli->insert_id;
    }

    /**
     * Database::update()
     * Aggiorna una tupla con i dati passati da un array colonna => valore ed eventuali condizioni
     * @param string $table tabella
     * @param array $data array nel formato colonna => valore
     * @param string $condition optional, nel formato "ID=$val" OPPURE "ID=?"
     * @param array $parameters optional, i parametri in array come dalla $condition
     * @param boolean $ignore optional, se vero effettua una UPDATE IGNORE
     * @return integer numero delle tuple modificate
     */
    public function update($table, $data, $condition = "", $parameters = array(), $ignore = false){

        global $debug; 

        if(empty($table) || !is_string($table)){
            $debug->errorDb($this->mysqli,"Database::update: 'table' non specificata o non valida.");
        }

        if(!is_array($data)){
            $debug->errorDb($this->mysqli,"Database::update: 'data' non è un array.");
        }

        $query = "UPDATE ";
        if($ignore){
            $query .= "IGNORE ";
        }

        $query .= "`{$table}` SET ";

        $binding_types = "";
        $bindings = array();

        $separation = false;
        foreach($data as $column => $value){
            if($separation){
                $query .= ", ";
            }

            $query .= "`{$column}` = ";

            $sql_value = $this->isSQLCommand($value);
            if($sql_value !== FALSE){
                $query .= $sql_value;
            }else if(preg_match("/^&_INC\((\-?\d+)\)$/", $value, $m)){
                $query .= "`{$column}` + {$m[1]}";
            }else{
                $query .= "?";
                $binding_types .= $this->getBindingType($value);
                $bindings[] = $value;
            }

            $separation = true;
        }

        if(!empty($condition)){
            $query .= " WHERE ". $condition;

            if(!empty($parameters)){
                foreach($parameters as $value){
                    $binding_types .= $this->getBindingType($value);
                    $bindings[] = $value;
                }
            }
        }

        $stmt = $this->mysqli->prepare($query);
        if($stmt === FALSE){
            $debug->errorDb($this->mysqli,"Database::update: prepare failed, {$this->mysqli->error} for {$query}.");
        }

        array_unshift($bindings, $binding_types);

        /* Sopprimo il warning perché la bind_param non lancia l'eccezione e non ho altri modi per gestirla.
         * Se qualcun altro ha idee migliori, ben venga :) */
        if(@call_user_func_array(array($stmt, 'bind_param'), $this->refValues($bindings)) === FALSE){
            $debug->errorDb($this->mysqli,"Database::update bind_param failed.");
        }

        if($stmt->execute() === FALSE){
            $debug->errorDb($this->mysqli,"Database::update execute fallita ". $stmt->error);
        }

        return $this->mysqli->affected_rows;
    }

    /**
     * Database::delete()
     * Elimina tuple
     * @param mixed $table
     * @param string $where
     * @return integer numero di tuple eliminate
     */
    public function delete($table, $condition = "", $parameters = array()){

        global $debug; 

        $query = "DELETE FROM `{$table}`";

        $binding_types = "";
        $bindings = array();

        if(!empty($condition)){
            $query .= " WHERE ". $condition;

            if(!empty($parameters)){
                foreach($parameters as $value){
                    $binding_types .= $this->getBindingType($value);
                    $bindings[] = $value;
                }
            }
        }

        $stmt = $this->mysqli->prepare($query);
        if($stmt === FALSE){
            $debug->errorDb($this->mysqli,"Database::delete: prepare failed, {$this->mysqli->error} for {$query}.");
        }

        array_unshift($bindings, $binding_types);

        /* Sopprimo il warning perché la bind_param non lancia l'eccezione e non ho altri modi per gestirla.
         * Se qualcun altro ha idee migliori, ben venga :) */
        /*if(@call_user_func_array(array($stmt, 'bind_param'), $this->refValues($bindings)) === FALSE)
        {
            $debug->errorDb($this->mysqli,"Database::delete bind_param failed.");
        }*/

        if($stmt->execute() === FALSE){
            $debug->errorDb($this->mysqli,"Database::delete execute fallita ". $stmt->error);
        }

        return $this->mysqli->affected_rows;
    }

    /**
     * resetta il contatore ID, in modo da non avere sempre l'ID di record minimo all'inserimento.
     */

    public function resetCounter($table){
        $this->query("ALTER TABLE {$table} AUTO_INCREMENT=1");
    }

    public function truncate($table){
        $this->query("TRUNCATE TABLE {$table}");
    }

    /**
     * Database::escape()
     * @param mixed $string
     * @return
     */
    public function escape($string){

    	if(is_array($string)){
    		foreach ($string as $key => $value){
    		    $string[$key] = $this->escape_($value);
            }
        }else{
            $string = $this->escape_($string);
        }

    	return $string;
    }

    /**
     * Database::escape_()
     *
     * @param mixed $string
     * @param bool $do
     * @return Database::quote()
     */
    private function escape_($string){
    	return mysqli_escape_string($this->mysqli, $string);
    }

    /**
     * Database::refValues
     * Funzione di supporto per caricare dinamicamente i parametri alla bind_param che richiede parametri
     * passati obbligatoriamente per riferimento
     * http://php.net/manual/en/mysqli-stmt.bind-param.php#96770
     * @param array $arr
     * @return array
     */
    private function refValues($arr){
        if (strnatcmp(phpversion(),'5.3') >= 0){ //Reference is required for PHP 5.3+

            $refs = array();
            foreach($arr as $key => $value){
                $refs[$key] = &$arr[$key];
            }
            return $refs;
        }
        return $arr;
    }

    /**
     * Database::isSQLCommand
     * Se il valore è una parola riservata SQL ritorna come stringa da inserire direttamente nella query,
     * altrimenti ritorna false
     *
     * NOTA:
     * Non ritorna true perché ci può essere la possibilità (come per il null) di ritornare l'equivalente ('NULL')
     * e altre eventualità future.
     *
     * @param string $value
     * @return false|string ritorna false se non è un comando, altrimenti ritorna il comando SQL
     */
    private function isSQLCommand($value){
        $commands = array(
            'NULL',
            'NOW()'
        );

        $value = strtoupper($value);

        //var_dump($value);

        if(in_array($value, $commands)){
            return $value;
        }

        // Può capitare che mi arrivi direttamente una variabile nulla
        if(is_null($value)){
            return 'NULL';
        }

        return false;
    }

    /**
     * Database::getBindingType
     * Restituisce il tipo di variabile per effettuare un binding
     * @param string $value
     * @return string {i|d|s}
     */
    private function getBindingType($value){
        global $debug;
        
        switch(gettype($value)){
            case 'boolean':
            case 'integer':
                return 'i';

            case 'double':
                return 'd';

            case 'string':
                return 's';

            case 'array':
            case 'object':
            case 'resource':
                $debug->errorDb($this->mysqli,"Database::update: tipo '". gettype($value) ."' non supportato.");

            // In teoria questo non dovrebbe mai accadere
            case 'NULL':
                $debug->errorDb($this->mysqli,"Database::update: tipo '". gettype($value) ."' deve essere gestito dalla 'Database::isSqlCommand()'.");

            case 'unknown type':
            default:
                $debug->errorDb($this->mysqli,"Database::update: tipo '". gettype($value) ."' non riconosciuto.");
        }
    }

    public function getInfo(){
        return $this->mysqli->server_info;
    }
}

?>