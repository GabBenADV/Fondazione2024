<?php
if (!defined('_VALID_PHP')) {
    die('SUCA.');
}

//Load Files Class
require_once('files.class.php');
$files = new Files();

class Attachments
{
    private $cats = 'categorie';
    private $table_name;
    private $col_father;
    private $cat;
    private $id;
    public $lang_index;

    function setData($table, $col, $id, $cat = false)
    {
        global $db, $langs;

        $this->id = $id;
        $this->table_name = $table;
        $this->col_father = $col;
        $this->cat = $cat;

        if (in_array('lang', getIndexedArray($db->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='{$table}'"), null, 'COLUMN_NAME'))) {
            $this->lang_index = getIndexedArray($db->select($table, 'A', "{$col}='{$id}'", 'lang, id'), 'lang', 'id');
        } else {
            $this->lang_index = array($langs->admincp_lang => $db->select($table, 'S', "{$col}='{$id}'", 'id'));
        }
    }

    public function getLangAttachs($lang, $for_type = false)
    {
        global $db, $core;

        if (!$for_type)
            return $db->select($core->t_doc_links, "A", "fk_table_id='{$this->table_name}' AND fk_record_id='{$this->lang_index[$lang]}' ORDER BY sorting");
        else {
            $cats = $this->getDocCats();
            $out = array();
            foreach (array_keys($cats) as $c) {
                $link = $db->select("{$core->t_doc_links} dl JOIN doc_docs dd on dd.id= dl.fk_doc_id JOIN doc_versions dv ON dv.fk_doc_id= dd.id", "A", "fk_table_id='{$this->table_name}' AND fk_record_id='{$this->lang_index[$lang]}' AND fk_categoria_id='{$c}' AND dd.active=1  AND dv.active=1 ORDER BY sorting", "dv.fk_doc_id as id, title, created, size, dl.id as id_link");

                if (!empty($link)) {
                    $out[$c] = array();
                    $out[$c] = $link;
                }
            }
            return $out;
        }
    }

    public function getAllDocs($lang)
    {
        require_once("docs.class.php");
        $docs = new Docs();
        $langs = array_flip($this->lang_index);
        return getIndexedArray($docs->getList($langs[$lang]), 'id', "title");
    }

    public function getDocCats()
    {
        global $db, $core;
        $cats = $this->cat ? " id IN('" . implode("','", $this->cat) . "')" : "1 AND 1";
        return getIndexedArray($db->select($core->t_cats, 'A', "$cats ORDER BY ordine ASC"), 'id', 'nome', true);
    }

    public function validate($action)
    {
        global $admincp, $db, $core;
        
        if ($_POST['filetype'] == 'new') {
            if (empty($_FILES['file']))
                $admincp->msgs['file'] = getLabel('_REQUIRED_FIELD');
            if (empty($_POST['title']))
                $admincp->msgs['title'] = getLabel('_REQUIRED_FIELD');
        } else {
            if (empty($_POST['file_' . $_POST['lang_new']]))
                $admincp->msgs['file_' . $_POST['lang_new']] = getLabel('_REQUIRED_FIELD');
            else {
                if (!empty($_POST['fk_cat_id'])) {
                    if ($db->select($core->t_doc_links, 'S', "fk_categoria_id='{$_POST['fk_cat_id']}' AND fk_doc_id='{$_POST['file_' .$_POST['lang_new']]}' AND fk_record_id='{$_POST['lang_new']}' AND fk_table_id='{$_POST['fk_table_id']}'", 'id'))
                        $admincp->msgs['file_' . $_POST['lang_new']] = getLabel('_INVALID_FIELD');
                }
            }
        }
        if (empty($_POST['fk_cat_id']))
            $admincp->msgs['fk_cat_id'] = getLabel('_REQUIRED_FIELD');
        $admincp->msgStatus();
    }


    public function add()
    {
        global $db, $admincp, $appsec, $core;

        $data_id = $_POST['data_id'];
        if ($_POST['filetype'] == 'new') {
            if (empty($_FILES['file']))
                $admincp->msgs['file'] = getLabel('_REQUIRED_FIELD');
            if (empty($_POST['title']))
                $admincp->msgs['title'] = getLabel('_REQUIRED_FIELD');
        } else {
            if (empty($_POST['file_' . $_POST['lang_new']]))
                $admincp->msgs['file_' . $_POST['lang_new']] = getLabel('_REQUIRED_FIELD');
            else {
                if (!empty($_POST['fk_cat_id'])) {
                    if ($db->select($core->t_doc_links, 'S', "fk_categoria_id='{$_POST['fk_cat_id']}' AND fk_doc_id='{$_POST['file_' .$_POST['lang_new']]}' AND fk_record_id='{$_POST['lang_new']}' AND fk_table_id='{$_POST['fk_table_id']}'", 'id'))
                        $admincp->msgs['file_' . $_POST['lang_new']] = getLabel('_INVALID_FIELD');
                }
            }
        }
        if (empty($_POST['fk_cat_id']))
            $admincp->msgs['fk_cat_id'] = getLabel('_REQUIRED_FIELD');

        if (empty($admincp->msgs)) {
            if ($_POST['filetype'] == 'new') {
                //Inserimento file documento in $doc_id
                $_POST['lang'] = $_POST['lang_sy'];
                require_once("docs.class.php");
                $docs = new Docs();
                $doc_id = $docs->add(true);
            } else {
                $doc_id = $_POST['file_' . $_POST['lang_new']];
            }
            $sorting = $db->select($core->t_doc_links, 'S', "fk_table_id='{$_POST['fk_table_id']}' AND fk_record_id='{$_POST['lang_new']}'", "MAX(sorting)");
            $data = array(
                'fk_table_id' => $_POST['fk_table_id'],
                'fk_record_id' => $_POST['lang_new'],
                'fk_doc_id' => $doc_id,
                'fk_categoria_id' => $_POST['fk_cat_id'],
                'sorting' => intval($sorting) + 1
            );
            if (($link_id = $db->insert($core->t_doc_links, $data))) {
                $appsec->writeLog("add [id]=$link_id: SUCCESS", "attachments");
                $admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "");
            } else
                $admincp->response("error", getLabel('_ACTION_ADD_ERROR'));
        } else {
            $admincp->msgStatus();
        }
    }

    //Riceve gli id degli elementi come paramentro e li riordina nella tabella
    public function reorder(...$ids)
    {
        global $admincp, $db, $core;

        if (!empty($ids)) {
            $ids = array_map(function ($value) {
                return str_replace('list-', '', $value);
            }, $ids);
            $ordine = 1;
            foreach ($ids as $id) {
                if (!empty($id))
                    $db->update($core->t_doc_links, array('sorting' => $ordine++), "id={$id}");
            }
            $admincp->response('success', getLabel('_ACTION_ORDER_SUCCESS'));
        } else
            $admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
    }

    public function delete($id)
    {
        global $admincp, $db, $core;

        $doc_id = $db->select($core->t_doc_links, 'S', "ID='{$id}'", 'fk_doc_id');
        $manage = $db->select("doc_docs", 'S', "id='{$doc_id}'", 'isManageable');
        $db->delete($core->t_doc_links, "ID='{$id}'");
        if (!$manage) {
            require_once("docs.class.php");
            $docs = new Docs();
            $_POST['id'] = $doc_id;
            $docs->delete(true);
        }
        $admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'), 'self');
    }
}
