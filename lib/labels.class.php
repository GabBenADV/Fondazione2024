<?php

/**
 * Labels Class
 */

if (!defined("_VALID_PHP"))
	die('Direct access to this location is not allowed.');

class Labels
{

	public $id;

	/**
	 * Labels::getAll()
	 *
	 * @return
	 */
	public function getAll($type)
	{
		global $core, $db;

		return $db->select($core->t_lbl, "A", "type='{$type}'");
	}

	public function getLabel($id)
	{
		global $core, $db;

		return $db->select($core->t_lbl, 'R', "id={$id}");
	}

	public function getTranslations($id)
	{
		global $core, $db;

		$trList = $db->select($core->t_lbl_t, 'A', "fk_label_id={$id}");
		return getIndexedArray($trList, 'lang', 'translation');
	}

	/*public function getTranslation($label, $lang)
	{
		global $core, $db;
		$typesCheck = (defined("_FRONTEND")) ? "ORDER BY FIELD(type,'FRONTEND') DESC" : "ORDER BY FIELD(type,'ADMINCP') DESC";
		$prova = $db->select("{$core->t_lbl_t} t JOIN {$core->t_lbl} l ON t.fk_label_id=l.id", 'S', "l.label='{$label}' AND t.lang='{$lang}' $typesCheck", 't.translation');
		var_dump($typesCheck);
		return $prova;
	}*/

	public function getTranslation($label, $lang)
	{
		global $db, $core;
		return $db->select("{$core->t_lbl_t} t JOIN {$core->t_lbl} l ON t.fk_label_id=l.id", 'S', "l.label='{$label}' AND t.lang='{$lang}'", 't.translation');
	}

	public function validate($action)
	{
		global $core, $admincp, $db, $core;

		if ($action === "import") {
			if ($_FILES['imported']['name'] === '') {
				$admincp->msgs['imported'] = getLabel('_REQUIRED_FIELD');
			}
		} else {

			if ($_POST['label'] === '') {
				$admincp->msgs['label'] = getLabel('_REQUIRED_FIELD');
			}
		}
		$admincp->msgStatus();
	}

	/**
	 * Labels::update()
	 *
	 * @return
	 */
	public function update()
	{

		global $core, $db, $appsec, $admincp;

		$label_id = sanitize($_POST['id']);

		//Dati generali
		$main_data = array(
			'label' => sanitize($_POST['label']),
			'description' => sanitize($_POST['description']),
			'type' => sanitize($_POST['type'])
		);

		$db->update($core->t_lbl, $main_data, "id={$label_id}");

		//Traduzioni
		$db->delete($core->t_lbl_t, "fk_label_id={$label_id}");
		foreach ($_POST['translations'] as $lang => $t) {
			if (!empty($t['translation'])) {
				$translation_data = array(
					'fk_label_id' => $label_id,
					'lang' => $lang,
					'translation' =>  sanitize($t['translation'])
				);
				$db->insert($core->t_lbl_t, $translation_data);
			}
		}

		$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
	}


	public function add()
	{

		global $core, $admincp, $db, $appsec;

		//Dati generali
		$main_data = array(
			'label' => sanitize($_POST['label']),
			'description' => sanitize($_POST['description']),
			'type' => sanitize($_POST['type'])
		);

		$label_id = $db->insert($core->t_lbl, $main_data);

		//Traduzioni
		foreach ($_POST['translations'] as $lang => $t) {
			if (!empty($t['translation'])) {
				$translation_data = array(
					'fk_label_id' => $label_id,
					'lang' => $lang,
					'translation' =>  sanitize($t['translation'])
				);

				$db->insert($core->t_lbl_t, $translation_data);
			}
		}
		$_POST['redirect'] = html_entity_decode($_POST['redirect'], ENT_QUOTES, "UTF-8");
		$admincp->response('success', getLabel('_ACTION_ADD_SUCCESS'), "index.php?{$_POST['redirect']}&action=edit&id={$label_id}");
	}

	public function delete()
	{
		global $core, $admincp, $db;

		//Elimino le traduzioni
		$db->delete($core->t_lbl_t, "fk_label_id={$_POST['id']}");

		//Elimino la label
		$db->delete($core->t_lbl, "id={$_POST['id']}");

		//Azzero i contatori
		$db->resetCounter($core->t_lbl_t);
		$db->resetCounter($core->t_lbl);

		$admincp->response('success', getLabel('_ACTION_DELETE_SUCCESS'));
	}

	public function exportLabel()
	{
		global $core, $langs, $db;

		require_once('excel.class.php');
		$excel = new Excel();
		$type = $_GET['type'] === "FRONTEND" ? "FRONTEND" : "ADMINCP";
		$excel->setAlign('center');
		$excel->setAltColor();
		$excel->getNewSheet();
		$excel->setSheetTitle(getLabel('_LBL_LIST'));
		//$excel->addHeader(getLabel('_LBL_LIST'));
		$languages = $_GET['type'] === "FRONTEND" ? $langs->getSiteLanguages() : $langs->getAdminCPLanguages();

		$sqlLanguages = "";
		foreach($languages as $l){
			$sqlLanguages .= "(SELECT translation FROM lbl_translations WHERE lang='{$l['symbol']}' AND fk_label_id=l.id) AS {$l['symbol']},";
		}
		$sqlLanguages = substr($sqlLanguages, 0, -1);

		$excel->addBodySQL("SELECT l.label, 
		$sqlLanguages
		FROM lbl_labels l WHERE type='{$type}'");
		$excel->setAutosize();
		$excel->download(getLabel('_LBL_LIST'));
	}

	public function import()
	{
		global $core, $admincp, $db;

		$type = sanitize($_POST['type']);
		require_once('excel.class.php');
		$excel = new Excel();
		require_once('files.class.php');
		$files = new Files();
		$uploaded = $files->uploadFile($_FILES['imported'], "files", "importedfile");
		$path = UPLOADPATH . "files/{$uploaded['filename']}";
		try {
			$inputFileType = PHPExcel_IOFactory::identify($path); //Identify the file
			$objReader = PHPExcel_IOFactory::createReader($inputFileType); //Creating the reader
			$objPHPExcel = $objReader->load($path); //Loading the file
		} catch (Exception $e) {
			$admincp->response('error', getLabel('_ACTION_IMPORT_ERROR'));
			return;
		}
		$files->deleteFile($uploaded['filename'], "files");

		$sheet = $objPHPExcel->getSheet(0);
		$highestColumn = $sheet->getHighestColumn();
		$highestRow = $sheet->getHighestRow();     //Getting number of rows

		$headRow = $sheet->rangeToArray("A1:{$highestColumn}1", NULL, TRUE, FALSE);
		$headRow = $headRow[0];
		for ($row = 2; $row <= $highestRow; $row++) {
			
			$rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);
			$rowData = $rowData[0];
			
			$label = str_replace(array("\n", "\t", "\r", " "), "", $rowData[0]);
			if (!empty($label)) {
				
				$checkLabel = intval(getValue("id", $core->t_lbl, "label='{$label}' AND type='{$type}'"));
				if (!$checkLabel) {
					$data = [
						'label' => $label,
						'description' => '',
						'type' => $type
					];
					$checkLabel = $db->insert($core->t_lbl, $data);
				}
				for ($i = 1, $count = count($rowData); $i < $count; $i++) {
					$lang = strtolower(str_replace(array("\n", "\t", "\r", " "), "", $headRow[$i]));
					$trans = sanitize(trim(str_replace(array("\n", "\t", "\r"), "", $rowData[$i])));
					if (!empty($lang) && !empty($trans)) {
						$data = [
							'fk_label_id' => $checkLabel,
							'lang' => $lang,
							'translation' => $trans,
						];
						$checkTrans = intval(getValue("id", $core->t_lbl_t, "fk_label_id='{$checkLabel}' AND lang='{$lang}'"));
						if ($checkTrans) {
							$db->update($core->t_lbl_t, $data, "id='{$checkTrans}'");
						} else {
							$db->insert($core->t_lbl_t, $data);
						}
						if ($lang === "it") {
							$checkDescription = getValue("description", $core->t_lbl, "id='{$checkLabel}'");
							if(empty($checkDescription)){
								$db->update($core->t_lbl, array("description" => $trans), "id='{$checkLabel}'");
							}
						}
					}
				}
			}
		}
		if(strpos($_POST['redirect'],'admincp') !== false) {
			$admincp->response('success', getLabel('_ACTION_IMPORT_SUCCESS'), "index.php?do=labels&module=admincp");
		}
		else  {
			$admincp->response('success', getLabel('_ACTION_IMPORT_SUCCESS'), "index.php?do=labels");
		}
		//$admincp->response('success', getLabel('_ACTION_IMPORT_SUCCESS'), "index.php?{$_POST['redirect']}");
	}
}
