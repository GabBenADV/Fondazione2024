<?php
/**
 * AdminCP Pages Class
 * 
 * CGestisce le pagine in AdminCP.
 * La classe è stata creata per esigenze di ordine rispetto alla gestione a backend di pagine e menu, separando di fatto la content.
 * 
 * @author Angellaro Nicolò
 * @version 0.1
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

require_once(LIB . 'template.class.php');

class Pages
{
    private $pages = 'cnt_pages';
    private $translations = 'cnt_pages_translations';
    private $blocks = 'cnt_pages_blocks';
    private $blocks_content = 'cnt_pages_blocks_content';
    private $templates = 'cnt_pages_templates';

    public function getList()
    {
        global $db, $core;

        return $db->select(
            "{$core->t_pages} p LEFT JOIN {$core->t_pht} g ON g.fk_table_id='{$core->t_pages}' AND g.fk_record_id=p.id",
            'A',
            '1=1 GROUP BY p.id ORDER BY p.ishome DESC, p.issystem DESC, p.container_title ASC',
            'p.*, count(g.id) as gallery_counter'
        );
    }

    public function getPageData($id)
    {
        global $db, $core;

        $page = $db->select($core->t_pages, 'R', "id={$id}");
        $page['translations'] = array();

        $translations = $db->select($core->t_pages_t, 'A', "fk_page_id={$id}");
        if (!is_null($translations))
            foreach ($translations as $t)
                $page['translations'][$t['lang']] = $t;

        $page['settings'] = $db->select($core->t_pages_s_lnk, 'A', "fk_page_id='{$id}'");

        return $page;
    }

    public function fetchBlocks($lang, $id, $frontend = false)
    {
        global $db, $core;

        $blocks = $db->select($this->blocks, 'A', "fk_page_id={$id} AND lang='{$lang}' ORDER BY sorting");

        if (is_array($blocks)) {
            foreach ($blocks as &$b) {
                $content = $db->select($this->blocks_content, 'A', "fk_block_id={$b['id']}");

                $bData = explode('|', $b['parameters']);
                $blockData = array();
                if (is_array($bData))
                    foreach ($bData as $p) {
                        list($parameter, $value) = explode(':', $p);
                        $blockData['main'][$parameter] = $value;
                    }

                if (is_array($content))
                    foreach ($content as $c)
                        $blockData['slots'][$c['slot']][$c['name']] = $c['content'];

                // recupero il template e lo stampo via JSON, verrà stampato con una funzione sincronizzata
                $template = new Template($b['fk_template_id']);
                $b['parameters'] = $blockData['main'];
                $b['slots'] = $template->getTemplate($b['fk_template_id'], $b['sorting'], $lang, 'html', false, $blockData);

                if ($frontend)
                    $b['print'] = $template->compileFrontend($b['title'], $blockData);
            }

            if (!$frontend)
                echo json_encode($blocks);
            else
                return $blocks;
        }
    }

    public function getAvailableSettings()
    {
        global $core, $db;
        return $db->select($core->t_pages_s, 'A', "active=1 ORDER BY sorting asc");
    }


    /**
     * Pages::getDefaultPermissions()
     * 
     * Restituisce i permessi pagina per fare un confronto.
     * @return array elenco permessi
     */
    public function getDefaultPermissions()
    {
        global $db, $core;
        return str_split($db->select($core->t_pages, 'S', '1=1', 'DEFAULT(permissions)'));
    }

    public function getPagesListByTranslation($lang)
    {
        global $db, $core;
        $list = array();

        $pagesList = $db->select("{$core->t_pages} p JOIN {$core->t_pages_t} t ON t.fk_page_id=p.id", 'A', "t.lang='{$lang}' and t.title<>'' ORDER BY p.container_title", 'p.id, p.container_title');
        if (is_array($pagesList))
            foreach ($pagesList as $p)
                $list[$p['id']] = $p['container_title'];

        return $list;
    }

    /**
     * Pages::getHCFileList()
     * 
     * Elenca i file hardcoded per l'inclusione
     * @return array elenco files
     */
    public function getHCFileList()
    {
        $list = scandir(THEMEDIR . 'page/');
        $fileList = array();
        if (!empty($list))
            foreach ($list as $f)
                if ($f != '.' && $f != '..')
                    $fileList[$f] = $f;

        return $fileList;
    }

    public function validate()
    {
        global $db, $core, $admincp;

        // nel caso in cui devo gestire la home page, la tratto in modo diverso
        if (!isset($_POST['ishome'])) {
            if ($_POST['container_title'] === '')
                $admincp->msgs['container_title'] = getLabel('_REQUIRED_FIELD');

            if (in_array(intval($_POST['isapp']), array(1, 2)) && !isset($_POST['file']))
                $admincp->msgs['file'] = getLabel('_REQUIRED_FIELD');

            switch ($_POST['args'][0]) {
                case 'add':
                    $check = $db->select($core->t_pages, 'S', "container_title='{$_POST['container_title']}'", 'id');
                    if ($check > 0)
                        $admincp->msgs['container_title'] = getLabel('_INVALID_FIELD');
                    break;
                case 'update':
                    $check = $db->select($core->t_pages, 'S', "container_title='{$_POST['container_title']}' AND id<>{$_POST['id']}", 'id');
                    if ($check > 0)
                        $admincp->msgs['container_title'] = getLabel('_INVALID_FIELD');
                    break;
                case 'testUpdateGrapes':
                    $admincp->msgStatus();
                    return true;
                    break;
            }
        }

        foreach ($_POST['translations'] as $lang => $t) {
            if (isset($t['active']) && empty($t['title']))
                $admincp->msgs['translations[' . $lang . "][title]"] = getLabel('_INVALID_FIELD');
            if (isset($t['active']) && !empty($t['title'])) {
                $slug = $t['slug'] != '' ? sanitize($t['slug']) : paranoia($t['title']);
                
                // cerco nelle pagine
                $and = $_POST['args'][0] == 'update' ? "AND fk_page_id<>{$_POST['id']}" : "";
                $checkp = $db->select($core->t_pages_t, "S", "slug='$slug' $and", "COUNT(*)");
                $checkn = $db->select("nws_translations", "S", "slug='$slug'", "COUNT(*)");
                $checke = $db->select("events_translations", "S", "slug='$slug'", "COUNT(*)");
                if ($checkp || $checke || $checkn)
                    $admincp->msgs['translations[' . $lang . "][slug]"] = getLabel('_INVALID_FIELD');
            }
        }

        $admincp->msgStatus();
    }

    public function add($fromMenu = false, $title = null)
    {
        global $db, $core, $admincp, $appsec, $langs, $user;

        $permissions = isset($_POST['permissions']) ? implode('', $_POST['permissions']) : '';
        if (!$fromMenu) {
            $main_data = array(
                'container_title' => sanitize($_POST['container_title']),
                'isapp' => $_POST['isapp'],
                'file' => isset($_POST['file']) ? sanitize($_POST['file']) : '',
                'created' => date('Y-m-d H:i:s'),
                'ishome' => isset($_POST['ishome']) ? 1 : 0,
                'issystem' => isset($_POST['issystem']) ? 1 : 0,
                'permissions' => $permissions,
                'has_form' => isset($_POST['has_form']) ? 1 : 0,
                'form_start' => 'null',
                'form_end' => 'null',
            );

            if ($main_data["has_form"]) {
                $main_data['form_start'] = convertDate($_POST['form_start'], false);
                $main_data['form_end'] = !empty($_POST['form_end']) ? convertDate($_POST['form_end'], false) : 'null';
            }

            if (!empty($_POST['ishome']))
                $db->update($core->t_pages, array("ishome" => 0));
            $page_id = $db->insert($core->t_pages, $main_data);

            // inserisco le impostazioni
            if (!empty($_POST['fk_setting_id']))
                foreach ($_POST['fk_setting_id'] as $s)
                    $db->insert($core->t_pages_s_lnk, array("fk_page_id" => $page_id, "fk_setting_id" => $s));

            // inserisco le traduzioni
            $check = false;
            foreach ($_POST['translations'] as $lang => $content) {
                $body = str_replace('&lt;img src=', '&lt;img class="img-responsive" src=', sanitize($content['body']));
                $body = str_replace(UPLOADURL, '/'.UPLOADS, $body);

                $translation_data = array(
                    'fk_page_id' => $page_id,
                    'lang' => $lang,
                    'title' => sanitize($content['title']),
                    'slug' => $content['slug'] != '' ? sanitize($content['slug']) : paranoia($content['title']),
                    'abstract' => $content['abstract'],
                    'body' => $body,
                    'active' => isset($content['active']) ? 1 : 0,
                    'createdby' => $user->uid,
                    'updatedby' => $user->uid,
                    'last_updated' => date('Y-m-d H:i:s'),
                    'keywords' => $content['keywords'],
                    'description' => $content['description'],
                    'meta_title' => $content['meta_title']
                );
                $db->insert($core->t_pages_t, $translation_data);
            }

            // 2021-06-21 pagina a sezioni
            $this->saveBlocks($page_id);

            $appsec->writeLog("add [id]=$page_id: SUCCESS", "pages");
            $admincp->response(true, getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$page_id}");
        } 
        else {
            $main_data = array(
                'container_title' => sanitize($title),
                'isapp' => 0,
                'file' => '',
                'created' => date('Y-m-d H:i:s'),
                'ishome' => 0,
                'issystem' => 0,
                'permissions' => ''
            );
            $page_id = $db->insert($core->t_pages, $main_data);

            $translations = getIndexedArray($langs->getSiteLanguages(), null, 'symbol');

            foreach ($translations as $t) {
                $translation_data = array(
                    'fk_page_id' => $page_id,
                    'lang' => $t,
                    'createdby' => $user->uid,
                    'updatedby' => $user->uid,
                    'last_updated' => date('Y-m-d H:i:s')
                );

                $db->insert($core->t_pages_t, $translation_data);
            }

            return $page_id;
        }
    }

    public function update()
    {
        global $db, $core, $admincp, $appsec, $user;

        $permissions = isset($_POST['permissions']) ? implode('', $_POST['permissions']) : '';

        $page_id = sanitize($_POST['id']);

        $main_data = array(
            'container_title' => sanitize($_POST['container_title']),
            'isapp' => $_POST['isapp'],
            'file' => isset($_POST['file']) ? sanitize($_POST['file']) : '',
            'created' => date('Y-m-d H:i:s'),
            'ishome' => isset($_POST['ishome']) ? 1 : 0,
            'issystem' => isset($_POST['issystem']) ? 1 : 0,
            'permissions' => $permissions,
            'has_form' => isset($_POST['has_form']) ? 1 : 0,
            'form_start' => 'null',
            'form_end' => 'null',
        );
        if ($main_data["has_form"]) {
            $main_data['form_start'] = convertDate($_POST['form_start'], false);
            $main_data['form_end'] = !empty($_POST['form_end']) ? convertDate($_POST['form_end'], false) : 'null';
        }

        if (!empty($_POST['ishome']))
            $db->update($core->t_pages, array("ishome" => 0));
        $db->update($core->t_pages, $main_data, "id={$page_id}");

        // aggiorno le impostazioni
        $db->delete($core->t_pages_s_lnk, "fk_page_id='{$page_id}'");
        if (!empty($_POST['fk_setting_id']))
            foreach ($_POST['fk_setting_id'] as $s)
                $db->insert($core->t_pages_s_lnk, array("fk_page_id" => $page_id, "fk_setting_id" => $s));

        // cancello i blocchi, per qualsiasi evenienza
        $db->delete($this->blocks_content, "fk_block_id IN (SELECT id from {$this->blocks} WHERE fk_page_id={$page_id})");
        $db->delete($this->blocks, "fk_page_id={$page_id}");

        // inserisco le traduzioni
        foreach ($_POST['translations'] as $lang => $content) {
            $translation_id = $db->select($core->t_pages_t, 'S', "fk_page_id={$page_id} and lang='{$lang}'", 'id');

            $body = str_replace('&lt;img src=', '&lt;img class="img-responsive" src=', sanitize($content['body']));
            $body = str_replace(UPLOADURL, '/'.UPLOADS, $body);

            $translation_data = array(
                'fk_page_id' => $page_id,
                'lang' => $lang,
                'title' => sanitize($content['title']),
                'slug' => $content['slug'] != '' ? sanitize($content['slug']) : paranoia($content['title']),
                'abstract' => $content['abstract'],
                'body' => $body,
                'active' => isset($content['active']) ? 1 : 0,
                'updatedby' => $user->uid,
                'last_updated' => date('Y-m-d H:i:s'),
                'keywords' => $content['keywords'],
                'description' => $content['description'],
                'meta_title' => $content['meta_title'],
                'anchors' => isset($content['anchors']) ? 1 : 0
            );

            !is_null($translation_id) ? $db->update($core->t_pages_t, $translation_data, "id={$translation_id}") : $db->insert($core->t_pages_t, $translation_data);
        }

        $this->saveBlocks($page_id);

        $appsec->writeLog("update [id]=$page_id: SUCCESS", "pages");
        $admincp->response(true,  getLabel('_ACTION_UPDATE_SUCCESS'));
    }

    public function delete()
    {
        global $db, $core, $admincp, $appsec;

        $page_id = sanitize($_POST['id']);

        // elimino la photogallery 
        $this->delFeaturedImage($page_id);

        // elimino le traduzioni e i setting
        $db->delete($core->t_pages_t, "fk_page_id={$page_id}");
        $db->delete($core->t_pages_s_lnk, "fk_page_id={$page_id}");

        // elimino la news
        $db->delete($core->t_pages, "id={$page_id}");

        // resetto i contatori
        $db->resetCounter($core->t_pages_t);
        $db->resetCounter($core->t_pages);

        $appsec->writeLog("delete [id]=$page_id: SUCCESS", "pages");
        $admincp->response(true, getLabel('_ACTION_DELETE_SUCCESS'));
    }

    public function delFeaturedImage($id)
    {
        global $db, $core;
        require_once(LIB . 'gallery.class.php');
        $gallery = new Gallery();
        $gallery->deleteGallery($core->t_pages, $id);
        unset($gallery);
    }

    /**
     * Conta gli allegati alla pagina
     */
    public function getCountAttach($id)
    {
        global $db, $core;
        return $db->select("{$core->t_doc_links} att JOIN {$core->t_pages_t} pg ON att.fk_record_id=pg.id AND fk_table_id='{$core->t_pages_t}'", "S", "pg.fk_page_id='{$id}'", "COUNT(*)");
    }

    /**
     * 2021-06-14 sistema a templates
     */
    public function getTemplates()
    {
        $template = new Template();
        return $template->getTemplates();
    }

    private function saveBlocks($page_id)
    {
        global $db;

        if ($_POST['isapp'] == 3 && is_array($_POST['blocks'])) {
            foreach ($_POST['blocks'] as $lang => $blocks) {
                foreach ($blocks as $index => $block) {
                    // cerco il template per salvare i dati
                    $template = new Template($block['fk_template_id']);

                    $bData = array(
                        'fk_page_id' => $page_id,
                        'fk_template_id' => $block['fk_template_id'],
                        'lang' => $lang,
                        'title' => html_entity_decode($block['title'], ENT_QUOTES),
                        'sorting' => $block['sorting']
                    );

                    // recupero i parametri per la singola sezione
                    $params = array();
                    foreach ($template->structure['main'] as $control)
                        $params[] = $control['name'] . ':' . $block['main'][$control['name']];

                    $bData['parameters'] = implode('|', $params);

                    $bId = $db->insert($this->blocks, $bData);

                    if (is_array($template->structure['slots'])) {
                        $csorting = 0;

                        foreach ($template->structure['slots'] as $name => $slot) {
                            // mi affido alla corrispondenza dello slot per il template
                            foreach ($slot['controls'] as $name => $info) {
                                // ricavo ciò che devo gestire dalla struttura del template
                                if (!empty($block['slots'][$csorting][$name])) {
                                    $cData = array(
                                        'fk_block_id' => $bId,
                                        'type' => $info['type'],
                                        'slot' => $csorting,
                                        'sorting' => $csorting,
                                        'name' => $name
                                    );

                                    switch ($info['type']) {
                                        case 'text':
                                        case 'tinymce':
                                        case 'iframe':
                                            $cData['content'] = html_entity_decode($block['slots'][$csorting][$name]);
                                            break;
                                        case 'image':
                                            if (boolval($_POST['image-updated-blocks'][$lang][$index]['slots'][$csorting][$name])) {
                                                require_once(LIB . 'files.class.php');
                                                $Files = new Files();
                                                $image = $Files->saveImg($block['slots'][$csorting][$name], 'base64', 'gallery/cnt_pages', $_POST['image-name-blocks'][$lang][$index]['slots'][$csorting][$name]);

                                                $cData['content'] = !$image['error'] ? $image['filename'] : "";
                                            } 
                                            else {
                                                $cData['content'] = $_POST['image-name-blocks'][$lang][$index]['slots'][$csorting][$name];
                                            }
                                            break;
                                        case 'options':
                                            $cData['content'] = html_entity_decode($block['slots'][$csorting][$name]);
                                            foreach ($info['options'][$cData['content']]['controls'] as $oControl) {
                                                $oData = array(
                                                    'fk_block_id' => $bId,
                                                    'type' => $oControl['type'],
                                                    'slot' => $csorting,
                                                    'sorting' => $csorting,
                                                    'name' => $oControl['name']
                                                );

                                                switch ($oControl['type']) {
                                                    case 'text':
                                                    case 'tinymce':
                                                    case 'iframe':
                                                        $oData['content'] = html_entity_decode($block['slots'][$csorting][$oControl['name']]);
                                                        break;
                                                    case 'select':
                                                        $oData['content'] = !empty($block['slots'][$csorting][$oControl['name']]) ? implode("|", $block['slots'][$csorting][$oControl['name']]) : "";
                                                        break;
                                                    case 'image':
                                                        if (boolval($_POST['image-updated-blocks'][$lang][$index]['slots'][$csorting][$oControl['name']])) {
                                                            require_once(LIB . 'files.class.php');
                                                            $Files = new Files();
                                                            $image = $Files->saveImg($block['slots'][$csorting][$oControl['name']], 'base64', 'gallery/cnt_pages', $_POST['image-name-blocks'][$lang][$index]['slots'][$csorting][$oControl['name']]);
                                                            $oData['content'] = !$image['error'] ? $image['filename'] : "";
                                                        } 
                                                        else
                                                            $oData['content'] = $_POST['image-name-blocks'][$lang][$index]['slots'][$csorting][$oControl['name']];
                                                }
                                                $db->insert($this->blocks_content, $oData);
                                            }
                                            break;
                                    }
                                    $db->insert($this->blocks_content, $cData);
                                }
                            }
                            $csorting++;
                        }
                    }
                    $index++;
                }
            }
        }
    }

    public function testUpdateGrapes()
    {
        global $db, $core, $admincp;
        $db->update($this->translations, array('body' => $_POST['translations']['it']['body']), "fk_page_id={$_POST['id']} AND lang='it'");
        $admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'));
    }
}
