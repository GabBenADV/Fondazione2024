<?php
/**
 * AdminCP Events Dates Class
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Dates
{
    private $table_events = "events";

    public function validate($action)
    {
        global $db, $core, $admincp;

        if (empty($_POST['places']))
            $admincp->msgs['places'] = getLabel('_REQUIRED_FIELD');
        elseif (!ctype_digit($_POST['places']))
            $admincp->msgs['places'] = getLabel('_INVALID_FIELD');
        elseif ($_POST['places'] <= 0)
            $admincp->msgs['places'] = getLabel('_INVALID_FIELD');

        if (empty($_POST['date']))
            $admincp->msgs['date'] = getLabel('_REQUIRED_FIELD');
        elseif ($db->select($core->t_events, 'S', "id='{$_POST['fk_event_id']}' AND '" . convertDate($_POST['date'], false) . "' BETWEEN date_start AND date_end", "COUNT(*)") == 0) {
            $date_start = $db->select($core->t_events, 'S', "id='{$_POST['fk_event_id']}'", "date_start");
            $date_end = $db->select($core->t_events, 'S', "id='{$_POST['fk_event_id']}'", "date_end");
            $admincp->msgs['date'] = getLabel('_INVALID_FIELD') . " " . str_replace("FINE", convertDate($date_end), str_replace("INIZIO", convertDate($date_start), getLabel('_DATES_INVALID_DATE')));
        }

        if (empty($_POST['sub_start']))
            $admincp->msgs['sub_start'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['sub_end']))
            $admincp->msgs['sub_end'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['address']))
            $admincp->msgs['address'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['container_description']))
            $admincp->msgs['container_description'] = getLabel('_REQUIRED_FIELD');

        if (!empty($_POST['time_start']) && !empty($_POST['time_end'])) {
            list($hour_start, $minute_start) = explode(':', $_POST['time_start']);
            list($hour_end, $minute_end) = explode(':', $_POST['time_end']);
            if (($hour_start * 60 + $minute_start) >= ($hour_end * 60 + $minute_end)) {
                $admincp->msgs['time_start'] = getLabel('_INVALID_FIELD');
                $admincp->msgs['time_end'] = getLabel('_INVALID_FIELD');
            }
        }

        if (!empty($_POST['date']) && !empty($_POST['sub_start']) && !empty($_POST['sub_end'])) {
            $date = convertDate($_POST['date'], false);
            $sub_start = convertDate($_POST['sub_start'], false);
            $sub_end = convertDate($_POST['sub_end'], false);
            if (!(($date >= $sub_start) && ($date >= $sub_end) && ($sub_end > $sub_start))) {
                $admincp->msgs['sub_start'] = getLabel('_INVALID_FIELD');
                $admincp->msgs['sub_end'] = getLabel('_INVALID_FIELD');
            }
        }

        if (empty($admincp->msgs['places']) && isset($_POST['fk_date_id']))
            if ($_POST['places'] < $nr_sub = $db->select($core->t_events_sd, 'S', "fk_event_date_id='{$_POST['fk_date_id']}'", 'COUNT(*)'))
                $admincp->msgs['places'] = getLabel('_INVALID_FIELD') . " " . str_replace("NUMERO", $nr_sub, getLabel('_DATES_INVALID_PLACES'));

        $admincp->msgStatus();
    }

    public function getAll($id)
    {
        global $db, $core;

        return $db->select(
            $core->t_events_d,
            'A',
            "fk_event_id='{$id}'"
        );
    }

    public function add()
    {
        global $db, $core, $admincp, $appsec, $user;

        $main_data = array(
            'fk_event_id' => $_POST['fk_event_id'],
            'date' => convertDate($_POST['date'], false),
            'time_start' => $_POST['time_start'] ? $_POST['time_start'] : 'null',
            'time_end' => $_POST['time_end'] ? $_POST['time_end'] : 'null',
            'sub_start' => convertDate($_POST['sub_start'], false),
            'sub_end' => convertDate($_POST['sub_end'], false),
            'container_description' => sanitize($_POST['container_description']),
            'places' => $_POST['places'],
            'address' => $_POST['address']
        );
        $date_id = $db->insert($core->t_events_d, $main_data);

        // inserisco le traduzioni
        foreach ($_POST['translations'] as $lang => $content) {
            $translation_data = array(
                'fk_event_date_id' => $date_id,
                'lang' => $lang,
                'description' => sanitize($content['description']),
                'active' => isset($content['active']) ? 1 : 0,
                'createdby' => $user->uid,
                'updatedby' => $user->uid,
                'last_updated' => date('Y-m-d H:i:s')
            );
            $db->insert($core->t_events_dt, $translation_data);
        }

        $appsec->writeLog("add [id]=$date_id: SUCCESS", "dates");
        $admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do=events&module=dates&action=edit&date_id={$date_id}&event_id={$_POST['fk_event_id']}");
    }

    public function update()
    {
        global $db, $core, $admincp, $appsec, $user;

        $date_id = $_POST['fk_date_id'];
        $main_data = array(
            'date' => convertDate($_POST['date'], false),
            'time_start' => $_POST['time_start'] ? $_POST['time_start'] : 'null',
            'time_end' => $_POST['time_end'] ? $_POST['time_end'] : 'null',
            'sub_start' => convertDate($_POST['sub_start'], false),
            'sub_end' => convertDate($_POST['sub_end'], false),
            'container_description' => sanitize($_POST['container_description']),
            'places' => $_POST['places'],
            'address' => $_POST['address']
        );
        $db->update($core->t_events_d, $main_data, "id='{$date_id}'");

        // inserisco le traduzioni
        foreach ($_POST['translations'] as $lang => $content) {
            $translation_id = $db->select($core->t_events_dt, 'S', "fk_event_date_id={$date_id} and lang='{$lang}'", 'id');
            $translation_data = array(
                'fk_event_date_id' => $date_id,
                'lang' => $lang,
                'description' => sanitize($content['description']),
                'active' => isset($content['active']) ? 1 : 0,
                'updatedby' => $user->uid,
                'last_updated' => date('Y-m-d H:i:s')
            );

            !is_null($translation_id) ? $db->update($core->t_events_dt, $translation_data, "id={$translation_id}") : $db->insert($core->t_events_dt, $translation_data);
        }

        $appsec->writeLog("update [id]=$date_id: SUCCESS", "dates");
        $admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'));
    }

    public function delete($id, $from_func = false)
    {
        global $db, $core, $admincp, $appsec;
        $subs = $db->select("{$core->t_events_sd} esd", 'A', "esd.fk_event_date_id='{$id}' HAVING counter=1", "esd.fk_subscriber_id as id_subscriber, (SELECT COUNT(*) FROM events_subscribers_dates esd2 WHERE esd2.fk_subscriber_id= esd.fk_subscriber_id) as counter");
        $affected = $db->delete($core->t_events_d, "id='{$id}'");
        if (is_array($subs))
            foreach ($subs as $s)
                $db->delete($core->t_events_s, "id='{$s['id_subscriber']}'");
        if ($affected) {
            $appsec->writeLog("delete [$id]: SUCCESS", "dates");
            if ($from_func)
                return true;
            $admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
        } 
        else
            if ($from_func)
                return false;
            else
                $admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
    }

    /**
     * Ritorna le informazioni di un appuntamento specifico
     */
    public function getDateData($id)
    {
        global $db, $core;

        $date = $db->select($core->t_events_d, 'R', "id={$id}");
        $translations = $db->select($core->t_events_dt, 'A', "fk_event_date_id={$id}");
        foreach ($translations as $t)
            $date['translations'][$t['lang']] = $t;
        return $date;
    }

    /**
     * Conta i subscriber all'appuntamento
     */
    public function getCountSubs($id)
    {
        global $db, $core;
        return $db->select("{$core->t_events_sd} tsd ", "S", "tsd.fk_event_date_id='{$id}'", "COUNT(*)");
    }
}
