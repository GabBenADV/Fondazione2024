<?php
/**
 * AdminCP Configuration Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class AdmincpConf
{
	private $permissions = 'be_permissions';

	public function validate($action)
	{
		global $admincp;

		switch ($action) {
			case 'updateAdmicpConfig':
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
				// if (empty($_POST['seqno']))
				// 	$admincp->msgs['seqno'] = getLabel('_REQUIRED_FIELD');
				// if (empty($_POST['father']))
				// 	$admincp->msgs['father'] = getLabel('_REQUIRED_FIELD');
				// if (empty($_POST['label']))
				// 	$admincp->msgs['label'] = getLabel('_REQUIRED_FIELD');
				break;
		}
		$admincp->msgStatus();
	}

	/**
	 * Salva le impostazioni dell'admincp
	 */
	public function updateAdmicpConfig()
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
	 * Modifica per gestione permessi Admincp
	 */
	public function getAdmincpMenus()
	{
		global $db, $core;

		$macros = $db->select("{$core->t_be_menus} tm", "A", "parent_id IS NULL ORDER by seqno ASC", "tm.local_const, tm.id");
		$out = array();
		foreach ($macros as $m) {
			$out[getLabel($m['local_const'])] = array();
			$sub = $db->select("{$core->t_permissions} tp JOIN {$core->t_be_menus} tm ON tp.fk_menu_id= tm.id", "A", "parent_id='{$m['id']}' AND tp.is_menu=1 ORDER by seqno ASC, sorting DESC", "tp.local_const, tm.id");
			if ($sub != 0)
				foreach ($sub as $s)
					$out[getLabel($m['local_const'])][$s['id']] = getLabel($s['local_const']);
		}
		return $out;
	}

	public function getAdmincpMenusParent()
	{
		global $db, $core;

		$macros = $db->select("{$core->t_be_menus} tm", "A", "parent_id IS NULL ORDER by seqno ASC", "tm.local_const, tm.id");
		$out = array();
		foreach ($macros as $m) {
			$out[getLabel($m['local_const'])] = array();
			$out[getLabel($m['local_const'])]['id'] = $m['id'];
			$sub = $db->select("{$core->t_permissions} tp JOIN {$core->t_be_menus} tm ON tp.fk_menu_id= tm.id", "A", "parent_id='{$m['id']}' AND tp.is_menu=1 ORDER by seqno ASC, sorting DESC", "tp.local_const, tm.id");
			if ($sub != 0)
				foreach ($sub as $s)
					$out[getLabel($m['local_const'])][$s['id']] = getLabel($s['local_const']);
		}
		return $out;
	}

	public function getItemMenuData($id)
	{
		global $db, $core;
		$data['permission'] = $db->select($core->t_permissions, "A", "fk_menu_id='$id' ORDER BY sorting ASC", "*");
		$data['menu'] = $db->select($core->t_be_menus, "R", "id='$id'", "active, id, seqno, parent_id");
		return $data;
	}
	public function getAdmincpMenusFather()
	{
		global $db, $core;
		return getIndexedArray($db->select("{$core->t_be_menus} tm", "A", "parent_id IS NULL ORDER by seqno ASC", "tm.local_const, tm.id"), 'id', 'local_const', true);
	}

	public function getAdmincpMenusFatherAll()
	{
		global $db, $core;
		return $db->select("{$core->t_be_menus} tm", "A", "parent_id IS NULL ORDER by seqno ASC", "*");
	}

	public function sortMenuItems()
    {
        global $db, $core, $admincp;

        $i = 0;
        foreach ($_POST['list'] as $k => $v) {
			if(!is_null($v)) {
				$i++;
				$data = array(
					'parent_id' => intval($v),
					'sorting' => intval($i)
				);
				$res = $db->update($core->t_menus, $data, "id='{$k}'");
			} 
        }

        $admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'));
    }

	public function processFatherMenu()
	{
		global $db, $core, $admincp;
		$menu_id = isset($_POST['menu_id']) ? intval($_POST['menu_id']) : false;
		$seqno = $db->select($core->t_be_menus,'A',"parent_id IS NULL","seqno");
		$max = max($seqno);

		$new_father = isset($_POST['labels']) ? $_POST['labels'] : null;
		unset($_POST['label']);

		if (!empty($new_father)) {
			$data = array(
				'local_const' => $new_father,
				'parent_id' => 'null',
				'seqno' => intval($max['seqno']) + 1,
				'icon' => $_POST['icon'],
				'active' => empty($_POST['active']) ? 0 : 1
			);
			$menu_id = $db->insert($core->t_be_menus, $data);
		}
		$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'), "index.php?do=admincp-config&action=addFather&menu_id={$menu_id}");
	}

	public function processMenu()
	{
		global $db, $appsec, $admincp, $core;
		$menu_id = isset($_POST['menu_id']) ? intval($_POST['menu_id']) : false;
		if($menu_id)
			$is_father = $menu_id === intval($_POST['father']) ? true : false;
		if($is_father)
			$menu_id = false;
		$data = array(
			'seqno' => intval($_POST['seqno']),
			'parent_id' => intval($_POST['father']),
			'active' => empty($_POST['active']) ? 0 : 1,
			'icon' => 'null'
		);
		if ($menu_id) {
			$db->update($core->t_be_menus, $data, "id='{$menu_id}'");
			$appsec->writeLog("processMenu: UPDATE [id]=$menu_id: SUCCESS", "admincpconf");
		}
		else {
			$menu_id = $db->insert($core->t_be_menus, $data);
			$appsec->writeLog("processMenu: ADD [id]=$menu_id: SUCCESS", "admincpconf");
		}
	
		// salvo i permessi
		$new_perm = isset($_POST['label']['new']) ? $_POST['label']['new'] : null;
		unset($_POST['label']['new']);

		$ids = array();
		if (!empty($_POST['label']))
			foreach ($_POST['label'] as $key => $lbl) {
				$ids[] = $key;
				$data = array(
					'local_const' => $lbl,
					'do' => $_POST['do'][$key],
					'module' => !empty($_POST['module'][$key]) ? $_POST['module'][$key] : '',
					'is_menu' => !empty($_POST['is_menu'][$key]) ? $_POST['is_menu'][$key] : 0,
					'sorting' => $_POST['sorting'][$key]
				);
				$db->update($core->t_permissions, $data, "id='{$key}'");
			}
		if(!empty($ids)) {
			$ids = implode(",", $ids);
			$db->delete($core->t_permissions, "id NOT IN ($ids) AND fk_menu_id='{$menu_id}'");
		}
	
		if (!empty($new_perm))
			foreach ($new_perm as $key => $lbl) {
				$data = array(
					'local_const' => $lbl,
					'do' => $_POST['do']['new'][$key],
					'module' => !empty($_POST['module']['new'][$key]) ? $_POST['module']['new'][$key] : '',
					'is_menu' => !empty($_POST['is_menu']['new'][$key]) ? $_POST['is_menu']['new'][$key] : 0,
					'sorting' => $_POST['sorting']['new'][$key],
					'fk_menu_id' => $menu_id
				);
				$db->insert($core->t_permissions, $data);
			}
		$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'), "index.php?do=admincp-config&action=managePermission&menu_id={$menu_id}");
	}
}
