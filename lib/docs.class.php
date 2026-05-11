<?php
if (!defined('_VALID_PHP')) {
	die('Direct access to this location is not allowed.');
}

//Load Files Class
require_once(APP . 'lib/files.class.php');
$files = new Files();

class Docs
{
	private $id = null;

	public function __construct($id = null)
	{
		$this->id = $id;
	}

	public function getList($lang = false)
	{

		global $db, $core;

		$retList = array();

		$list = $db->select(
			"{$core->t_docs} d JOIN {$core->t_doc_version} v ON v.fk_doc_id=d.id",
			'A',
			'isManageable=1 ' . (($lang) ? "AND d.lang='{$lang}' " : "") . 'GROUP BY d.id ORDER BY d.title',
			'd.id, d.title, d.lang, v.orig_name, v.created'
		);

		if (is_array($list)) {
			foreach ($list as $l) {
				$retList[$l['id']] = $l;

				$retList[$l['id']]['pages'] = $db->select("{$core->t_doc_links} l JOIN cnt_pages_translations p ON l.fk_table_id='cnt_pages_translations' AND l.fk_record_id=p.id", 'A', "fk_doc_id='{$l['id']}' ORDER BY p.title", 'p.title');
				$retList[$l['id']]['news'] = $db->select("{$core->t_doc_links} l JOIN nws_translations n ON l.fk_table_id='nws_translations' AND l.fk_record_id=n.id", 'A', "fk_doc_id='{$l['id']}' ORDER BY n.title", 'n.title');
				$retList[$l['id']]['events'] = $db->select("{$core->t_doc_links} l JOIN events_translations e ON l.fk_table_id='events_translations' AND l.fk_record_id=e.id",  'A', "fk_doc_id='{$l['id']}' ORDER BY e.title", 'e.title');
			}
		}

		return $retList;
	}

	public function getDocData($id)
	{

		global $db, $core;

		$this->id = $id;

		$data = $db->select($core->t_docs, 'R', "id={$this->id}");
		$data['versions'] = $db->select($core->t_doc_version, 'A', "fk_doc_id={$this->id}");

		return $data;
	}

	public function validate()
	{
		global $admincp, $db, $core;

		if ($_POST['title'] === '') {
			$admincp->msgs['title'] = getLabel('_REQUIRED_FIELD');
		}

		switch ($_POST['args'][0]) {
			case 'add':
				$check = $db->select($core->t_docs, 'S', "title='{$_POST['title']}' AND lang='{$_POST['lang']}'", 'id');
				if ($check > 0) {
					$admincp->msgs['title'] = getLabel('_INVALID_FIELD');
				}
				if (!isset($_POST['lang'])) {
					$admincp->msgs['lang'] = getLabel('_REQUIRED_FIELD');
				}

				if(empty($_FILES['file']['name'])){
					$admincp->msgs['file'] = getLabel('_REQUIRED_FIELD');
				}
				break;
			case 'update':
				$check = $db->select($core->t_docs, 'S', "title='{$_POST['title']}' AND lang='{$_POST['lang']}' AND id<>{$_POST['id']}", 'id');
				if ($check > 0) {
					$admincp->msgs['title'] = getLabel('_INVALID_FIELD');
				}
				break;
		}

		$admincp->msgStatus();
	}

	public function add($from_action = false)
	{

		global $admincp, $db, $appsec, $core;

		$is_manageable = $from_action ? isset($_POST['library']) : 1;

		$docData = array(
			'lang' => sanitize($_POST['lang']),
			'title' => sanitize($_POST['title']),
			'isManageable' => $is_manageable,
			'active' => 1
		);

		$this->id = $db->insert($core->t_docs, $docData);

		$version = $this->addVersion(false);
		if ($version) {
			if ($from_action)
				return $this->id;
			else {
				$appsec->writeLog("add [id]={$this->id}: SUCCESS", "doc_docs");
				$admincp->response(true, getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$this->id}");
			}
		}
	}

	public function update()
	{
		global $admincp, $db, $appsec, $core;

		$this->id = sanitize($_POST['id']);

		$docData = array(
			'lang' => sanitize($_POST['lang']),
			'title' => sanitize($_POST['title'])
		);

		$db->update($core->t_docs, $docData, "id={$this->id}");

		if (!empty($_FILES['file'])) {
			$version = $this->addVersion(false);
		}

		$appsec->writeLog("update [id]={$this->id}: SUCCESS", "doc_docs");
		$admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$this->id}");
	}

	public function delete($from_action = false)
	{

		global $admincp, $db, $appsec, $core;

		$this->id = sanitize($_POST['id']);

		//Controllo se è presente il file in qualche link
		$check = intval($db->select($core->t_doc_links, 'S', "fk_doc_id={$this->id}", 'count(id)'));

		if ($check > 0) {
			if (!$from_action)
				$admincp->response('error', getLabel('_DOCS_DELETE_LINK_ERROR'), null, false);
			return false;
		}

		//Cerco ed elimino le versioni
		$versions = $db->select($core->t_doc_version, 'A', "fk_doc_id={$this->id}", 'id');
		foreach ($versions as $v) {
			$this->deleteVersion(false, $v['id']);
		}

		//Elimino il file
		$db->delete($core->t_docs, "id={$this->id}");

		$appsec->writeLog("delete [id]={$this->id}: SUCCESS", "doc_docs");
		if ($from_action)
			return true;
		else
			$admincp->response(true, getLabel('_ACTION_DELETE_SUCCESS'), null, true);
	}

	private function addVersion($frontend = true)
	{

		global $admincp, $db, $appsec, $core, $files, $user;

		$file = $files->uploadFile($_FILES['file'], 'documentiSito');
		if (!$file['error']) {
			//Disattivo tutte le versioni del file
			$db->update($core->t_doc_version, array('active' => 0), "fk_doc_id={$this->id}");

			$fileData = array(
				'fk_doc_id' => $this->id,
				'orig_name' => $file['originalname'],
				'file_name' => $file['filename'],
				'path' => 'documentiSito',
				'type' => $file['type'],
				'size' => $file['size'],
				'created' => date('Y-m-d H:i:s'),
				'createdby' => $user->uid,
				'active' => 1
			);

			$id = $db->insert($core->t_doc_version, $fileData);

			$appsec->writeLog("add [id]=$id: SUCCESS", "doc_versions");

			if ($frontend) {
				$admincp->response(true, getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$this->id}");
			} else {
				return true;
			}
		}

		return false;
	}

	public function toggleActive()
	{
		global $admincp, $db, $core;

		$this->id = $db->select($core->t_doc_version, 'S', "id={$_POST['id']}", 'fk_doc_id');

		//Disattivo tutte le altre versioni
		$db->update($core->t_doc_version, array('active' => 0), "fk_doc_id={$this->id}");
		$db->update($core->t_doc_version, array('active' => 1), "id={$_POST['id']}");

		$admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$this->id}");
	}

	public function download($version = false)
	{

		global $db, $core, $langs;

		if ($version !== false) {
			$title = 'v.orig_name';
			$where = "v.id={$version}";
		} else {
			$title = 'v.orig_name';
			$where = "v.fk_doc_id={$this->id} and v.active=1";
		}

		$file = $db->select("{$core->t_docs} d JOIN {$core->t_doc_version} v ON v.fk_doc_id=d.id", 'R', $where, 'v.orig_name, v.path, v.file_name, v.type');

		if ($file) {

			$file_path = UPLOADPATH . '/' . $file['path'] . '/' . $file['file_name'];

			if (file_exists($file_path)) {

				if ($file['type'] == 'application/pdf') {
					//echo "<head><title>{$file['orig_name']}</title></head>";
					header("Content-Type: $file[type]");
					header("Content-disposition: inline; filename=\"$file[orig_name]\"");
					header('Content-Transfer-Encoding: binary');
					header('Content-Length: ' . filesize($file_path));
					@readfile($file_path);

				} else {
					header("Pragma: public");
					header("Expires: 0");
					header("Pragma: no-cache");
					header("Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0");

					if (!isset($_GET['notdispose'])) {
						header("Content-disposition: attachment; filename=\"$file[orig_name]\"");		// Forza il download del file specificando un nome
					}

					header("Content-Type: $file[type]");
					header("Content-Transfer-Encoding: binary");
					header('Content-Length: ' . filesize($file_path));
					ob_clean();
					flush();
					ob_end_flush();
					@readfile($file_path);

					//incremento Download

					$db->update($core->t_docs, array('download' => 'download+1'), "id={$this->id}");
				}
			} else {
				redirect_to(getPageUrl(2));
			}
		}
	}

	public function deleteVersion($frontend = true, $id = null)
	{
		global $admincp, $db, $core;

		if (is_null($id)) {
			$id = sanitize($_POST['id']);
		}

		$file = $db->select($core->t_doc_version, 'R', "id={$id}");

		$filepath = UPLOADPATH . $file['path'] . '/' . $file['file_name'];

		if (file_exists($filepath)) {
			unlink($filepath);
		}

		$db->delete($core->t_doc_version, "id={$id}");

		if ($frontend) {
			$admincp->response(true, getLabel('_ACTION_DELETE_SUCCESS'));
		}
		return true;
	}
}
