<?php

/**
 * Frontend Class, si occupa di gestire tutto il forntend applicando il motore delle pagine, gestendo la breadcrumb e caricando le possibili classi di utilità per i tipi di contenuto 
 */
if (!defined('_VALID_PHP')) die('Direct access to this location is not allowed.');

class Frontend
{

	private $pages = 'cnt_pages p JOIN cnt_pages_translations t ON t.fk_page_id=p.id';

	public $type = 'page'; //Contiene la tipologia di contenuto che contiene 
	private $uri = null; //Contiene l'uri che viene manipolato

	public $page_id = null;

	public $slug = null;

	public $breadcrumb = array();
	public $breadcrumb_type = array();

	public $menu_link = array();

	public $title = null;
	public $description = null;
	public $keywords = null;
	public $featured_image = null;
	public $settings = array();

	/**
	 * Per prima cosa avvio il controllo se il contenuto è di tipo contentuto oppure no
	 * in caso affermativo setto i dati sel contenuto 
	 * in caso contrario controllo se non ha breadcrumb oppure se è una pagina del menu
	 *
	 */
	public function __construct()
	{
		global $db, $langs, $core;

		//Controllo se per caso il primo elemento presente è la lingua
		$this->uri = explode('/', parse_url(str_replace(".html", '', filter_var($_SERVER['REQUEST_URI'], FILTER_SANITIZE_URL)), PHP_URL_PATH));
		array_shift($this->uri);
		array_shift($this->uri);
		$pagename = paranoia($_GET['pagename']);
		if (empty($this->uri[0])) {
			if (!empty($pagename)) {
				$sql = "SELECT p.id FROM {$this->pages} WHERE slug='{$pagename}' AND lang='{$langs->frontend_lang}' LIMIT 1";
				$pagina_fuoridalmenu = $db->query($sql);
				if (count($pagina_fuoridalmenu) === 1) {
					$pagina_fuoridalmenu = $pagina_fuoridalmenu[0];
					$this->page_id = $pagina_fuoridalmenu['id'];
					$this->breadcrumb = array(0);
				} else {
					$this->page_id = $db->select($this->pages, "S", "ishome=1", "p.id");
				}
			} 
			else {
				//qua ci entro se sono nella home
				$this->page_id = $db->select($this->pages, "S", "ishome=1", "p.id");
			}
		} else {
			//qua sono per esempio nella news,o nella eventi o nella index
			$parent_id = 0;
			foreach ($this->uri as $uri) {
				$row = $db->select("{$core->t_menus} m JOIN {$core->t_contents} c ON c.id= m.fk_cnt_content_id", 'R', "page_slug='{$db->escape($uri)}' AND lang='{$langs->frontend_lang}' AND active=1 AND parent_id='$parent_id'", 'm.fk_cnt_content_id as type, c.type as type_name, m.logged, m.id, fk_record_id, is_content');
				$parent_id = $row['id'];
				if (!empty($row)) {
					$this->breadcrumb[] = $row['id'];
					$this->breadcrumb_type[] = array('id' => $row['id'], 'type' => $row['type_name'], 'is_content' => $row['is_content'], 'record' => $row['fk_record_id']);
				} else {
					//qua ci entro per esempio se sono in F.A.Q o login
					$this->breadcrumb[] = null;
					$this->breadcrumb_type[] = null;
				}
			}
			//qua ci entro se sono nel login o nella F.A.Q o in un elemento della news o degli eventi
			if (is_null(end($this->breadcrumb_type))) {
				array_pop($this->breadcrumb_type);
				array_pop($this->breadcrumb);
			
				//o sono in un elemento news etc oppure pagina fuori dal menu
				if (!empty(end($this->breadcrumb_type))) {
					$previous = end($this->breadcrumb_type); //prende URL precedente
					switch ($previous['is_content']) {
						case '1':
							//è un contenuto
							require_once($previous['type'] . ".class.php");
							$classname = ucfirst($previous['type']) . "Loader";
							$this->type = new $classname();
							$this->content_id = end($this->breadcrumb_type);
							$this->setContentCats(true);
							break;
						case '0':
							$sql = "SELECT p.id FROM {$this->pages} WHERE slug='{$pagename}' AND lang='{$langs->frontend_lang}' LIMIT 1";
							$pagina_fuoridalmenu = $db->query($sql);
							if (count($pagina_fuoridalmenu) === 1) {
								$pagina_fuoridalmenu = $pagina_fuoridalmenu[0];
								$this->page_id = $pagina_fuoridalmenu['id'];
								$this->breadcrumb = array(0);
							} else {
								$this->page_id = 2;
							}
							break;
					}
				} else {
					//qua entro se per esempio sono nel login o in F.A.Q
					$sql = "SELECT p.id FROM {$this->pages} WHERE slug='{$pagename}' AND lang='{$langs->frontend_lang}' LIMIT 1";
					$pagina_fuoridalmenu = $db->query($sql);
					if (count($pagina_fuoridalmenu) === 1) {
						$pagina_fuoridalmenu = $pagina_fuoridalmenu[0];
						$this->page_id = $pagina_fuoridalmenu['id'];
						$this->breadcrumb = array(0);
					} else {
						$this->page_id = 2;
					}
				}
			} 
			//qua ci entro se sono in news,eventi,contatti (pagina interna al menù)
			else {
				$data = end($this->breadcrumb_type);
				switch ($data['is_content']) {
					case '1':
						//è un contenuto
						require_once($data['type'] . ".class.php");
						$classname = ucfirst($data['type']) . "Loader";
						$this->type = new $classname();
						$this->content_id = end($this->breadcrumb_type);
						$this->setContentCats(false);
						break;
					case '0':
						//contatti --> contattaci, contatti --> test normale
						$this->page_id = $data['record'];
						break;
				}
			}
		}
		//non è null solo se non è un contenuto (contatti,index)
		if (!is_null($this->page_id))
			$this->setPageSettings($this->page_id);
		else
			$this->setContentSettings();
		
		if ($this->page_id === '2') {
			//Controllo se è un evento
			$eventsCats = getValues("*", $core->t_events_c);
			if (!empty($eventsCats)) {
				foreach ($eventsCats as $ec) {
					if (getLabel($ec['slug']) === $this->uri[0]) {
						//è un Evento forse
						require_once("events.class.php");
						$this->type = new EventsLoader();
						$this->type->setCategory($ec['id']);
						$this->content_id = $ec['id'];
						$returned = (!empty($this->uri[1])) ? $this->setContentCats(true) : $this->setContentCats(false);

						if ($returned)
							$this->setContentSettings();
						break;
					}
				}
			}

			//Controllo se è una News
			$newsCats = getValues("*", $core->t_nws_c);
			if (!empty($newsCats)) {
				foreach ($newsCats as $nc) {
					if (getLabel($nc['slug']) === $this->uri[0]) {
						//è un Evento forse
						require_once("news.class.php");
						$this->type = new NewsLoader();
						$this->type->setCategory($nc['id']);
						$this->content_id = $nc['id'];
						$returned = (!empty($this->uri[1])) ? $this->setContentCats(true) : $this->setContentCats(false);

						if ($returned)
							$this->setContentSettings();

						break;
					}
				}
			}
		}
	}

	private function setContentCats($has_id)
	{
		$cats = array_filter($this->breadcrumb_type, function ($var) {
			return ($var['is_content'] == '1');
		});
		$cats = array_reverse($cats);

		foreach ($cats as $c) {
			$this->type->setCategory($c['record']);
		}
		if ($has_id) {
			if (!$this->type->setContent(end($this->uri))) {
				$this->page_id = 2;
				$this->setPageSettings($this->page_id);
				return false;
			}
		}
		return true;
	}

	/**
	 * Questo è il fulcro della classe, questo metodo si occupa infatti di richiamare la pagina voluta:
	 * richiama o la pagina direttamente oppure la container.php oppure, nel caso in cui sia effettivamente 
	 * una contenuto, avvia il loader di quel tipo di contenuto specifico
	 * 
	 */
	public function displayPage()
	{
		global $user, $langs;

		if (!$this->getAccess()) {
			/* $this->page_id = 2;
			$this->type = 'page'; */
			redirect_to(getPageUrl(18));
		}

		if (isset($_GET['page'])) {

			if (!(strpos($_GET['page'], '..') !== false || strpos($_GET['page'], '/') !== false)) {

				$page = THEMEDIR . 'page/' . $_GET['page'] . '.php';

				if (file_exists($page)) {
					include $page;
				} else {

					$this->page_id = 2; // Apre il 404 programmaticamente.
					include(THEMEDIR . 'page/content.php');
				}
			}
		} else {
			// Gestione normale
			if ($this->type === 'page') {
				if ($this->page_id === '1') {
					include THEMEDIR . 'page/home_' . $langs->frontend_lang . '.php';
				} else {
					// Mostro un 404 nel caso la pagina non sia pubblicata.
					if ((isset($_GET['preview']) && $_GET['preview'] === 'enabled' && !$user->getAcl('pages'))) $this->page_id = 2;

					include(THEMEDIR . 'page/content.php');
				}
			} else {
				//è un contenuto
				$page = THEMEDIR . 'page/' . $this->type->type . '_loader.php';
				if (file_exists($page)) {
					include $page;
				}
			}
		}
	}
	/**
	 * 2021-06-18
	 * Modifica completa: richiamo il templato per ogni singolo blocco
	 * 
	 * 2021-05-19
	 * Recupera i blocchi con cui è composta la pagina in versione "one page".
	 */

	public function getBlocks(){
		global $core, $db, $langs;
		require_once(LIB.'pages.class.php');
		$p = new Pages();
		$data = $p->fetchBlocks($langs->frontend_lang, $this->page_id, true);
		return $data;
	}

	/**
	 * Ritorno le informazioni relative alle impostazioni delle pagine così da poter già avere tutti i dati per meta e simili
	 */
	private function setPageSettings($id)
	{
		global $db, $langs, $user, $core;

		if (isset($_GET['preview']) && $_GET['preview'] == "enabled" && $user->is_Admin()) {
			$cause = "";
		} else {
			$cause = "AND t.active = 1";
		}

		$this->type = 'page';
		$row = $db->select($this->pages, 'R', "p.id={$id} and t.lang='{$langs->frontend_lang}' $cause", "t.*, t.keywords, t.description, p.isapp");
		if (is_null($row)) 
		//404 not found
			$row = $db->select($this->pages, 'R', "p.id=2 and t.lang='{$langs->frontend_lang}' AND t.active = 1");
		$this->page_id = $row['fk_page_id'];
		$this->title = !empty($row['meta_title']) ? $row['meta_title'] : $row['title'];
		$this->slug = $row['slug'];
		$this->keywords = $row['keywords'];
		$this->description = $row['description'];
		$this->isapp = $row['isapp'];
		$this->settings = getIndexedArray($db->select("{$core->t_pages_s_lnk} lnk JOIN {$core->t_pages_s} s ON lnk.fk_setting_id = s.id", "A", "lnk.fk_page_id='{$id}'", "name"), null, 'name');
		if ($this->page_id === '1') {
			$this->featured_image = THEMEURL . 'images/logoFB.png';
		}
	}

	/**
	 * Ritorno le informazioni del contenitore all'interno della classe, così da avere tutto pronto.
	 * NB. i metodi sotto descrittti, devono essere implementati all'interno della classe contenitore
	 * 
	 */
	private function setContentSettings()
	{
		$this->title = $this->type->getTitle();
		$this->description = $this->type->getDescription();
		$this->keywords = $this->type->getKeyword();
		$this->featured_image = $this->type->getImage();
	}
	/**
	 * Funzione che ritorna semplicementee i dati della pagina da visualizzare 
	 */
	public function getPage()
	{
		global $langs, $db;
		return $db->select($this->pages, 'R', "p.id='{$this->page_id}' AND t.lang='{$langs->frontend_lang}'");
	}

	/**
	 * Mostra la breadcrumb
	 * 
	 * @param is_content: settare a true se si è a visionare un contenuto (per esempio una news specifica)
	 * @param ol_class: setta la classe dell'ol
	 * @param li_class: setta la classe dell'li
	 * @param li_image: url dell'immagine da prendere, se serve
	 */
	public function printBreadcrumb($is_content = false, $ol_class = false, $li_class = false, $li_image = false)
	{
		global $langs;
		//var_dump($this->breadcrumb);

		$ol_class = $ol_class ? $ol_class : 'breadcrumb';
		$li_class = $li_class ? $li_class : 'breadcrumb-item';
		$li_image = $li_image ? "<img src='{$ol_class}' />" : '';
		$breadcrumb = $is_content ? $this->breadcrumb : array_slice($this->breadcrumb, 0, -1); ?>

		<ol class="<?= $ol_class ?>">
			<li class="<?= $li_class ?>"><a href="<?= $langs->frontend_url ?>" class="bc">Home</a></li>
			<?php if (!empty($breadcrumb)) {
				foreach ($breadcrumb as $crumb) {
					if (!empty($crumb))

						if (!empty($this->menu_link[$crumb]['link'])) { ?>
						<li class="<?= $li_class ?>"><?= $li_image ?><a href="<?= $this->menu_link[$crumb]['link'] ?>" <?= !empty($this->menu_link[$crumb]['target']) ? "target='{$this->menu_link[$crumb]['target']}'" : "" ?>><?= $this->menu_link[$crumb]['name'] ?></a></li>
					<?php } else { ?>
						<li class="<?= $li_class ?>"><?= $li_image ?><?= $this->menu_link[$crumb]['name'] ?></li>
			<?php }
				}
			} ?>
		</ol>
<?php }

	/**
	 * Ritorna i figli della pagina, nel caso n cui non ne avesse, ritorna i flatelli della pagina seconto quanto descritto nel menu
	 *
	 * @return $page_id; array: menù
	 */
	public function getRelatedPages()
	{
		global $db, $langs, $core;
		$logged = empty($_SESSION['member']) ? "0" : "0,1";

		$this_id = 0;
		if (!empty($this->breadcrumb))
			$this_id = end($this->breadcrumb);
		//Cerco i figli 
		$menu_ids = $db->select($core->t_menus, "A", "parent_id='{$this_id}' AND lang='{$langs->frontend_lang}' AND active=1 AND logged IN({$logged}) ORDER BY sorting", 'id');

		if (!empty($menu_ids)) {
			return getIndexedArray($menu_ids, null, 'id');
		}

		//Altimenti cerco e ritorno i fratelli
		$menu_id = prev($this->breadcrumb);
		$menu_id = $menu_id ? $menu_id : 0;
		$menus = $db->select($core->t_menus, "A", "parent_id='{$menu_id}' AND lang='{$langs->frontend_lang}' AND active=1 AND id<>'{$this_id}' AND logged IN({$logged}) ORDER BY sorting", 'id');

		return getIndexedArray($menus, null, 'id');
	}

	/**
	 * Nel caso in cui serva un accesso, allora controllo
	 */
	public function getAccess()
	{
		if (in_array('login', $this->settings)) {
			return (!empty($_SESSION['member']));
		} else {
			return true;
		}
	}

	/**
	 * Genera il menu con tutti le varie voci, da quella principale ad i figli
	 * 
	 */
	public function getMenuList($parent_id = 0)
	{
		global $db, $langs, $core;

		$logged = empty($_SESSION['member']) ? "0" : "0,1";
		$rows = $db->select($core->t_menus, 'A', "parent_id={$parent_id} AND active=1 AND lang='{$langs->frontend_lang}' AND logged IN({$logged}) ORDER BY sorting");
		$menulist = null;
		if (is_array($rows)) {
			foreach ($rows as $row) {
				$menulist[] = array(
					'id' => $row['id'],
					'parent_id' => $row['parent_id'],
					'record_id' => $row['fk_record_id'],
					'name' => $row['name'],
					'content_type' => $row['fk_cnt_content_id'],
					'link' => $row['link'],
					'target' => $row['target'],
					'page_slug' => $row['page_slug'],
					'anchor' => $row['anchor'],
					'submenu' => $this->getMenuList($row['id'])
				);
			}
		}

		return $menulist;
	}

	//Permette di ritornare gli allegati legati alla pagina/contenuto
	function getAttachment()
	{
		global $db, $langs;

		$cats = getIndexedArray($db->select('categorie', 'A', "1 AND 1 ORDER BY ordine ASC"), 'id', 'nome');
		$id = $this->type == 'page' ? $db->select("cnt_pages_translations", "S", "fk_page_id='{$this->page_id}' AND lang='{$langs->frontend_lang}'", 'id') : $this->type->id_attach;
		$table = $this->type == 'page' ? 'cnt_pages_translations' : $this->type->table_attach;
		$out = array();

		foreach (array_keys($cats) as $c) {
			$link = $db->select('doc_links dl JOIN doc_docs dd on dd.id= dl.fk_doc_id JOIN doc_versions dv ON dv.fk_doc_id= dd.id', "A", "fk_table_id='{$table}' AND fk_record_id='{$id}' AND fk_categoria_id='{$c}' AND dd.active=1  AND dv.active=1 ORDER BY sorting", "dl.fk_doc_id as id, title, created, size");

			if (!empty($link)) {
				//$out[$cats[$c]]= array();
				$out[getLabel($cats[$c])] = $link;
			}
		}
		return $out;
	}

	//Permette di ritornare la photogallery legata alla pagina/contenuto
	function getPhotogallery()
	{
		global $db;

		$id = $this->type == 'page' ? $this->page_id : $this->type->id;
		$table = $this->type == 'page' ? 'cnt_pages' : $this->type->table_gallery;
		$folder = $this->type == 'page' ? 'hr' : $this->type->table_gallery;
		$gallery = array();
		$images = $db->select("pht_photogallery", "A", "fk_table_id='{$table}' AND fk_record_id='{$id}' ORDER BY sorting ASC", "name, title, description");
		if (!empty($images)) {
			foreach ($images as $image) {
				if (file_exists(UPLOADPATH . "gallery/{$folder}/" . $image['name'])) {
					$elem = UPLOADURL . "gallery/{$folder}/" . $image['name'];
					$gallery[] = array(
						'title' => $image['title'],
						'img' => $elem,
						'description' => $image['description']
					);
				}
			}
		}
		return $gallery;
	}
}
?>