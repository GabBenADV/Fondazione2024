<?php
/**
 * AdminCP Configuration Class
 */


if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');


class AdmincpConf
{
	/**
	 * Valida i dati passati tramite POST
	 *
	 * @param $action Azione di AminCP
	 */
	public function validate($action)
	{
		global $admincp;

		switch ($action) {
			case 'updateAdmiCPConfig':
				if (empty($_POST['lang']))
					$admincp->msgs['lang'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['perpage']))
					$admincp->msgs['perpage'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['attempt']))
					$admincp->msgs['attempt'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['flood']))
					$admincp->msgs['flood'] = getLabel('_REQUIRED_FIELD');
				break;
			case 'processMenu':
				if (empty($_POST['do']))
					$admincp->msgs['do'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['sorting']))
					$admincp->msgs['sorting'] = getLabel('_REQUIRED_FIELD');
				break;
			case 'processParentMenu':
				if (empty($_POST['icon']))
					$admincp->msgs['icon'] = getLabel('_REQUIRED_FIELD');
				break;
		}
		$admincp->msgStatus();
	}

	/**
	 * Salva la configurazione di AdminCP
	 */
	public function updateAdmiCPConfig()
	{
		global $db, $core, $admincp, $appsec;

		$data = array(
			'lang' => sanitize($_POST['lang']),
			'perpage' => intval($_POST['perpage']),
			'flood' => intval($_POST['flood']),
			'attempt' => intval($_POST['attempt']),
			'smtp_server' => isset($_POST['smtp_server']) ? 1 : 0,
			'smtp_host' => $_POST['smtp_host'],
			'smtp_username' => $_POST['smtp_username'],
			'smtp_password' => $_POST['smtp_password'],
			'smtp_auth' => isset($_POST['smtp_auth']) ? 1 : 0,
			'smtp_secure_protocol' => $_POST['smtp_secure_protocol'],
			'smtp_port' => $_POST['smtp_port'],
		);

		$update = $db->update($core->t_be_settings, $data);
		$appsec->writeLog("updateAdmicpConfig: SUCCESS", 'core');

		$admincp->admincp_language = sanitize($_POST['lang']);

		$core->getAdmincpSettings();

		if (!empty($update))
			$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
		else
			$admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
	}


	/**
	 * Restituisce una lista ordinata di tutti i Menù di AdminCP
	 */
	public function getAdminCPMenus()
	{
		global $db, $core;

		$macros = $db->select("{$core->t_menus_new}", "A", "parent_id IS NULL ORDER BY sorting ASC", "id, local_const");
		$out = array();
		foreach ($macros as $m) {
			$out[getLabel($m['local_const'])] = array();
			$out[getLabel($m['local_const'])]['id'] = $m['id'];
			$sub = $db->select("{$core->t_menus_new}", "A", "parent_id = {$m['id']} ORDER BY sorting ASC", "id, local_const");
			if ($sub != 0)
				foreach ($sub as $s)
					$out[getLabel($m['local_const'])][$s['id']] = getLabel($s['local_const']);
		}
		return $out;
	}


	/**
	 * Restituisce una lista ordinata dei Menù Genitore di AmdinCP
	 */
	public function getAdminCPParentMenus()
	{
		global $db, $core;
		return getIndexedArray($db->select("{$core->t_menus_new} tm", "A", "parent_id IS NULL ORDER by sorting ASC", "tm.local_const, tm.id"), 'id', 'local_const', true);
	}

	/**
	 * Restituisce le informazioni relative a un Menù di AdminCP passato come parametro
	 *
	 * @param $id ID del Menù di AdminCP
	 */
	public function getAdminCPMenuData($id)
	{
		global $db, $core;
		$data['menu'] = $db->select($core->t_menus_new, "R", "id='$id'", "*");
		$data['modules'] = $db->select($core->t_menus_new, "A", "do='{$data['menu']['do']}' ORDER BY sorting ASC", "*");
		return $data;
	}


	/**
	 * Aggiunge o modifica un Menù di AdminCP in base ai parametri passati in POST
	 */
	public function processMenu() {
		global $db, $core, $appsec, $admincp;

		$menu_id = isset($_POST['menu_id']) ? intval($_POST['menu_id']) : false;

		if($menu_id) 
			$is_parent = $menu_id === intval($_POST['parent']) ? true : false;
		
		if($is_parent) 
			$menu_id = false;

		$data = array(
			'local_const' 	=> $_POST['label'],
			'parent_id' 	=> intval($_POST['parent']),
			'do'			=> $_POST['do'],
			'module'		=> !empty($_POST['module']) ? $_POST['module'] : 'null',
			'sorting' 		=> intval($_POST['sorting']),
			'is_menu' 		=> empty($_POST['is_menu']) ? 0 : 1,
			'active' 		=> empty($_POST['active']) ? 0 : 1
		);

		if ($menu_id) {
			$db->update($core->t_menus_new, $data, "id = {$menu_id}");
			$appsec->writeLog("processMenu: UPDATE [id] = {$menu_id}: SUCCESS", "admincpconf");
			$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'), "index.php?do=admincp-config&action=manageMenus&menu_id={$menu_id}");
		}
		else {
			$menu_id = $db->insert($core->t_menus_new, $data);
			$appsec->writeLog("processMenu: ADD [id] = {$menu_id}: SUCCESS", "admincpconf");
			$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do=admincp-config&action=manageMenus&menu_id={$menu_id}");
		}
	}


	/**
	 * Aggiunge un Menù Genitore di AdminCP in base ai parametri passati in POST
	 */
	public function processParentMenu()
	{
		global $db, $core, $admincp;

		$sorting = $db->select($core->t_menus_new, 'A', "parent_id IS NULL", "sorting");
		$max = max($sorting);

		$label = isset($_POST['label']) ? $_POST['label'] : null;
		unset($_POST['label']);
		if (!empty($label)) {
			$data = array(
				'local_const' 	=> $label,
				'parent_id' 	=> 'null',
				'do' 			=> 'null',
				'module'	 	=> 'null',
				'sorting' 		=> intval($max['sorting']) + 1,
				'icon' 			=> $_POST['icon'],
				'active' 		=> empty($_POST['active']) ? 0 : 1
			);
			$db->insert($core->t_menus_new, $data);
		}

		$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do=admincp-config&action=manageMenus");
	}

}