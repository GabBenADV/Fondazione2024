<?php
/**
 * AdminCP Front-end Users Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Feusers
{
	public function getAll()
	{
		global $db, $core;
		return $db->select($core->t_fe_users);
	}

	public function validate($action)
	{
		global $db, $core, $admincp;

		if (empty($_POST['fname']))
			$admincp->msgs['fname'] = getLabel('_REQUIRED_FIELD');
		if (empty($_POST['lname']))
			$admincp->msgs['lname'] = getLabel('_REQUIRED_FIELD');
		if (empty($_POST['email']))
			$admincp->msgs['email'] = getLabel('_REQUIRED_FIELD');
		if (empty($_POST['username']))
			$admincp->msgs['username'] = getLabel('_REQUIRED_FIELD');

		switch ($action) {
			case 'add':
				if (empty($_POST['password']))
					$admincp->msgs['password'] = getLabel('_REQUIRED_FIELD');

				if (empty($admincp->msgs['username']))
					if (strlen($db->escape($_POST['username'])) < 4 /* || !ctype_alnum($_POST['username']) */)
						$admincp->msgs['username'] = getLabel('_INVALID_FIELD');
					elseif ($db->select($core->t_fe_users, 'S', "username='{$_POST['username']}'", "COUNT(*)"))
						$admincp->msgs['username'] = getLabel('_DUPLICATE_FIELD');

				if (empty($admincp->msgs['email']))
					if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
						if ($db->select($core->t_fe_users, 'S', "email='{$_POST['email']}'", "COUNT(*)"))
							$admincp->msgs['email'] = getLabel('_DUPLICATE_FIELD');
					} 
					else
						$admincp->msgs['email'] = getLabel('_INVALID_FIELD');
				break;

			case 'update':
				if (empty($admincp->msgs['username']))
					if (strlen($db->escape($_POST['username'])) < 4 /* || !ctype_alnum($_POST['username']) */)
						$admincp->msgs['username'] = getLabel('_INVALID_FIELD');
					elseif ($db->select($core->t_fe_users, 'S', "username='{$_POST['username']}' AND id<>'{$_POST['user_id']}'", "COUNT(*)"))
						$admincp->msgs['username'] = getLabel('_DUPLICATE_FIELD');

				if (empty($admincp->msgs['email']))
					if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
						if ($db->select($core->t_fe_users, 'S', "email='{$_POST['email']}' AND id<>'{$_POST['user_id']}'", "COUNT(*)"))
							$admincp->msgs['email'] = getLabel('_DUPLICATE_FIELD');
					}
					else
						$admincp->msgs['email'] = getLabel('_INVALID_FIELD');
				break;
		}
		$admincp->msgStatus();
	}

	public function add($is_frontend = false)
	{
		global $db, $core, $langs, $admincp, $appsec;

		if ($is_frontend)
			if ($db->select($core->t_fe_users, 'S', "email='{$_POST['email']}'", "COUNT(*)"))
				return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_EMAIL_DUP"));

		$active = ($is_frontend) ? 0 : (isset($_POST['active']) ? $_POST['active'] : 0);
		$lang = ($is_frontend) ? $langs->frontend_lang : $_POST['lang'];
		$data = array(
			'username' => $db->escape($_POST['email']),
			'password' => sha1($db->escape($_POST['password'])),
			'email' => $db->escape($_POST['email']),
			'fname' => $db->escape($_POST['fname']),
			'lname' => $db->escape($_POST['lname']),
			'created' => 'NOW()',
			'active' => $active,
			'lang' => $lang,
			'confirm_code' => sha1(uniqid(rand(), true))
		);

		$user_id = $db->insert($core->t_fe_users, $data);
		$appsec->writeLog("add [$user_id]: SUCCESS", 'feusers');

		if ($is_frontend) {
			$this->sendRegistrationMail($data);
			$text = str_replace("[EMAIL]", $_POST['email'], getLabel("_LOGIN_REG_MESSAGE"));
			return array('type' => 'success', 'rtype' => 'message', 'data' => $text);
		}
		else
			$admincp->response('success', getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id=$user_id");
	}

	public function update()
	{
		global $db, $core, $admincp, $appsec;

		$user_id = $_POST['user_id'];

		$data = array(
			'username' => $_POST['email'],
			'email' => $_POST['email'],
			'fname' => $_POST['fname'],
			'lname' => $_POST['lname'],
			'active' => isset($_POST['active']) ? $_POST['active'] : 0,
			'lang' => $_POST['lang']
		);
		if (!empty($_POST['password']))
			$data['password'] = sha1($_POST['password']);
		$update = $db->update($core->t_fe_users, $data, "id='{$user_id}'");

		$appsec->writeLog("update [$user_id]: SUCCESS", 'feusers');

		if ($update)
			$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
		else
			$admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Elimina l'utente con l'id passato come parametro
	 */
	public function delete($id)
	{
		global $db, $core, $admincp, $appsec;

		$affected = $db->delete($core->t_fe_users, "id='{$id}'");
		if ($affected) {
			$appsec->writeLog("delete [$id]: SUCCESS", "users");
			$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
		}
		else
			$admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
	}

	public function getUserInfo($data, $type = 'username')
	{
		global $db, $core;

		$data = sanitize($data);
		$data = $db->escape($data);

		if (!$data)
			return false;

		$row = $db->select($core->t_fe_users, 'R', ($type === "username") ? "username='{$data}'" : "id='{$data}'");

		return ($row) ? $row : 0;
	}

	/**
	 * Crea un excel in cui mostra tutti gli utenti
	 */
	public function exportUsers()
	{
		global $core;

		require_once(APP . 'lib/excel.class.php');
		$excel = new Excel();
		$excel->setAlign('center');
		$excel->setAltColor();
		$excel->getNewSheet();
		$excel->setDateTimeCols(array('E'));
		$excel->setSheetTitle(getLabel('_USERS_FE_LIST'));
		$excel->addHeader(getLabel('_USERS_FE_LIST'));

		// $excel->addBodySQL("SELECT username as Username, email as Email, fname as Nome, lname as Cognome, lastlogin as 'Ultimo login', lastip as 'Ultimo ip' FROM {$core->t_fe_users}");
		
		$excel->addBodySQL("SELECT username as Username, email as Email, fname as Nome, lname as Cognome, lastlogin as 'Ultimo login', lastip as 'Ultimo ip' FROM {$core->t_fe_users}");
		$excel->addNameRow(array('Accessi'), $excel->max_column);
		$excel->setAutosize();
		$excel->download(getLabel('_USERS_FE_LIST'));
	}

	// FRONTEND
	/**
	 * Richiede l'avvio della procedura di ripristino della password.
	 * La procedura crea un token di accesso temporaneo e lo invia per e-mail.
	 * L'utente clicca sul link che azzera la password corrente e avvia la procedura di creazione password.
	 * @param string $username: nome utente (e-mail)
	 * @return JSON: messaggio di errore o di successo
	 */
	public function resetPassword($email)
	{
		global $db, $core;

		$db_safe['email'] = $db->escape($email);

		$sql = "SELECT * FROM {$core->t_fe_users} WHERE email='$db_safe[email]' AND active='1' LIMIT 1";
		$userdata = $db->query($sql);
		$success = false;

		if (count($userdata)) {
			$userdata = $userdata[0];
			$scadenza = date("Y-m-d H:i:s", time() + 10800); // 3 ore

			require_once('autologin.class.php');
			$autologin = new Autologin(true);
			$token = $autologin->createToken($userdata['id'], 'recovery', $scadenza);

			$success = $this->sendRecoveryEmail($userdata['id'], $token);
		}

		if ($success) {
			$text = str_replace("[EMAIL]", $email, getLabel("_LOGIN_RESPSW_MSG"));
			return array('type' => 'success', 'rtype' => 'message', 'data' => $text);
		}
		else
			return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_RESPSW_MSGERR"));
	}

	private function sendRegistrationMail($dataUser)
	{
		global $core, $langs;

		require_once('mailer.class.php');
		$mail = new Mailer();
		$subject = getLabel("_LOGIN_REG_SUBJECT");
		$link = getPageUrl(20, $dataUser['lang']) . "?confirm=" . $dataUser['confirm_code'];
		$body = str_replace(array('[NAME]', "[LINK]"), array("{$dataUser['fname']} {$dataUser['lname']}", $link), getLabel("_LOGIN_REG_BODY")) . str_replace("[COMPANY]", $core->company, getLabel("_EMAIL_DISTINCT"));

		$return = $mail->quickMail(array(array('name' => "{$dataUser['fname']} {$dataUser['lname']}", 'email' => $dataUser['email'])), $subject, $body, true);
		$mail->close();
		return $return;
	}

	public function checkConfirmCode($code, $fromfunc = false)
	{
		global $db, $core;

		if (isset($code)) {
			$code = $db->escape($code);
			$check = $db->select($core->t_fe_users, 'S', "confirm_code='{$code}' AND active=0", $fromfunc ? 'id' : 'COUNT(*)');
			return $check;
		} 
		else
			return false;
	}

	public function confirmSubscription($code)
	{
		global $db, $core;

		$check = $this->checkConfirmCode($code, true);
		if (!empty($check))
			return $db->update($core->t_fe_users, array("active" => 1), "id='{$check}'");
		return false;
	}

	/**
	 * Funzione che invia semplicemente la mail per richiedere il recupero dell'account
	 */
	private function sendRecoveryEmail($id, $token)
	{
		global $core, $langs;

		require_once('mailer.class.php');
		$mail = new Mailer();
		$user_info = $this->getUserInfo($id, 'id');

		$subject = getLabel("_LOGIN_RECMAIL_SUBJECT");
		$link = getPageUrl(19, $dataUser['lang']) . "?recover=" . $token;
		$body = str_replace(array('[NAME]', "[LINK]"), array("{$user_info['fname']} {$user_info['lname']}", $link), getLabel("_LOGIN_RECMAIL_BODY")) . str_replace("[COMPANY]", $core->company, getLabel("_EMAIL_DISTINCT"));

		$return = $mail->quickMail(array(array('name' => "{$user_info['fname']} {$user_info['lname']}", 'email' => $user_info['email'])), $subject, $body, true);
		$mail->close();
		return $return;
	}

	/**
	 * Controlla se il token ricevuto nella pagina di frontend è corretto oppure no
	 */
	public function checkToken($token, $fromfunc = false)
	{
		global $db, $core;

		if (isset($token)) {
			$token = $db->escape($token);
			$check = $db->select($core->t_autologin, 'S', "token='{$token}' AND tipo='recovery'", $fromfunc ? 'fk_utente_id' : 'COUNT(*)');
			return $check;
		}
		else
			return false;
	}

	/**
	 * Passaggio 3 del recupero della password, una volta constatato chi è atteerrato sulla pagina, chiedo la password nuova
	 */
	public function retrivePassword()
	{
		global $db, $core;

		$user_id = $this->checkToken($_POST['token'], true);
		$data = array(
			'password' => sha1($_POST['password'])
		);

		if ($db->update($core->t_fe_users, $data, "id=$user_id")) {
			require_once('autologin.class.php');
			$autologin = new Autologin(true);
			$autologin->revokeToken($user_id, null, 'session');
			$autologin->revokeToken($user_id, null, 'recovery');
			return array('type' => 'success', 'rtype' => 'message', 'data' => getLabel("_LOGIN_RET_PSW"));
		}
		else
			return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_RET_PSWERR"));
	}

	/**
	 * Metodo utile per cambiare la mail, la mail viene inviata e viene effettuato il logout automatico
	 */
	public function changeMail()
	{
		global $db, $core;

		if ($db->select($core->t_fe_users, 'S', "email='{$_POST['email']}'", "COUNT(*)"))
			return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGEMAIL_ERRDUP"));
		else {
			$db->update($core->t_fe_users, array("email" => $_POST['email'], "username" => $_POST['email']), "id='{$_SESSION['member']['uid']}'");
			$user_info = $this->getUserInfo($_SESSION['member']['uid'], 'id');
			require_once('mailer.class.php');
			$mail = new Mailer();

			$subject = getLabel("_LOGIN_CNGEMAIL_SUBJECT");
			$body = str_replace(array('[NAME]'), array("{$user_info['fname']} {$user_info['lname']}"), getLabel("_LOGIN_CNGEMAIL_BODY")) . str_replace("[COMPANY]", $core->company, getLabel("_EMAIL_DISTINCT"));
			$return = $mail->quickMail(array(array('name' => "{$user_info['fname']} {$user_info['lname']}", 'email' => $user_info['email'])), $subject, $body, true);
			$mail->close();

			if ($return) {
				require_once('autologin.class.php');
				$autologin = new Autologin(true);
				$autologin->revokeToken($_SESSION['member']['uid'], null, 'session');
				$autologin->revokeToken($_SESSION['member']['uid'], null, 'recovery');
				return array('type' => 'success', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGEMAIL_MSG"));
			}
			else
				return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGEMAIL_ERR"));
		}
	}

	/**
	 * Funzione per cambiare la password, la password viene cambiata e viene poi effettuato il logout
	 */
	public function changePassword()
	{
		global $db, $core;

		$old_psw = sha1($_POST['old_psw']);
		if (!$db->select($core->t_fe_users, 'S', "id='{$_SESSION['member']['uid']}' AND password='{$old_psw}'", "COUNT(*)"))
			return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGPSW_OLD"));
		else {
			if ($_POST['new_psw'] != $_POST['repeat_psw'])
				return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGPSW_RIP"));
			$db->update($core->t_fe_users, array("password" => sha1($_POST['new_psw'])), "id='{$_SESSION['member']['uid']}'");
			$user_info = $this->getUserInfo($_SESSION['member']['uid'], 'id');
			require_once('mailer.class.php');
			$mail = new Mailer();

			$subject = getLabel("_LOGIN_CNGPSW_SUBJECT");
			$body = str_replace(array('[NAME]'), array("{$user_info['fname']} {$user_info['lname']}"), getLabel("_LOGIN_CNGPSW_BODY")) . str_replace("[COMPANY]", $core->company, getLabel("_EMAIL_DISTINCT"));
			$return = $mail->quickMail(array(array('name' => $user_info['fname'] . " " . $user_info['lname'], 'email' => $user_info['email'])), $subject, $body, true);
			$mail->close();

			if ($return) {
				require_once('autologin.class.php');
				$autologin = new Autologin(true);
				$autologin->revokeToken($_SESSION['member']['uid'], null, 'session');
				$autologin->revokeToken($_SESSION['member']['uid'], null, 'recovery');
				return array('type' => 'success', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGPSW_MSG"));
			}
			else
				return array('type' => 'error', 'rtype' => 'message', 'data' => getLabel("_LOGIN_CNGPSW_MSGERR"));
		}
	}

	public function addComment()
	{
		global $db, $core;

		$data = $db->insert($core->t_comments, array('fk_page_id' => $_POST['fk_page_id'], 'comment' => sanitize($_POST['comment']), 'fk_user_id' => !empty($_SESSION['member']['uid']) ? $_SESSION['member']['uid'] : 'null', 'created' => 'NOW()'));
		return array('rtype' => 'data', 'data' => array('result' => $data ? true : false));
	}
}
