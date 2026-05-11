<?php
/**
 * AdminCP Menus Class
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Menus
{
    public function getMenuDropListByLang($lang, $id)
    {
        $list = $this->getMenuTree($lang);
        return $this->getMenuDropList($list, 0, $id);
    }

    private function getMenuDropList($menuList, $level = 0, $id = null)
    {
        global $db;
        $prefix = '';
        $list = array();

        if ($level > 0)
            for ($i = 0; $i < $level; $i++)
                $prefix .= '|&nbsp;&nbsp;';
        else
            $list[0] = 'Primo livello';

        if (is_array($menuList)) 
            foreach ($menuList as $key => $m) {
                if ($m['id'] != $id)
                    $list[$m['id']] = $prefix . $m['name'];
                if (isset($m['children']) && !empty($m['children'])) {
                    $cLevel = $level + 1;
                    $list = $list + $this->getMenuDropList($m['children'], $cLevel, $id);
                }
            }

        return $list;
    }

    public function getMenuTree($lang, $parent = 0)
    {
        global $db, $core;

        $menuList = $db->select($core->t_menus, 'A', "lang='{$lang}' and parent_id={$parent} order by sorting");

        if (is_array($menuList)) {
            $tree = array();
            foreach ($menuList as $key => $m) {
                $tree[$key] = array(
                    'id' => $m['id'],
                    'name' => $m['name'],
                    'fk_cnt_content_id' => $m['fk_cnt_content_id'],
                    'parent_id' => $m['parent_id'],
                    'active' => $m['active']
                );

                $children = $this->getMenuTree($lang, $m['id']);
                if (!is_null($children))
                    $tree[$key]['children'] = $children;
            }
            return $tree;
        } 
        else
            return null;
    }

    public function getMenusType()
    {
        global $db, $core;
        $types = $db->select($core->t_contents, 'A', '1 AND 1', 'id, label');
        return getIndexedArray($types, 'id', 'label', true);
    }

    public function getPagesList($lang)
    {
        require_once(LIB . 'pages.class.php');
        $pages = new Pages();
        return $pages->getPagesListByTranslation($lang);
    }

    public function getNewsCategoriesList()
    {
        require_once(LIB . 'news.class.php');
        $news = new News();
        return $news->getNewsCategories();
    }

    public function getEventsCategoriesList()
    {
        require_once(LIB . 'events.class.php');
        $news = new Events();
        return $news->getEventsCategories();
    }

    public function getMenuVoice($id)
    {
        global $db, $core;
        return $db->select($core->t_menus, 'R', "id={$id}");
    }

    public function validate()
    {
        global $db, $core, $admincp;

        if ($_POST['name'] === '')
            $admincp->msgs['name'] = getLabel('_REQUIRED_FIELD');

        if (!isset($_POST['fk_cnt_content_id']))
            $admincp->msgs['fk_cnt_content_id'] = getLabel('_REQUIRED_FIELD');
        else {
            switch ($_POST['fk_cnt_content_id']) {
                case 2:
                    if (!isset($_POST['fk_record_id'])) {
                        $admincp->msgs['fk_record_id'] = getLabel('_REQUIRED_FIELD');
                    }
                    break;

                case 4:
                    if ($_POST['link'] === '') {
                        $admincp->msgs['link'] = getLabel('_REQUIRED_FIELD');
                    }
                    break;

                case 3:
                    if (!isset($_POST['fk_record_id'])) {
                        $admincp->msgs['fk_record_id'] = getLabel('_REQUIRED_FIELD');
                    }
                    break;

                default:
                    break;
            }
        }

        switch ($_POST['args'][0]) {
            case 'add':
                $check = $db->select($core->t_menus, 'S', "name='{$_POST['name']}' AND lang='{$_POST['lang']}'", 'id');
                if ($check > 0)
                    $admincp->msgs['name'] = getLabel('_INVALID_FIELD');
                if ($_POST['fk_cnt_content_id'] === 'page' && $_POST['fk_record_id'] == 0) {
                    $check = $db->select('cnt_pages', 'S', "container_title='{$_POST['name']}'", 'id');
                    if ($check > 0)
                        $admincp->msgs['name'] = getLabel('_INVALID_FIELD');
                }
                break;

            case 'update':
                $check = $db->select($core->t_menus, 'S', "name='{$_POST['name']}' AND lang='{$_POST['lang']}'AND id<>{$_POST['id']}", 'id');
                if ($check > 0)
                    $admincp->msgs['name'] = getLabel('_INVALID_FIELD');
                break;
        }

        $admincp->msgStatus();
    }

    public function add()
    {
        global $db, $core, $admincp, $appsec;

        $record_id = isset($_POST['fk_record_id'][$_POST['fk_cnt_content_id']]) ? sanitize($_POST['fk_record_id'][$_POST['fk_cnt_content_id']]) : 0;

        // verifico se la deve essere creata una nuova pagina
        if ($_POST['fk_cnt_content_id'] === 'page' && intval($record_id) == 0) {
            require_once(LIB . 'pages.class.php');
            $page = new Pages();
            $page_id = $page->add(true, sanitize($_POST['name']));
        }
        $data = array(
            'name' => sanitize($_POST['name']),
            'lang' => sanitize($_POST['lang']),
            'parent_id' => sanitize($_POST['parent_id']),
            'fk_cnt_content_id' => $_POST['fk_cnt_content_id'],
            'fk_record_id' => $record_id,
            'link' => $_POST['fk_cnt_content_id'] == '4' ? sanitize($_POST['link']) : '',
            'page_slug' => paranoia($_POST['name']),
            'active' => isset($_POST['active']) ? 1 : 0,
            'logged' => isset($_POST['logged']) ? 1 : 0,
            'target' => $_POST['fk_cnt_content_id'] == 1  ? '_self' : $_POST['target'],
            'lastmodified' => 'NOW()'
        );

        $menu_id = $db->insert($core->t_menus, $data);
        $appsec->writeLog("add [id]=$menu_id: SUCCESS", 'menus');

        if ($_POST['fk_cnt_content_id'] != 'page')
            $admincp->response(true, getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$menu_id}&lang={$_POST['lang']}");
        elseif ($_POST['fk_cnt_content_id'] === 'page' && intval($record_id) == 0)
            $admincp->response(true, getLabel('_ACTION_ADD_SUCCESS'), "index.php?do=pages&action=edit&id={$record_id}&lang={$_POST['lang']}");
    }

    public function update()
    {
        global $db, $core, $admincp, $appsec;

        $menu_id = sanitize($_POST['id']);
        $record_id = isset($_POST['fk_record_id'][$_POST['fk_cnt_content_id']]) ? sanitize($_POST['fk_record_id'][$_POST['fk_cnt_content_id']]) : 0;

        $data = array(
            'name' => sanitize($_POST['name']),
            'lang' => sanitize($_POST['lang']),
            'parent_id' => sanitize($_POST['parent_id']),
            'fk_cnt_content_id' => $_POST['fk_cnt_content_id'],
            'fk_record_id' => $record_id,
            'link' => $_POST['fk_cnt_content_id'] == '4' ? sanitize($_POST['link']) : '',
            'page_slug' => paranoia($_POST['name']),
            'active' => isset($_POST['active']) ? 1 : 0,
            'logged' => isset($_POST['logged']) ? 1 : 0,
            'target' => $_POST['fk_cnt_content_id'] == 1  ? '_self' : $_POST['target'],
            'lastmodified' => 'NOW()'
        );
        $db->update($core->t_menus, $data, "id={$menu_id}");

        $appsec->writeLog("update [id]=$menu_id: SUCCESS", 'menu');
        $admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'));
    }

    public function delete($id = null, $level = 0)
    {
        global $db, $core, $admincp, $appsec;

        $menu_id = is_null($id) ? sanitize($_POST['id']) : $id;

        // elimino la voce principale
        $db->delete($core->t_menus, "id='{$menu_id}'");

        // cerco i figli e li elimino
        $children = $db->select($core->t_menus, 'A', "parent_id={$menu_id}");
        if (is_array($children) && !empty($children))
            foreach ($children as $c)
                $this->delete($c['id'], $level + 1);

        if ($level === 0) {
            $db->resetCounter($core->t_menus);
            $appsec->writeLog("delete [id]=$menu_id: SUCCESS", 'menus');
            $admincp->response(true, getLabel('_ACTION_DELETE_SUCCESS'));
        }
    }

    public function sortMenuItems()
    {
        global $db, $core, $admincp;

        $i = 0;
        foreach ($_POST['list'] as $k => $v) {
            $i++;
            $data = array(
                'parent_id' => intval($v),
                'sorting' => intval($i)
            );

            $res = $db->update($core->t_menus, $data, "id='{$k}'");
        }

        $admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'));
    }

    public function duplicateMenu($lang)
    {
        global $db, $core, $admincp;

        $db->delete($core->t_menus, "lang='{$lang}'");

        $menu_entry = $db->select($core->t_menus, 'A', "parent_id=0 AND lang='it'");
        if (!empty($menu_entry))
            foreach ($menu_entry as $m) {
                $data = $m;
                $data['lastmodified'] = "NOW()";
                $data['lang'] = $lang;
                unset($data['id']);
                foreach ($data as &$d) $d = is_null($d) ? 'null' : $d;
                $new_id = $db->insert($core->t_menus, $data);
                $sub_entry = $db->select($core->t_menus, 'A', "parent_id='{$m['id']}'");
                if (!empty($sub_entry))
                    foreach ($sub_entry as $s) {
                        $data = $s;
                        $data['lastmodified'] = "NOW()";
                        $data['lang'] = $lang;
                        $data['parent_id'] = $new_id;
                        unset($data['id']);
                        foreach ($data as &$d) $d = is_null($d) ? 'null' : $d;
                        var_dump($data);
                        $db->insert($core->t_menus, $data);
                    }
            }

        $admincp->response("success", getLabel('_DUPLICATE_SUCCESS'), "");
    }
}
