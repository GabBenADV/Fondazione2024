<?php
/**
 * AdminCP Popups Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Popups
{

	public function getAll($lang = false)
	{
		global $db, $core;
		$query = ($lang) ? "lang='{$lang}'" : "1 AND 1";
		$popups = $db->select("{$core->t_popups} p JOIN {$core->t_popups_t} t ON t.id=p.fk_type_id", "A", $query, "p.*, t.type");
		return $popups;
	}

	public function getTypes()
	{
		global $db, $core;
		return getIndexedArray($db->select($core->t_popups_t), 'id', 'type', true);
	}

	public function validate($action)
	{
		global $admincp;

		if (empty($_POST['title']))
			$admincp->msgs['title'] = getLabel('_REQUIRED_FIELD');
		if ($_POST['fk_type_id'] === '1' && empty($_POST['body']))
			$admincp->msgs['body'] = getLabel('_REQUIRED_FIELD');
		if ($_POST['fk_type_id'] === '2' && empty($_POST['image']))
			$admincp->msgs['image-image'] = getLabel('_REQUIRED_FIELD');
		if (!empty($_POST['date_published']) && !empty($_POST['date_expire']))
			if (convertDate($_POST['date_published'], false) >= convertDate($_POST['date_expire'], false)) {
				$admincp->msgs['date_published'] = getLabel('_INVALID_FIELD');
				$admincp->msgs['date_expire'] = getLabel('_INVALID_FIELD');
			}

		$admincp->msgStatus();
	}

	public function add()
	{
		global $db, $core, $admincp, $appsec;

		require_once('files.class.php');
		$docs = new Files();

		$image = ($_POST['fk_type_id'] === '2') ? $docs->saveImg($_POST['image'], 'base64', 'popups') : '';

		$data = array(
			"title" => $_POST['title'],
			"lang" => $_POST['lang'],
			"fk_type_id" => $_POST['fk_type_id'],
			"body" => ($_POST['body'] != '') ? $_POST['body'] : '',
			'date_published' => !empty($_POST['date_published']) ? convertDate($_POST['date_published'], false) : 'null',
			'date_expire' => !empty($_POST['date_expire']) ? convertDate($_POST['date_expire'], false) : 'null',
			'active' => isset($_POST['active']) ? 1 : 0,
			'image' => is_array($image) ? (!$image['error'] ? $image['filename'] : "") : ''
		);

		$id = $db->insert($core->t_popups, $data);

		$appsec->writeLog("add [id]=$id: SUCCESS", "popups");

		$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$id}");
	}

	public function update()
	{
		global $db, $core, $admincp, $appsec;

		$pop_id = sanitize($_POST['id']);

		if ($_POST['fk_type_id'] === '2') {
			require_once('files.class.php');
			$docs = new Files();
			$image = $db->select($core->t_popups, 'S', "id='{$pop_id}'", "image");
			$image = $docs->saveImg($_POST['image'], 'base64', 'popups', !empty($image) ? $image : null);
		} 
		else
			$image = '';

		$data = array(
			"title" => $_POST['title'],
			"lang" => $_POST['lang'],
			"fk_type_id" => $_POST['fk_type_id'],
			"body" => ($_POST['body'] != '') ? $_POST['body'] : '',
			'date_published' => !empty($_POST['date_published']) ? convertDate($_POST['date_published'], false) : 'null',
			'date_expire' => !empty($_POST['date_expire']) ? convertDate($_POST['date_expire'], false) : 'null',
			'active' => isset($_POST['active']) ? 1 : 0,
			'image' => is_array($image) ? (!$image['error'] ? $image['filename'] : "") : ''
		);

		$db->update($core->t_popups, $data, "id='$pop_id'");

		$appsec->writeLog("update [id]=$id: SUCCESS", "popups");
		$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'));
	}

	public function getPages($id)
	{
		global $db, $core;
		$lang = $db->select($core->t_popups, 'S', "id='{$id}'", "lang");
		return getIndexedArray($db->select("cnt_pages_translations", 'A', "lang='{$lang}'", "fk_page_id, title"), 'fk_page_id', 'title');
	}

	public function getData($id)
	{
		global $db, $core;
		return $db->select($core->t_popups, 'R', "id='{$id}'");
	}

	public function getLinks($id)
	{
		global $db, $core;
		$lang = $db->select($core->t_popups, 'S', "id='{$id}'", "lang");
		return $db->select("{$core->t_popups_l} p JOIN cnt_pages_translations cpt ON p.fk_record_id=cpt.fk_page_id", 'A', "fk_popup_id='{$id}' AND fk_table_id='page' AND cpt.lang='{$lang}'", "p.id as id, title");
	}

	public function deleteLink($id)
	{
		global $db, $appsec, $admincp, $core;
		$db->delete($core->t_popups_l, "id=$id");
		$appsec->writeLog("deleteLink [$id]: SUCCESS", "popups");
		$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'), "index.php?do={$admincp->do}&action=link&id={$id}");
	}

	public function addLink($id, $page)
	{
		global $db, $core, $admincp, $appsec;

		$data = array(
			'fk_popup_id' => $id,
			'fk_record_id' => $page,
			'fk_table_id' => 'page'
		);
		$check = $db->insert($core->t_popups_l, $data);

		if ($check) {
			$appsec->writeLog("addLink [$id]: SUCCESS", "popups");
			$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=link&id={$id}");
		}
	}

	public function delete($id)
	{
		global $db, $core, $admincp, $appsec;

		$check = $db->select($core->t_popups_l, 'S', "fk_popup_id=$id", "count(*)");

		if ($check > 0) {
			$admincp->response("error", getLabel('_ACTION_DELETE_ERROR'), "index.php?do={$admincp->do}");
		} 
		else {
			require_once('files.class.php');
			$docs = new Files();

			$image = $db->select($core->t_popups, "S", "id='{$id}'", "image");
			if (!empty($image))
				$docs->deleteFile($image, 'popups');

			$db->delete($core->t_popups, "id=$id");

			$appsec->writeLog("delete [$id]: SUCCESS", "popups");
			$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'), "index.php?do={$admincp->do}");
		}
	}

	public function getFEPopup($id, $type)
	{
		global $db, $core, $langs;
		return $db->select("{$core->t_popups} t JOIN {$core->t_popups_l} pt ON pt.fk_popup_id=t.id JOIN {$core->t_popups_t} tt ON tt.id= t.fk_type_id", 'R', "fk_record_id={$id} AND fk_table_id='{$type}' AND active=1 AND (date_expire >= NOW() OR date_expire IS NULL) AND t.lang='{$langs->frontend_lang}'");
	}

}
