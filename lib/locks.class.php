<?php
/**
 * AdminCP Locks Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Locks
{
	public function getAll()
	{
		global $db, $core;
		return $db->select($core->t_locks, 'A', "1=1 ORDER BY id ASC");
	}

	public function delete($id)
	{
		global $db, $appsec, $admincp, $core;

		$affected = $db->delete($core->t_locks, "id='{$id}'");
		if ($affected) {
			$appsec->writeLog("delete [$id]: SUCCESS", "locks");
			$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
		}
		else
			$admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Elimina i blocchi applicativi scaduti
	 */
	function purgeExpiredLocks()
	{
		global $db, $core;
		$now = time();
		return $db->delete($core->t_locks, "expiration_time <= '{$now}'");
	}

	/**
	 * Elimina i blocchi applicativi relativi all'utente selezionato
	 */
	function purgeUserLocks()
	{
		global $db, $core, $user;
		return $db->delete($core->t_locks, "fk_user_id ='{$user->uid}'");
	}

	/**
	 * Controlla se un record o una tabella è utilizzata da un altro utente, se sì ritorno falso, altrimenti blocco la tabella/record
	 * 
	 * @param table_name: nome tabella da bloccare
	 * @param record_id: identificatore della tabella da modificare
	 */
	function lockRecord($table_name, $record_id = null)
	{
		global $db, $core, $user;
		$time_expires = time() + 3600;
		$lock = $db->select($core->t_locks, 'R', "fk_table_id='{$table_name}' AND fk_user_id !='{$user->uid}'" . ((!is_null($record_id)) ?  " AND fk_record_id = '{$record_id}'" : ""), 'id, fk_user_id');

		if (empty($lock)) {
			$this->purgeUserLocks();
			$data = array(
				'fk_user_id' => $user->uid,
				'fk_table_id' => $table_name,
				'fk_record_id' => is_null($record_id) ? '' : $record_id,
				'expiration_time' => $time_expires
			);
			
			return array('allow' => (bool) ($db->insert($core->t_locks, $data)));
		} 
		else {
			$value = $db->select($core->t_be_users, 'R', "id='{$lock['fk_user_id']}'", "CONCAT(fname, ' ', lname)as name");
			return array('allow' => false, 'name' => $value['name']);
		}
	}
}
