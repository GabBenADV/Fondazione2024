<?php
/**
 * AdminCP Security Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Security
{
	public $ip;
	private $counter;
	private $wait;

	/**
	 * Security::__construct()
	 *
	 * @param integer $attempt
	 * @param integer $wait
	 * @return
	 */
	function __construct($attempt = 3, $wait = 180)
	{
		$this->setPars($attempt - 1, $wait);
		$this->ip = $this->getip();
	}

	/**
	 * Security::getip()
	 *
	 * @return
	 */
	public function getIp()
	{
		$ipaddress = '';
		if (isset($_SERVER['HTTP_CLIENT_IP']))
			$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		elseif (isset($_SERVER['HTTP_X_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		elseif (isset($_SERVER['HTTP_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		elseif (isset($_SERVER['HTTP_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_FORWARDED'];
		elseif (isset($_SERVER['REMOTE_ADDR']))
			$ipaddress = $_SERVER['REMOTE_ADDR'];
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}

	/**
	 * Security::setPars()
	 *
	 * @param mixed $counter
	 * @param mixed $wait
	 * @return
	 */
	private function setPars($counter, $wait)
	{
		$this->counter = $counter;
		$this->wait = $wait;
	}

	/**
	 * Security::loginAgain()
	 *
	 * @param mixed $remain
	 * @return
	 */
	public function loginAgain(&$remain)
	{
		$remain = 0;
		$time = $this->getTime();
		$var = $this->getRecord($this->ip, 'login_error');
		if (!$var)
			return true;
		if ($var['failed'] < $this->counter)
			return true;
		if (($time - $var['failed_last']) > $this->wait) {
			$this->setAfterBrutal($this->ip);
			return true;
		}
		$remain = $this->wait - ($time - $var['failed_last']);

		return false;
	}

	/**
	 * Security::setFailedLogin()
	 *
	 * @return
	 */
	public function setFailedLogin()
	{
		return $this->setRecord($this->ip, $this->getTime());
	}

	/**
	 * Security::getTime()
	 *
	 * @return
	 */
	private function getTime()
	{
		return time();
	}

	/**
	 * Security::getRecord()
	 *
	 * @param ip: ip della persona
	 * @param type 'login' e 'login_error'
	 */
	private function getRecord($ip, $type = 'login')
	{
		global $db, $core;

		$row = $db->select($core->t_be_logs, 'R', "ip='{$ip}' AND type='{$type}'");

		return ($row) ? $row : false;
	}

	/**
	 * Security::setRecord()
	 *
	 * @param mixed $ip
	 * @param mixed $failed
	 * @param mixed $failed_last
	 * @return
	 */
	private function setRecord($ip, $failed_last)
	{
		global $db, $core;

		$ip = $db->escape($ip);

		if ($row = $this->getRecord($ip, 'login_error')) {
			$data = array(
				'failed' => "&_INC(1)",
				'failed_last' => $failed_last
			);

			$db->update($core->t_be_logs, $data, "id='{$row['id']}'");
		}
		else {
			$data = array(
				'ip' => $ip,
				'type' => "login_error",
				'failed' => 1,
				'failed_last' => $failed_last,
				'importance' => "yes",
				'user_id' => "Guest",
				'created' => "NOW()",
				'message' => "Possible brute force attack"
			);
			$db->insert($core->t_be_logs, $data);
		}
		$row = $this->getRecord($ip, 'login_error');
		return $this->counter - $row['failed'] + 1;
	}

	public function writeLog($message, $type = '', $imp = 'no')
	{
		global $db, $core, $user;

		if (empty($type))
			$type = 'system';

		$username = null;
		if (is_object($user) && isset($user->username))
			$username = $user->username;

		$data = array(
			'user_id' => $username,
			'ip' => $this->ip,
			'created' => 'NOW()',
			'type' => $type,
			'message' => $message,
			'importance' => trim($imp)
		);

		$db->insert($core->t_be_logs, $data);
	}

	public function writeFrontend($action, $table = '', $record = '')
	{
		global $db, $core;

		$data = array(
			'fk_user_id' => isset($_SESSION['member']['uid']) ?  $_SESSION['member']['uid'] : 'null',
			'action' => $action,
			'fk_table_id' => $table,
			'fk_record_id' => $record,
			'date' => date('Y-m-d H:i:s'),
			'ip_address' => $this->getIp()
		);

		$db->insert($core->t_fe_logs, $data);
	}

	public function setAfterBrutal($ip)
	{
		global $db, $core;
		$db->update($core->t_be_logs, array('type' => 'login_after_error'), "ip='{$db->escape($ip)}' AND type = 'login_error'");
	}

	# RELATIVI ALLA VIEW
	public function getAll()
	{
		global $db, $core;
		return $db->select($core->t_be_logs);
	}

	/**
	 * Svuota la tabella dei log
	 */
	public function delete()
	{
		global $db, $core, $admincp;

		$db->query("TRUNCATE TABLE {$core->t_be_logs}");
		$db->resetCounter($core->t_be_logs);
		$this->writeLog('LOG_MSG_EMPTY', 'logs');
		$admincp->response("success", "Tabella svuotata", "index.php?do=logs");
	}

	/**
	 * Esporta la tabella dei log in un file excel
	 */
	public function exportLog()
	{
		global $db;

		require_once('excel.class.php');
		$excel = new Excel();
		$sql = "SELECT created as Data, user_id as Utente, ip as IP, type as Tipo, message as Messaggio FROM {$core->t_be_logs}";
		$data = array();
		$data['Log'] =  array('sql' => $sql, 'head' => "Log di sistema", 'altcolor' => false);
		$excel->quickXLS("Log", $data, true);
	}
}
