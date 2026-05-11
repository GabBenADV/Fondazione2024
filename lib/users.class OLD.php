<?php
/**
 * AdminCP (Back-end) Users Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Users
{
	private $table_user = 'be_users';
	private $table_access = 'be_access';
	private $table_userlevel = 'be_userlevels';

	private $table_menus = 'be_menus';
	private $table_permissions = 'be_permissions';

	public $logged_in = null;
	public $uid = 0;
	public $userid = 0;
	public $username;
	public $sesid;
	public $email;
	public $name;
	public $access = null;
	public $userlevel;
	private $lastlogin = 'NOW()';


	/**
	 * Users::__construct()
	 *
	 * @return
	 */
	function __construct()
	{
		$this->startSession();
	}
	
	/**
	 * Inizia una nuova sessione
	 */
	private function startSession()
	{
		if(!session_id())
			session_start();

		// inizializzo variabile di sessione per i dati criptati
		if(!isset($_SESSION['data']))
			$_SESSION['data']=array();
		$this->logged_in = $this->loginCheck();

		if (!$this->logged_in) {
			$this->username = $_SESSION['username'] = 'Guest';
			$this->sesid = sha1(session_id());
			$this->userlevel = 0;
		}
	}

	/**
	 * Controlla se l'utente è loggato
	 */
	private function loginCheck()
	{
		if (isset($_SESSION['username']) && $_SESSION['username'] != 'Guest') {
			$row = $this->getUserInfo($_SESSION['username']);
			$this->uid = $row['id'];
			$this->username = $row['username'];
			$this->email = $row['email'];
			$this->name = $row['fname'].' '.$row['lname'];
			$this->userlevel = $row['userlevel'];
			$this->access = $row['access'];
			$this->sesid = sha1(session_id());
			return true;
		} else
			return false;
	}

	/**
	 * Controllo se è un amministratore
	 */
	public function is_Admin()
	{
		return($this->userlevel != 0);
	}

	/**
	 * Dopo i controlli di rito effettua il login dell'utente e salva le sue informazioni
	 * 
	 * @param username: username con cui si tenta di accedere
	 * @param password: password con cui si tenta di accedere
	 */
	public function login($username, $password)
	{
		global $db, $admincp, $appsec;

		$error = false;
		$timeleft = null;

		// login failed
		if (!$appsec->loginAgain($timeleft)) {
			$minutes = ceil($timeleft / 60);
			$error = str_replace('MINUTES', $minutes, getLabel('_LOGIN_ERROR_WAIT'));
		}
		else 
			if ($username === '' || $password === '')
				$error= getLabel('_LOGIN_ERROR_DATA');
			else {
				$status = $this->checkStatus($username, $password);
				switch ($status) {
					case 0:
						$attempt= $appsec->setFailedLogin();
						$error = str_replace("NUMERO", $attempt, getLabel('_LOGIN_ERROR_FAILED'));
						break;
					case 1:
						$attempt= $appsec->setFailedLogin();
						$error = str_replace("NUMERO", $attempt, getLabel('_LOGIN_ERROR'));
						break;
				}
			}
		
		// login succeeded
		if (!$error && $status === 2)
		{
			$row = $this->getUserInfo($username);
			$this->uid = $_SESSION['uid'] = $row['id'];
			$this->username = $_SESSION['username'] = $row['username'];
			$this->email = $_SESSION['email'] = $row['email'];
			$this->userlevel = $_SESSION['userlevel'] = $row['userlevel'];
			$this->access = $_SESSION['access'] = $row['access'];

			$data = array(
				'lastlogin' => $this->lastlogin,
				'lastip' => sanitize($_SERVER['REMOTE_ADDR'])
			);

			$db->update($this->table_user, $data, "username='{$this->username}'");
			$appsec->setAfterBrutal($appsec->ip);
			$appsec->writeLog("Login [{$this->username}]: SUCCESS", 'login');
			return true;
		}
		else
			return $error;
	}

	/**
	 * Distrugge tutto e libera la sessione
	 */
	public function logout()
	{
		unset($_SESSION['username']);
		unset($_SESSION['email']);
		unset($_SESSION['name']);
		unset($_SESSION['access']);
		unset($_SESSION['uid']);
		session_destroy();
		session_regenerate_id();

		$this->logged_in = false;
		$this->username = 'Guest';
		$this->userlevel = 0;
	}

	/**
	 * Ritorna le informazioni dell'utente 
	 * 
	 * @param data: dato da controllare
	 * @param type: tipo username o id per vedere cosa contollare
	 */
	public function getUserInfo($data, $type= 'username')
	{
		global $db;

		$data = sanitize($data);
		$data = $db->escape($data);

		if (!$data)
			return false;

		$row = $db->select($this->table_user, 'R', ($type==="username") ? "username='{$data}'" : "id='{$data}'");
		if(!empty($row))
			$row['access'] = $this->getPermissions($row['id'], true);
		
		return ($row) ? $row : 0;
	}

	/**
	 * Controlla l'esistenza di un utente e testa la sua password
	 *
	 * @param username: username dell'utente da controllare
	 * @param password: password dell'utente da controllare
	 * 
	 * @return 0 se non esiste, 1 se è inattivo o la password è errata e 2 se va bene e l'utente ha username e psw giuste
	 */
	public function checkStatus($username, $password)
	{
		global $db;

		$username = sanitize($username);
		$username = $db->escape($username);
		$password = sanitize($password);

		$result = $db->select($this->table_user, 'R', "username = '{$username}'", "password, active" );
		if(empty($result))
			return 0;
		$entered_pass = sha1($password);

		if($result['active']==1 && $entered_pass === $result['password'])
			return 2;
		else 
			return 1;
	}

	/**
	 * Users::getUniqueCode()
	 *
	 * @param string $length
	 * @return
	 */
	private function getUniqueCode($length = "")
	{
		$code = md5(uniqid(rand(), true));
		return ($length != "") ? substr($code, 0, $length) : $code;
	}

	/**
	 * Users::generateRandID()
	 *
	 * @return
	 */
	private function generateRandID()
	{
		return sha1($this->getUniqueCode(24));
	}

	/**
	 * Ritorna in modo degno la lista degli accessi dell'utente, serve per creare il menù
	 */
	public function getUserAccessList()
	{
		global $db, $admincp;

		$out1= array();
		$out2= array();
		$out3= array();
		$out4= array();

		$macro = $db->select("{$this->table_menus} tm", 'A', "parent_id IS NULL ORDER BY seqno ASC", "tm.id, local_const, icon");
		foreach($macro as $m) {
			$out1[$m['id']]= array();
			$out2[$m['id']] = $m['icon'];
			$out4[$m['id']] = $m['local_const'];
			if($this->userlevel < 10)
				$sub_list = $db->select("{$this->table_menus} tm JOIN {$this->table_permissions} tp ON tp.fk_menu_id=tm.id", 'A', "is_menu=1 AND parent_id={$m['id']} AND tp.id IN (" . implode(',', array_keys($this->access)) . ")ORDER BY seqno ASC", " CASE WHEN module<>'' THEN CONCAT(do, '&module=', module) ELSE do END as access, tp.local_const");
			else
				$sub_list = $db->select("{$this->table_menus} tm JOIN {$this->table_permissions} tp ON tp.fk_menu_id=tm.id", 'A', "is_menu=1 AND parent_id={$m['id']} ORDER BY seqno ASC", "CASE WHEN module<>'' THEN CONCAT(do, '&module=', module) ELSE do END as access, tp.local_const");
			if(is_array($sub_list)) {
				//$out1[$m['id']]= array();
				//$out2[$m['id']] = $m['icon'];
				//$out4[$m['id']] = $m['local_const'];
				foreach($sub_list as $s) {
					$out1[$m['id']][$s['access']]= $s['local_const'];
					if($admincp->do. (!is_null($admincp->module) ? "&module={$admincp->module}" : "") === $s['access']) {
						$out3[$s['id']] = true;
						$out3[$m['id']] = true;
					}
				}
			}
		}
		return array('key' => $out1, 'image' => $out2, 'use' => $out3, 'const' => $out4);
	}

	/**
	 * Controlla se l'utente ha l'accesso al contenuto
	 */
	public function getAcl($content)
	{
		if($this->userlevel == 10)
			return true;
		if ($this->userlevel >= 7 && $this->userlevel <= 9)
			return (in_array($content, $this->access) || $content === 'profile');
		return false;
	}

	# SEZIONE DEDICATA ALLA VIEW
	public function validate($action)
	{
		global $db, $admincp;

		if(empty($_POST['fname']))
			$admincp->msgs['fname'] = getLabel('_REQUIRED_FIELD');
		if(empty($_POST['lname']))
			$admincp->msgs['lname'] = getLabel('_REQUIRED_FIELD');
		if(empty($_POST['email']))
			$admincp->msgs['email'] = getLabel('_REQUIRED_FIELD');
		if(empty($_POST['username']))
			$admincp->msgs['username'] = getLabel('_REQUIRED_FIELD');
		if($action==='add' || $action==='update')
			if(empty($_POST['userlevel']))
				$admincp->msgs['userlevel'] = getLabel('_REQUIRED_FIELD');
			else
				if($_POST['userlevel'] < 9 && empty($_POST['access']))
					$admincp->msgs['access'] = getLabel('_REQUIRED_FIELD');
			
        switch($action) {
			case 'add':
				if(empty($_POST['password']))
					$admincp->msgs['password'] = getLabel('_REQUIRED_FIELD');

				if(empty($admincp->msgs['username']))
					if(strlen($db->escape($_POST['username'])) < 4 || !ctype_alnum($_POST['username']))
						$admincp->msgs['username'] = getLabel('_INVALID_FIELD');
					elseif($db->select($this->table_user, 'S', "username='{$_POST['username']}'", "COUNT(*)"))
							$admincp->msgs['username'] = getLabel('_DUPLICATE_FIELD');

				if(empty($admincp->msgs['email']))
					if(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
						if($db->select($this->table_user, 'S', "email='{$_POST['email']}'", "COUNT(*)"))
							$admincp->msgs['email'] = getLabel('_DUPLICATE_FIELD');
					}else
						$admincp->msgs['email'] = getLabel('_INVALID_FIELD');
                break;
            case 'update':
				if(empty($admincp->msgs['username']))
					if(strlen($db->escape($_POST['username'])) < 4 || !ctype_alnum($_POST['username']))
						$admincp->msgs['username'] = getLabel('_INVALID_FIELD');
					elseif($db->select($this->table_user, 'S', "username='{$_POST['username']}' AND id<>'{$_POST['user_id']}'", "COUNT(*)"))
							$admincp->msgs['username'] = getLabel('_DUPLICATE_FIELD');

				if(empty($admincp->msgs['email']))
					if(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
						if($db->select($this->table_user, 'S', "email='{$_POST['email']}' AND id<>'{$_POST['user_id']}'", "COUNT(*)"))
							$admincp->msgs['email'] = getLabel('_DUPLICATE_FIELD');
					}
					else
						$admincp->msgs['email'] = getLabel('_INVALID_FIELD');
				break;
        }
        $admincp->msgStatus();
	}
	
	public function getAll()
	{
		global $db;
		return $db->select($this->table_user, "A", "1 AND 1 ORDER BY id ASC");
	}

	public function add()
	{
		global $db, $admincp, $appsec;

		$data = array(
			'username' => $_POST['username'],
			'password' => sha1($_POST['password']),
			'email' => $_POST['email'],
			'fname' => $_POST['fname'],
			'lname' => $_POST['lname'],
			'userlevel' => $_POST['userlevel'],
			'created' => 'NOW()',
			'active' => isset($_POST['active']) ? $_POST['active'] : 0
		);
		$user_id = $db->insert($this->table_user, $data);

		if(isset($_POST['access']))
			foreach($_POST['access'] as $access) {
				$data = array(
					'fk_user_id' => $user_id,
					'fk_permission_id' => $access
				);
				$db->insert($this->table_access, $data);
			}

		$appsec->writeLog("add [$user_id]: SUCCESS", 'users');
		$admincp->response('success', getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id=$user_id");
	}

	public function update()
	{
		global $db, $admincp, $appsec;

		$user_id = $_POST['user_id'];
		$update = array();

		$data = array(
			'username' => $_POST['username'],
			'email' => $_POST['email'],
			'fname' => $_POST['fname'],
			'lname' => $_POST['lname'],
			'userlevel' => $_POST['userlevel'],
			'active' => isset($_POST['active']) ? $_POST['active'] : 0
		);
		if(!empty($_POST['password']))
			$data['password'] = sha1($_POST['password']);
		$update[] = $db->update($this->table_user, $data, "id='{$user_id}'");

		$db->delete($this->table_access, "fk_user_id='{$user_id}'");

		if(isset($_POST['access']))
			foreach($_POST['access'] as $access) {
				$data = array(
					'fk_user_id' => $user_id,
					'fk_permission_id' => $access
				);
				$update[]= $db->insert($this->table_access, $data);
			}
		
		$appsec->writeLog("update [$user_id]: SUCCESS", 'users');

		if(!empty($update))
			$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
		else
			$admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Elimina l'utente l'id passato come parametro
	 */
	public function delete($id)
	{
		global $db, $admincp, $appsec;
		
		if($id === 1)
			$admincp->response("error", "Impossibile eliminare Dio");
		else {
			$affected = $db->delete($this->table_user, "id='{$id}'");
			if($affected) {
				$appsec->writeLog("delete [$id]: SUCCESS", "users");
				$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
			}
			else
				$admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
		}
	}

	public function updateProfile()
	{
		global $db, $admincp, $appsec;

		$user_id = $this->uid;

		$data = array(
			'username' => $_POST['username'],
			'email' => $_POST['email'],
			'fname' => $_POST['fname'],
			'lname' => $_POST['lname'],
		);
		if(!empty($_POST['password']))
			$data['password'] = sha1($_POST['password']);

		$update = $db->update($this->table_user, $data, "id='{$user_id}'");

		$appsec->writeLog("updateProfile [$user_id]: SUCCESS", 'users');

		if(!empty($update))
			$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
		else
			$admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Ritorna l'array con tutti gli userlevel 
	 */
	public function getUserLevel($under = false)
	{
		global $db;

		if($under)
			$uls=$db->select($this->table_userlevel, 'A', "id<='{$_SESSION['userlevel']}' ORDER BY id DESC");
		else
			$uls=$db->select($this->table_userlevel, 'A', "1=1 ORDER BY id DESC");

		return getIndexedArray($uls, 'id', 'name', true);
	} 

	/**
	 * Ritorna la lista delle permission da visualizzare nella form
	 */
	public function getPermissionValues()
	{
		global $db;

		$macros= $db->select("{$this->table_menus} tm", "A", "parent_id IS NULL AND tm.active=1 ORDER by seqno ASC", "tm.local_const, tm.id");
		$out = array();
		foreach($macros as $m) {
			$out[getLabel($m['local_const'])]=array(); 
			$sub = $db->select("{$this->table_permissions} tp JOIN {$this->table_menus} tm ON tp.fk_menu_id= tm.id", "A", "parent_id='{$m['id']}' AND tm.active=1 ORDER by seqno ASC, sorting ASC", "tp.local_const, tp.id");
			if($sub!=0)
				foreach($sub as $s)
					$out[getLabel($m['local_const'])][$s['id']] = getLabel($s['local_const']);
		}
		return $out;
	} 

	/**
	 * Ritorna i permessi di uno specifico utente con with_value associa ogni id al nome dell'accesso
	 */
	public function getPermissions($id, $with_value = false)
	{
		global $db;
		$out = $db->select("{$this->table_access} ta JOIN {$this->table_permissions} tp ON tp.id=ta.fk_permission_id", "A", "fk_user_id={$id}", "fk_permission_id, CASE WHEN module<>'' THEN CONCAT(do, '&module=', module) ELSE CONCAT(do) END as access");
		if($with_value)
			$out= getIndexedArray($out, 'fk_permission_id', 'access');
		else
			$out= getIndexedArray($out, 'fk_permission_id');
		return $out ? $out : array();
	}

	/**
	 * Crea un excel in cui mostra tutti gli utenti
	 */
	public function exportUsers()
	{
		global $db;

		require_once(APP . 'lib/excel.class.php');
		$excel = new Excel();
		$excel->setAlign('center');
		$excel->setAltColor();
		$excel->getNewSheet();
		$excel->setSheetTitle(getLabel('_USERS_ADMINCP_LIST'));
		$excel->addHeader(getLabel('_USERS_ADMINCP_LIST'));
		$excel->addBodySQL("SELECT username as Username, email as Email, fname as Nome, lname as Cognome, userlevel as Livello, created as Creato, lastlogin as 'Ultimo login', lastip as 'Ultimo ip' FROM {$this->table_user}");
		// $excel->addNameRow(array('Accessi'), $excel->max_column);
		// $access= $db->query("SELECT GROUP_CONCAT(bp.access SEPARATOR ', ') as access
		// 	FROM be_permissions bp JOIN be_access ba ON bp.id=ba.fk_permission_id RIGHT JOIN be_users bu ON bu.id=ba.fk_user_id
		// 	GROUP BY bu.id
		// 	ORDER BY bu.id ASC");
		// $excel->addColumnValue(getIndexedArray($access, null, 'access'));
		$excel->setAutosize();
		$excel->download(getLabel('_USERS_ADMINCP_LIST'));
	}
}
