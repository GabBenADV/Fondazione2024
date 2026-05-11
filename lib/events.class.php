<?php
/**
 * AdminCP Events Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Events
{
	public function validate($action)
	{
		global $db, $admincp;

		$checks = array(
			'fk_cat_id' => 'required',
			'date_published' => 'required',
			'date_start' => 'required',
			'date_end' => 'required',
			'container_title' => 'required',
			'lang' => 'required'
		);
		$admincp->checkPostdata($checks);

		if (!empty($_POST['date_start']) && !empty($_POST['date_end']))
			if (convertDate($_POST['date_start'], false) > convertDate($_POST['date_end'], false)) {
				$admincp->msgs['date_start'] = getLabel('_INVALID_FIELD');
				$admincp->msgs['date_end'] = getLabel('_INVALID_FIELD');
			}
			// elseif(isset($_POST['event_id']))
			// 	if($db->select($core->t_events_d, 'S', "fk_event_id='{$_POST['event_id']}' AND date BETWEEN '" . convertDate($_POST['date_start'], false) . "' AND '" . convertDate($_POST['date_end'], false) . "'", "COUNT(*)") != $db->select($core->t_events_d, 'S', "fk_event_id='{$_POST['event_id']}'", "COUNT(*)")){
			// 		$admincp->msgs['date_start'] = getLabel('_INVALID_FIELD') . " " . getLabel('_EVENTS_INVALID_DATE');
			// 		$admincp->msgs['date_end'] = getLabel('_INVALID_FIELD') . " " . getLabel('_EVENTS_INVALID_DATE');
			// 	}

		if (!empty($_POST['date_published']) && !empty($_POST['date_expire']))
			if (convertDate($_POST['date_published'], false) >= convertDate($_POST['date_expire'], false)) {
				$admincp->msgs['date_published'] = getLabel('_INVALID_FIELD');
				$admincp->msgs['date_expire'] = getLabel('_INVALID_FIELD');
			}

		foreach ($_POST['translations'] as $lang => $t) {
			if (isset($t['active']) && empty($t['title']))
				$admincp->msgs['translations[' . $lang . "][title]"] = getLabel('_INVALID_FIELD');
			if (isset($t['active']) && !empty($t['title'])) {
				$slug = $t['slug'] != '' ? sanitize($t['slug']) : paranoia($t['title']);
				
				// cerco nelle pagine
				$and = $_POST['args'][0] == 'update' ? "AND fk_event_id<>{$_POST['event_id']}" : "";
				$checkp = $db->select("cnt_pages_translations", "S", "slug='$slug'", "COUNT(*)");
				$checkn = $db->select("nws_translations", "S", "slug='$slug'", "COUNT(*)");
				$checke = $db->select("events_translations", "S", "slug='$slug' $and", "COUNT(*)");
				if ($checkp || $checke || $checkn) {
					$admincp->msgs['translations[' . $lang . "][slug]"] = getLabel('_INVALID_FIELD');
				}
			}
		}
		$admincp->msgStatus();
	}

	public function getAll()
	{
		global $db, $core;
		return $db->select(
			"{$core->t_events} e JOIN {$core->t_events_c} c ON e.fk_cat_id=c.id LEFT JOIN {$core->t_pht} g ON g.fk_table_id='events' AND g.fk_record_id=e.id",
			'A',
			'1=1 GROUP BY e.id ORDER BY date_published DESC',
			'e.*, c.local_const as events_cat, count(g.id) as gallery_counter'
		);
	}

	public function add()
	{
		global $db, $core, $admincp, $appsec, $user;
		if (intval($_POST['image-updated-image'])) {
			require_once('files.class.php');
			$docs = new Files();
			$image = $docs->saveImg($_POST['image'], 'base64', 'events',  $_POST['image-name-image']);
		}

		$main_data = array(
			'fk_cat_id' => sanitize($_POST['fk_cat_id']),
			'date_published' => convertDate($_POST['date_published'], false),
			'date_expire' => !empty($_POST['date_expire']) ? convertDate($_POST['date_expire'], false) : 'null',
			'date_start' => convertDate($_POST['date_start'], false),
			'date_end' => convertDate($_POST['date_end'], false),
			'container_title' => sanitize($_POST['container_title']),
			'hidden_header' => isset($_POST['hidden_header']) ? 1 : 0,
			'image' => !$image['error'] && intval($_POST['image-updated-image']) ? $image['filename'] : ""
		);
		$events_id = $db->insert($core->t_events, $main_data);

		// inserisco le traduzioni
		foreach ($_POST['translations'] as $lang => $content) {
			$body = str_replace('&lt;img src=', '&lt;img class="img-responsive" src=', sanitize($content['body']));
			$translation_data = array(
				'fk_event_id' => $events_id,
				'lang' => $lang,
				'title' => sanitize($content['title']),
				'slug' => $content['slug'] != '' ? paranoia($content['slug']) : paranoia($content['title']),
				'abstract' => $content['abstract'],
				'body' => $body,
				'active' => isset($content['active']) ? 1 : 0,
				'createdby' => $user->uid,
				'updatedby' => $user->uid,
				'last_updated' => date('Y-m-d H:i:s')
			);
			$db->insert($core->t_events_t, $translation_data);
		}

		$appsec->writeLog("add [id]=$events_id: SUCCESS", "events");
		$admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$events_id}");
	}

	public function update()
	{
		global $db, $core, $admincp, $appsec, $user;

		$event_id = sanitize($_POST['event_id']);
		$old_image = $db->select($core->t_events, 'S', "id='{$event_id}'", "image");
		$imagename = $old_image;

		// inserisco un contenitore
		if (intval($_POST['image-updated-image'])) {
			require_once('files.class.php');
            $files = new Files();
			if (!empty($old_image)) {
				$files->deleteFile($old_image, 'events');
				$imagename = "";
			}
			if (!empty($_POST['image'])){
				$image = $files->saveImg($_POST['image'], 'base64', 'events', $_POST['image-name-image']);
				$imagename = $image['filename'];
			}
		}

		$main_data = array(
			'fk_cat_id' => sanitize($_POST['fk_cat_id']),
			'date_published' => convertDate($_POST['date_published'], false),
			'date_expire' => !empty($_POST['date_expire']) ? convertDate($_POST['date_expire'], false) : 'null',
			'date_start' => convertDate($_POST['date_start'], false),
			'date_end' => convertDate($_POST['date_end'], false),
			'container_title' => sanitize($_POST['container_title']),
			'hidden_header' => isset($_POST['hidden_header']) ? 1 : 0,
			'image' => !empty($imagename) ? $imagename : 'null',
		);
		$db->update($core->t_events, $main_data, "id={$event_id}");

		// inserisco le traduzioni
		foreach ($_POST['translations'] as $lang => $content) {
			$translation_id = $db->select($core->t_events_t, 'S', "fk_event_id={$event_id} and lang='{$lang}'", 'id');
			$body = str_replace('&lt;img src=', '&lt;img class="img-responsive" src=', sanitize($content['body']));
			$translation_data = array(
				'fk_event_id' => $event_id,
				'lang' => $lang,
				'title' => sanitize($content['title']),
				'slug' => $content['slug'] != '' ? paranoia($content['slug']) : paranoia($content['title']),
				'abstract' => $content['abstract'],
				'body' => $body,
				'active' => isset($content['active']) ? 1 : 0,
				'updatedby' => $user->uid,
				'last_updated' => date('Y-m-d H:i:s')
			);

			!is_null($translation_id) ? $db->update($core->t_events_t, $translation_data, "id={$translation_id}") : $db->insert($core->t_events_t, $translation_data);
		}

		$appsec->writeLog("update [id]=$event_id: SUCCESS", "events");
		$admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'));
	}

	public function delete($id)
	{
		global $db, $core, $admincp, $appsec;

		$eventData = $this->getEventData($id);

		// elimino immagine associata
        if (!empty($eventData['image'])) {
            require_once('files.class.php');
            $Files = new Files();
            $Files->deleteFile($eventData['image'], 'events');
        }

		// elimino la photogallery 
		require_once(LIB . 'gallery.class.php');
		$gallery = new Gallery();
		$gallery->deleteGallery($core->t_events, $id);

		$dates = $db->select($core->t_events_d, 'A', "fk_event_id='{$id}'", 'id');
		require_once('dates.class.php');
		$date = new Dates();
		if (!empty($dates))
			foreach ($dates as $d)
				$date->delete($d['id'], true);
		$affected = $db->delete($core->t_events, "id='{$id}'");
		if ($affected) {
			$appsec->writeLog("delete [$id]: SUCCESS", "events");
			$admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
		} 
		else 
			$admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
	}

	public function getEventsBySlug($slug)
	{
		global $db, $langs, $core;
		return $db->select($core->t_events_t, 'S', "slug='{$slug}' AND lang='{$langs->frontend_lang}'", "fk_event_id");
	}

	/**
	 * Ritorna le informazioni di un evento avente l'id passato come parametro
	 */
	public function getEventData($id)
	{
		global $db, $core;
		$event = $db->select($core->t_events, 'R', "id={$id}");
		$translations = $db->select($core->t_events_t, 'A', "fk_event_id={$id}");
		foreach ($translations as $t)
			$event['translations'][$t['lang']] = $t;
		return $event;
	}

	/**
	 * Ritorna tutte le categorie possibili per un evento
	 */
	public function getEventsCategories()
	{
		global $db, $core;
		$catDB = $db->select($core->t_events_c);
		return getIndexedArray($catDB, 'id', 'local_const', true);
	}

	/**
	 * Conta i subscriber all'evento
	 */
	public function getCountSubs($id)
	{
		global $db, $core;
		return $db->select("{$core->t_events_sd} tsd JOIN {$core->t_events_d} td ON td.id=tsd.fk_event_date_id", "S", "td.fk_event_id='{$id}'", "COUNT(*)");
	}

	/**
	 * Conta gli allegati all'evento
	 */
	public function getCountAttach($id)
	{
		global $db, $core;
		return $db->select("{$core->t_doc_links} att JOIN {$core->t_events_t} e ON e.id=att.fk_record_id AND fk_table_id='{$core->t_events_t}'", "S", "e.fk_event_id='{$id}'", "COUNT(*)");
	}

	/**
	 * Mette/toglie dall'evidenza
	 */
	public function setFeatured()
	{
		global $db, $core, $admincp;

		$id = sanitize($_POST['id']);
		$event = $db->select($core->t_events, 'R', "id={$id}");
		$featured = $event['featured'] ? 0 : 1;
		$data = array(
			'featured' => $featured
		);

		$db->update($core->t_events, $data, "id='{$id}'");
		$admincp->response('success', getLabel('_EVENTS') . " '{$event['container_title']}' " . ($featured ? getLabel('_FEATURED_ON') : getLabel('_FEATURED_OFF')), null, $featured);
	}

	/**
	 * Mette/toglie dall'homepage
	 */
	public function toggleHomepage()
	{
		global $db, $core, $admincp;

		$id = sanitize($_POST['id']);
		$event = $db->select($core->t_events, 'R', "id={$id}");
		$is_in_homepage = $event['home_page'] ? 0 : 1;
		$data = array(
			'home_page' => $is_in_homepage
		);

		$db->update($core->t_events, $data, "id='{$id}'");
		$admincp->response('success',  getLabel('_EVENTS') . " '{$event['container_title']}' " . ($is_in_homepage ? getLabel('_HOME_PAGE_ON') : getLabel('_HOME_PAGE_OFF')), null, $is_in_homepage);
	}

	// per frontend
	public function getFrontendEventsByCat($cat, $anno = false, $archivia = false)
	{
		global $db, $core, $langs;

		$anno = !($anno) ? "" : "AND e.date_published BETWEEN MAKEDATE($anno, 1) AND DATE_SUB(MAKEDATE(" . ($anno + 1) . ", 1), INTERVAL 1 DAY)";
		$archivia = !($archivia) ? "" : "AND e.archivia = 1";
		return $db->select("{$core->t_events} e JOIN {$core->t_events_t} t ON t.fk_event_id=e.id", 'A', "(e.date_expire IS NULL OR e.date_expire > NOW()) AND t.active=1 AND t.lang='{$langs->frontend_lang}' AND e.fk_cat_id='{$cat}' {$anno} {$archivia}", "*");
	}

	public function getFrontendEvent($id)
	{
		global $db, $core, $langs, $user;

		$active = "t.active=1 AND (e.date_expire IS NULL OR e.date_expire > NOW())";
		if (isset($_GET['preview']) && $_GET['preview'] === "enabled" && $user->is_Admin())
			$active = "1=1 ";
		return $db->select("{$core->t_events} e JOIN {$core->t_events_t} t ON t.fk_event_id=e.id", 'R', "{$active} AND t.lang='{$langs->frontend_lang}' AND e.id='{$id}'", "*");
	}

	public function getHomePageEvent()
	{
		global $db, $core, $langs;
		$active = "t.active=1 AND e.date_start >= NOW() AND e.home_page=1";
		return $db->select("{$core->t_events} e JOIN {$core->t_events_t} t ON t.fk_event_id=e.id", 'R', "{$active} AND t.lang='{$langs->frontend_lang}'", "*");
	}
}


class EventsLoader extends ContentLoader
{

	public $events_data = null;

	public $controller;

	function  __construct()
	{
		global $core;

		$this->controller = new Events();
		$this->type = 'events';
		$this->table = $core->t_events;
		$this->table_attach = $core->t_events_t;
		$this->table_gallery = $core->t_events;
	}

	public function setCategory($cat)
	{
		$this->cat = $cat;
	}

	public function setContent($slug)
	{
		global $langs;

		$this->id = $this->controller->getEventsBySlug($slug);
		if (empty($this->id))
			return false;
		$this->events_data = $this->controller->getFrontendEvent($this->id);
		if (empty($this->events_data) || $this->events_data['fk_cat_id'] != $this->cat)
			return false;
		$this->id_attach = $this->events_data['id'];
		return true;
	}

	// -----------------------

	public function getTitle()
	{
		global $langs;

		if (empty($this->events_data)) {
			$cats = $this->controller->getEventsCategories();
			if (isset($_GET['anno']))
				return "{$cats[$this->cat]} {$_GET['anno']}";
			else
				return $cats[$this->cat];
		}
		else
			return $this->events_data['title'];
	}

	public function getDescription()
	{
		global $langs;

		if (empty($this->events_data)) {
			$cats = $this->controller->getEventsCategories();
			if (isset($_GET['anno']))
				return "{$cats[$this->cat]} {$_GET['anno']}";
			else
				return $cats[$this->cat];
		}
		else {
			$date = date("j M Y", strtotime($this->events_data['date_start'])) . " - " . date("j M Y", strtotime($this->events_data['date_end']));
			$abstract = substr(mb_convert_encoding(strip_tags(cleanOut($this->events_data['abstract'])), "UTF-8", "HTML-ENTITIES"), 0, 300);
			$body = substr(mb_convert_encoding(strip_tags(cleanOut($this->events_data['body'])), "UTF-8", "HTML-ENTITIES"), 0, 300 - strlen($abstract));

			return "{$date}: {$abstract} {$body}";
		}
	}

	public function getKeyword()
	{
		global $langs;

		if (empty($this->events_data)) {
			$cats = $this->controller->getEventsCategories();
			return $cats[$this->cat];
		}
		else {
			$date = date("j M Y", strtotime($this->events_data['date_start'])) . " - " . date("j M Y", strtotime($this->events_data['date_end']));
			$abstract = substr(mb_convert_encoding(strip_tags(cleanOut($this->events_data['abstract'])), "UTF-8", "HTML-ENTITIES"), 0, 300);
			$body = substr(mb_convert_encoding(strip_tags(cleanOut($this->events_data['body'])), "UTF-8", "HTML-ENTITIES"), 0, 300 - strlen($abstract));

			return "{$date}: {$abstract} {$body}";
		}
	}

	public function getImage()
	{
		if (empty($this->events_data))
			return null;
		else {
			if (!empty($this->events_data['image']) && file_exists(UPLOADPATH . "events/" . $this->events_data['image']))
				return UPLOADURL . "events/" . $this->events_data['image'];
			else
				return UPLOADURL . "default_img/crop_img.jpg";
		}
	}

	public function getNext()
	{
		/* to be implemented */
	}

	public function getPrev()
	{
		/* to be implemented */
	}
}
