<?php
/**
 * AdminCP FAQ Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Faq
{
	private $table_data = "faq_data";
	private $table_data_translation = "faq_data_translation";
	private $table_questions = "faq_questions";
	private $table_question_translation = "faq_question_translation";
	private $table_question_type = "faq_question_type";
	private $table_rating = "faq_rating";

	public function validate($action)
	{
		global $admincp;

		switch ($action) {
			case 'updateData':
			case 'addData':
				if (empty($_POST['data_container']))
					$admincp->msgs['data_container'] = getLabel('_REQUIRED_FIELD');
				break;
			case 'addQuestion':
			case 'updateQuestion':
				if (empty($_POST['profile']))
					$admincp->msgs['profile'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['category']))
					$admincp->msgs['category'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['question_container']))
					$admincp->msgs['question_container'] = getLabel('_REQUIRED_FIELD');
				break;
		}
		$admincp->msgStatus();
	}

	/**
	 * Prende i dati di profili e categorie, type => 'CAT' o 'PRO'
	 */
	public function getAll($type)
	{
		global $db, $core;
		return $db->select($core->t_faq, "A", "type='{$type}'");
	}

	public function getAllQuestion()
	{
		global $db, $core;

		$questions = $db->select($core->t_questions);
		if (is_array($questions))
			foreach ($questions as $key => $q) {
				$cats = getIndexedArray($this->getDataQuestion($q['id'], 'CAT'), null, 'data_container');
				$pros = getIndexedArray($this->getDataQuestion($q['id'], 'PRO'), null, 'data_container');
				$questions[$key]['pros'] = implode(", ", $pros);
				$questions[$key]['cats'] = implode(", ", $cats);
			}

		return $questions;
	}

	public function addData()
	{
		global $db, $core, $admincp, $appsec;

		$main_data = array(
			'data_container' => sanitize($_POST['data_container']),
			'type' => $_POST['type'],
		);
		$data_id = $db->insert($core->t_faq, $main_data);

		// inserisco le traduzioni
		foreach ($_POST['translations'] as $lang => $content) {
			$translation_data = array(
				'fk_faq_data_id' => $data_id,
				'lang' => $lang,
				'translation' => sanitize($content['translation']),
			);
			$db->insert($core->t_faq_t, $translation_data);
		}

		$appsec->writeLog("addData [id]=$data_id: SUCCESS", "faq");
		$redirect = $_POST['type'] = 'PRO' ? "faq&module=profiles" : "faq&module=cats";
		$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$redirect}&action=edit&id={$data_id}");
	}

	public function updateData()
	{
		global $db, $core, $admincp, $appsec;

		$data_id = $_POST['fk_data_id'];
		$main_data = array(
			'data_container' => sanitize($_POST['data_container']),
		);
		$db->update($core->t_faq, $main_data, "id='{$data_id}'");

		// inserisco le traduzioni
		foreach ($_POST['translations'] as $lang => $content) {
			$translation_id = $db->select($core->t_faq_t, 'S', "fk_faq_data_id={$data_id} and lang='{$lang}'", 'id');
			$translation_data = array(
				'fk_faq_data_id' => $data_id,
				'lang' => $lang,
				'translation' => sanitize($content['translation']),
			);
			!is_null($translation_id) ? $db->update($core->t_faq_t, $translation_data, "id={$translation_id}") : $db->insert($core->t_faq_t, $translation_data);
		}

		$appsec->writeLog("updateData [id]=$data_id: SUCCESS", "faq");
		$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'));
	}

	public function addQuestion()
	{
		global $db, $core, $admincp, $appsec;

		$main_data = array(
			'question_container' => sanitize($_POST['question_container']),
		);
		$question_id = $db->insert($core->t_questions, $main_data);

		// inserisco il legame a profili e categorie
		foreach (array_merge($_POST['profile'], $_POST['category']) as $d) {
			$data = array(
				'fk_question_id' => $question_id,
				'fk_faq_data_id' => $d
			);
			$db->insert($core->t_questions_type, $data);
		}

		// inserisco le traduzioni
		foreach ($_POST['translations'] as $lang => $content) {
			$translation_data = array(
				'fk_question_id' => $question_id,
				'lang' => $lang,
				'question_translation' => sanitize($content['question_translation']),
				'answer_translation' => sanitize($content['answer_translation']),
				'active' => isset($content['active']) ? 1 : 0,
			);
			$db->insert($core->t_questions_t, $translation_data);
		}

		$appsec->writeLog("addQuestion [id]=$question_id: SUCCESS", "faq");
		$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do=faq_questions&action=edit&id={$question_id}");
	}

	public function updateQuestion()
	{
		global $db, $core, $admincp, $appsec;

		$question_id = $_POST['fk_question_id'];
		$main_data = array(
			'question_container' => sanitize($_POST['question_container']),
		);
		$db->update($core->t_questions, $main_data, "id='{$question_id}'");

		// inserisco il legame a profili e categorie
		$db->delete($core->t_questions_type, "fk_question_id='{$question_id}'");
		foreach (array_merge($_POST['profile'], $_POST['category']) as $d) {
			$data = array(
				'fk_question_id' => $question_id,
				'fk_faq_data_id' => $d
			);
			$db->insert($core->t_questions_type, $data);
		}

		// inserisco le traduzioni
		foreach ($_POST['translations'] as $lang => $content) {
			$translation_id = $db->select($core->t_questions_t, 'S', "fk_question_id={$question_id} and lang='{$lang}'", 'id');
			$translation_data = array(
				'fk_question_id' => $question_id,
				'lang' => $lang,
				'question_translation' => sanitize($content['question_translation']),
				'answer_translation' => sanitize($content['answer_translation']),
				'active' => isset($content['active']) ? 1 : 0,
			);
			!is_null($translation_id) ? $db->update($core->t_questions_t, $translation_data, "id={$translation_id}") : $db->insert($core->t_questions_t, $translation_data);
		}

		$appsec->writeLog("updateQuestion [id]=$question_id: SUCCESS", "faq");
		$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'));
	}

	public function deleteData($id)
	{
		global $db, $core, $admincp, $appsec;

		$affected = $db->delete($core->t_faq, "id='{$id}'");
		if ($affected) {
			$appsec->writeLog("deleteData [$id]: SUCCESS", "faq");
			$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
		}
		else
			$admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
	}

	public function deleteQuestion($id)
	{
		global $db, $core, $admincp, $appsec;

		$affected = $db->delete($core->t_questions, "id='{$id}'");
		if ($affected) {
			$appsec->writeLog("deleteQuestion [$id]: SUCCESS", "faq");
			$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
		}
		else
			$admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Prende le informazioni di profili e categorie
	 */
	public function getDataData($id)
	{
		global $db, $core;

		$profile = $db->select($core->t_faq, 'R', "id={$id}");
		$translations = $db->select($core->t_faq_t, 'A', "fk_faq_data_id={$id}");
		foreach ($translations as $t)
			$profile['translations'][$t['lang']] = $t;

		return $profile;
	}

	/**
	 * Ritorna il rating di una domanda specifica arrotondando il risultato
	 */
	public function getQuestionRating($id, $round = 2)
	{
		global $db, $core;

		$rating = $db->select($core->t_faq_r, "S", "fk_question_id='{$id}'", "AVG(value)");
		return !empty($rating) ? round($rating, $round) : "-";
	}

	/**
	 * Ritorna categorie e/o profili legati ad una domanda
	 */
	public function getDataQuestion($id, $type = false)
	{
		global $db, $core;

		if ($type)
			return $db->select("{$core->t_questions_type} tqt JOIN {$core->t_faq} td ON td.id=tqt.fk_faq_data_id", "A", "fk_question_id='{$id}' AND type='{$type}'", "fk_faq_data_id, data_container");
		else
			return $db->select("{$core->t_questions_type} tqt JOIN {$core->t_faq} td ON td.id=tqt.fk_faq_data_id", "A", "fk_question_id='{$id}'", "fk_faq_data_id, data_container");
	}

	/**
	 * Ritorna i dati della domanda e le traduzioni ad essa legate
	 */
	public function getQuestionData($id)
	{
		global $db, $core;

		$question = $db->select($core->t_questions, 'R', "id={$id}");
		$translations = $db->select($core->t_questions_t, 'A', "fk_question_id={$id}");
		foreach ($translations as $t)
			$question['translations'][$t['lang']] = $t;

		return $question;
	}

	# FRONTEND
	/**
	 * Mostra le categorie nel frontend
	 * @param profile_id: id del profilo 
	 */
	public function getCategoriesFE($profile_id)
	{
		global $db, $core, $langs;

		$cats = $db->select("{$core->t_questions_type} tqt JOIN {$core->t_faq} td ON td.id=tqt.fk_faq_data_id AND td.type='CAT'", 'R', "tqt.fk_question_id IN (SELECT tqt2.fk_question_id FROM {$core->t_questions_type} tqt2 WHERE tqt2.fk_faq_data_id='{$profile_id}')", "GROUP_CONCAT(DISTINCT tqt.fk_faq_data_id SEPARATOR ',') as cats");
		$cats = $cats['cats'];
		$categories = $db->select("{$core->t_faq} td JOIN {$core->t_faq_t} tdt ON td.id=tdt.fk_faq_data_id", 'A', "td.id IN ($cats) and tdt.lang='{$langs->frontend_lang}'", "td.id as id, translation");
		return is_array($categories) ? getIndexedArray($categories, 'id', 'translation') : null;
	}

	public function getQuestionsFE($profile_id)
	{
		global $db, $core, $langs;
		$cats = implode(",", array_keys($this->getCategoriesFE($profile_id)));
		$q = $db->select("{$core->t_questions_type} tqt", 'R', "fk_faq_data_id IN ($cats)", "GROUP_CONCAT(DISTINCT tqt.fk_question_id SEPARATOR ',') as questions");
		$q = $q['questions'];
		$questions = $db->select("{$core->t_questions_type} tqt JOIN {$core->t_questions_t} tqtr ON tqt.fk_question_id=tqtr.fk_question_id", 'A', "fk_faq_data_id IN ($cats) AND active=1 AND lang='{$langs->frontend_lang}' AND question_translation<>'' AND answer_translation<>'' GROUP BY (id)", "tqt.fk_question_id as id, question_translation as qt, answer_translation as at, GROUP_CONCAT(CONVERT(fk_faq_data_id, CHAR)) as fk_cat_id");
		return is_array($questions) ? $questions : null;
	}

	// da rivedere
	public function addRating()
	{
		global $db, $core, $appsec;

		$data = array(
			'fk_question_id' => $_POST['question_id'],
			'value' => intval($_POST['value'] * 2),
			'created' => 'NOW()'
		);
		$id = $db->insert($core->t_faq_r, $data);
		$appsec->writeLog("addRating [id]=$id", "faq");

		return array('type' => 'success', 'rtype' => 'message', 'data' => getLabel("_THANKS_RATING"));
	}

	public function addVisual()
	{
		global $db, $core;

		$data = array(
			'visualization' => $db->select($core->t_questions, 'S', "id='" . intval($_POST['question_id']) . "'", 'visualization') + 1,
		);
		$id = $db->update($core->t_questions, $data, "id='" . intval($_POST['question_id']) . "'");
	}
}
