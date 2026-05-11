<?php

/**
 * Slider Class
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Sliders
{

    public function validate($action)
    {
        global $admincp;
        if (empty($_FILES['file']['name'])) {
            $admincp->msgs['file'] = getLabel('_REQUIRED_FIELD');
        }
        $admincp->msgStatus();
    }

    //Posso caricare gli slider divisi per lingua così da essere comodo nella view
    public function getAll($fromLang)
    {
        global $db, $core;

        if ($fromLang) {
            return $db->select("{$core->t_sliders} s", 'A', "lang='{$fromLang}' ORDER BY s.sorting ASC");
        } else
            return $db->select("{$core->t_sliders} s", 'A', '1=1 ORDER BY s.sorting ASC');
    }

    function add()
    {
        global $admincp, $db, $appsec, $core;

        require_once('files.class.php');
        $docs = new Files();
        $return = $docs->saveImg($_FILES['file'], 'file', 'slider');
        if (!$return['error']) {
            $lang = $_POST['lang_new'];
            $order = $db->select("{$core->t_sliders} s", 'R', "lang='{$lang}'", 'MAX(s.sorting) as sorting');
            $order = $order['sorting'];
            $data = array(
                'active' => 0,
                'link_url' => "",
                'alt' => "",
                'delay' => 4000,
                'lang' => $lang,
                'filepath' => $return['filename'],
                'sorting' =>  intval($order) + 1
            );
            $id = $db->insert($core->t_sliders, $data);
            $appsec->writeLog("add [$id]: SUCCESS", "sliders");
            $admincp->response('success', getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}");
            return;
        }
        $appsec->writeLog("add: ERROR", "sliders");
        $admincp->response('error', getLabel('_ACTION_ADD_ERROR'));
    }

    public function update()
    {
        global $admincp, $db, $appsec, $core;

        require_once('files.class.php');
        $docs = new Files();
        if (isset($_POST['ids'])) {
            $ids = array_keys($_POST['ids']);
            foreach ($ids as $id) {
                $data = array(
                    'active' => isset($_POST['active'][$id]) ? 1 : 0,
                    'link_url' => $_POST['link_url'][$id],
                    'alt' => $_POST['alt'][$id],
                    'delay' => $_POST['delay'][$id] * 1000
                );
                if (!empty($_FILES["img-{$id}"]['name'])) {
                    $filename = $db->select($core->t_sliders, 'S', "id='{$id}'", 'filepath');
                    $docs->deleteFile($filename, 'slider');
                    $return = $docs->saveImg($_FILES["img-{$id}"], 'file', 'slider');
                    if (!$return['error'])
                        $data['filepath'] = $return['filename'];
                    else {
                        $appsec->writeLog("update: ERROR", "sliders");
                        $admincp->response('error', getLabel('_ACTION_UPDATE_ERROR'));
                        return;
                    }
                }
                $db->update($core->t_sliders, $data, "id='{$id}'");
            }
            $appsec->writeLog("update: SUCCESS", "sliders");
            $admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'), "index.php?do={$admincp->do}");
        } else
            $admincp->response('process', getLabel('_SYSTEM_PROCCESS'), "index.php?do={$admincp->do}");
    }

    public function delete($id)
    {
        global $db, $appsec, $admincp, $core;

        $filename = $db->select($core->t_sliders, 'S', "id='{$id}'", 'filepath');

        require_once('files.class.php');
        $docs = new Files();

        if ($docs->deleteFile($filename, 'slider')) {
            $db->delete($core->t_sliders, "id='{$id}'");
            $appsec->writeLog("delete [$id]: SUCCESS", "sliders");
            $admincp->response('success', getLabel('_ACTION_DELETE_SUCCESS'), "index.php?do={$admincp->do}");
            return;
        }
        $appsec->writeLog("delete [$id]: ERROR", "sliders");
        $admincp->response('error', getLabel('_ACTION_DELETE_ERROR'), "index.php?do={$admincp->do}");
    }

    //Riceve gli id degli elementi come parametro e li riordina nella tabella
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
                    $db->update($core->t_sliders, array('sorting' => $ordine++), "id={$id}");
            }
            $admincp->response('success', getLabel('_ACTION_ORDER_SUCCESS'));
        } else
            $admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
    }
}
