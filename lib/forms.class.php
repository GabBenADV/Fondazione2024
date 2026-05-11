<?php

if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Forms
{
    public function getAll($fk_table_id, $fk_record_id)
    {
        global $db, $core;
        return $db->select($core->t_fe_form, "A", "fk_table_id='{$fk_table_id}' AND fk_record_id='{$fk_record_id}'");
    }

    public function exportSubscribers()
    {
        global $db, $core;

        $fk_table_id = $_GET['table'];
        $fk_record_id = $_GET['id'];
        require_once('excel.class.php');
        $excel = new Excel();

        $excel->setAlign('center');
        $excel->setAltColor();
        $excel->getNewSheet();
        $excel->setDateTimeCols(array('F'));
        $excel->setSheetTitle(getLabel('_ACTION_FORMS'));
        $excel->addHeader(getLabel('_ACTION_FORMS'));
        $sql = "SELECT CONCAT(fname, ' ', lname) as 'Name', email as Email, telephone as Phone, role as 'Role', company as Company, created as 'Registration Date' 
        FROM {$core->t_fe_form} 
        WHERE fk_table_id='{$fk_table_id}' AND fk_record_id='{$fk_record_id}'";
        $excel->addBodySQL($sql);
        $excel->setAutosize();
        $excel->download(getLabel('_ACTION_FORMS'));
    }

    public function add()
    {
        global $db, $appsec, $admincp, $core;

        $data = array(
            'fname' => sanitize($_POST['fname']),
            'lname' => sanitize($_POST['lname']),
            'email' => sanitize($_POST['email']),
            'company' => sanitize($_POST['business']),
            'role' => sanitize($_POST['role']),
            'telephone' => sanitize($_POST['telephone']),
            'fk_table_id' => sanitize($_POST['fk_table_id']),
            'fk_record_id' => intval($_POST['fk_record_id']),
            'created' => 'now()'
        );
        $db->insert($core->t_fe_form, $data);
        return array('type' => 'success', 'rtype' => 'message', 'data' => getLabel("_THANKS_FORM"));
    }
}
