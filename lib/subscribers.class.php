<?php
/**
 * AdminCP Events Subscribers Class
 */
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Subscribers
{
    public function validate($action)
    {
        global $admincp;

        if (empty($_POST['fname']))
            $admincp->msgs['fname'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['lname']))
            $admincp->msgs['lname'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['email']))
            $admincp->msgs['email'] = getLabel('_REQUIRED_FIELD');
        elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
            $admincp->msgs['email'] = getLabel('_INVALID_FIELD');
        if (empty($_POST['business']))
            $admincp->msgs['business'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['role']))
            $admincp->msgs['role'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['telephone']))
            $admincp->msgs['telephone'] = getLabel('_REQUIRED_FIELD');
        if (empty($_POST['dates']))
            $admincp->msgs['dates'] = getLabel('_REQUIRED_FIELD');

        $admincp->msgStatus();
    }

    /**
     * Visualizzo tutti i partecipanti ad un evento
     */
    public function getAllFromEvent($id)
    {
        global $db, $core;

        return $db->select(
            "{$core->t_events_s} ts JOIN {$core->t_events_sd} tsd ON tsd.fk_subscriber_id=ts.id JOIN {$core->t_events_d} td ON td.id=tsd.fk_event_date_id",
            'A',
            "td.fk_event_id='{$id}' GROUP BY ts.id",
            "ts.*"
        );
    }

    /**
     * Visualizzo tutti i partecipanti ad un appuntamento
     */
    public function getAllFromDate($id)
    {
        global $db, $core;

        return $db->select(
            "{$core->t_events_s} ts JOIN {$core->t_events_sd} tsd ON tsd.fk_subscriber_id=ts.id",
            'A',
            "tsd.fk_event_date_id='{$id}' GROUP BY ts.id",
            "ts.*"
        );
    }

    public function add($is_frontend = false)
    {
        global $db, $core, $admincp, $appsec;

        $dates = $_POST['dates'];
        if ($is_frontend)
            $dates = json_decode($dates);
        $subscr_id = $db->select($core->t_events_s, "S", "fname='" . sanitize($_POST['fname']) . "' AND lname='" . sanitize($_POST['lname']) . "' AND email='" . sanitize($_POST['email']) . "' AND business='" . sanitize($_POST['business']) . "' AND role='" . sanitize($_POST['role']) . "' AND telephone='" . sanitize($_POST['telephone']) . "'", "id");
        if (empty($subscr_id)) {
            $data = array(
                'fname' => sanitize($_POST['fname']),
                'lname' => sanitize($_POST['lname']),
                'email' => sanitize($_POST['email']),
                'business' => sanitize($_POST['business']),
                'role' => sanitize($_POST['role']),
                'telephone' => sanitize($_POST['telephone']),
                'registered' => 'now()'
            );
            $subscr_id = $db->insert($core->t_events_s, $data);
        }

        $db->delete($core->t_events_sd, "fk_subscriber_id='{$subscr_id}' AND fk_event_date_id IN (SELECT id FROM {$core->t_events_d} td WHERE td.fk_event_id='{$_POST['fk_event_id']}')");
        foreach ($dates as $d) {
            $ldata = array("fk_subscriber_id" => $subscr_id, "fk_event_date_id" => $d);
            $db->insert($core->t_events_sd, $ldata);
        }

        if (!$is_frontend) {
            $appsec->writeLog("add [id]=$subscr_id: SUCCESS", "subscribers");
            $admincp->response("success", getLabel('_ACTION_ADD_SUCCESS'), "index.php?do=events&module=subscribers&action=edit&subscr_id={$subscr_id}&event_id={$_POST['fk_event_id']}");
        }
        else {
            $this->sendMail('add', $dates);
            return array('type' => 'success', 'rtype' => 'message', 'data' => "<strong>Grazie per esserti registrato!</strong><br/> Una mail di conferma sar&agrave; inviata all'indirizzo email <strong>{$_POST['email']}</strong>");
        }
    }

    public function update()
    {
        global $db, $core, $admincp, $appsec;

        $data = array(
            'fname' => sanitize($_POST['fname']),
            'lname' => sanitize($_POST['lname']),
            'email' => sanitize($_POST['email']),
            'business' => sanitize($_POST['business']),
            'role' => sanitize($_POST['role']),
            'telephone' => sanitize($_POST['telephone']),
            'registered' => 'now()'
        );

        $affected = $db->update($core->t_events_s, $data, "id='{$_POST['fk_subscriber_id']}'");
        $db->delete($core->t_events_sd, "fk_subscriber_id='{$_POST['fk_subscriber_id']}' AND fk_event_date_id IN (SELECT id FROM {$core->t_events_d} td WHERE td.fk_event_id='{$_POST['fk_event_id']}')");

        if (!empty($_POST['dates']))
            foreach ($_POST['dates'] as $d) {
                $ldata = array("fk_subscriber_id" => $_POST['fk_subscriber_id'], "fk_event_date_id" => $d);
                $db->insert($core->t_events_sd, $ldata);
            }
        $appsec->writeLog("update [id]='{$_POST['fk_subscriber_id']}': SUCCESS", "subscribers");
        $admincp->response("success", getLabel('_ACTION_UPDATE_SUCCESS'));
    }

    public function delete($id)
    {
        global $db, $core, $admincp, $appsec;

        $affected = $db->delete($core->t_events_s, "id='{$id}'");
        if ($affected) {
            $appsec->writeLog("delete [$id]: SUCCESS", "subscribers");
            $admincp->response("success", getLabel('_ACTION_DELETE_SUCCESS'));
        }
        else
            $admincp->response("process", getLabel('_SYSTEM_PROCCESS'));
    }

    /**
     * Restituisce la lista degli appuntamenti divisi per data
     * 
     * @param event_id: id dell'evento di cui mostrare gli appuntamenti
     * @param active: restituisce solo gli appuntamenti in cui è possibile iscriversi
     */
    public function getDatesList($event_id, $active = true, $frontend = false)
    {
        global $db, $core, $langs;
        $out = array();

        $days = $db->select($core->t_events_d, "A", "fk_event_id='{$event_id}'" . ($active ? " AND CURDATE() BETWEEN sub_start and sub_end" : "") . " ORDER BY date ASC", "DISTINCT(date)");
        if (is_array($days))
            foreach ($days as $day) {
                $dates = $db->select("{$core->t_events_d} td JOIN {$core->t_events_dt} tdt ON tdt.fk_event_date_id = td.id", "A", " date='{$day['date']}' AND tdt.active=1 AND tdt.lang='" . ($frontend ? $langs->frontend_lang : $langs->admincp_lang) . "' ORDER BY time_start ASC");
                $out[$day['date']] = array();
                foreach ($dates as $d) {
                    $time = (!empty($d['time_start']) && !empty($d['time_end'])) ? substr($d['time_start'], 0, -3) . " - " . substr($d['time_end'], 0, -3) : '00:00 - 00:00';
                    $out[$day['date']][$d['fk_event_date_id']] = array('time' => $time, 'description' => $d['description'], 'address' => $d['address'], 'available' => $this->getPlaces($d['fk_event_date_id']));
                }
            }
        return $out;
    }

    /**
     * Ritorna i posti dell'appuntamento
     *  @param id: identificatore appuntamento
     *  @param type: tipo dato restituito -> 'available': posti disponibili, 'total': posti totali disponibili, 'taken': posti presi
     */
    public function getPlaces($id, $type = 'available')
    {
        global $db, $core;

        $tot_places = $db->select($core->t_events_d, "S", "id='{$id}'", "places");
        $taken_places = $db->select($core->t_events_sd, "S", "fk_event_date_id='{$id}'", "COUNT(*)");

        switch ($type) {
            case 'available':
                return $tot_places - $taken_places;
                break;
            case 'total':
                return $tot_places;
                break;
            case 'taken':
                return $taken_places;
                break;
            default:
                break;
        }
    }

    /**
     * Ritorna tutti gli appuntamenti a cui è iscritto un subscriber
     *  @param subscr_id: identificatore dell' iscritto
     *  @param event_id: se settato, prende solo quelli relativi ad un eveno specifico (OPTIONAL)
     */
    public function getDateSubscriber($subscr_id, $event_id = false)
    {
        global $db, $core;

        if ($event_id)
            $out = $db->select("{$core->t_events_sd} tsd JOIN {$core->t_events_d} td ON td.id=tsd.fk_event_date_id", "A", "tsd.fk_subscriber_id='{$subscr_id}' AND td.fk_event_id='{$event_id}'", "fk_event_date_id");
        else
            $out = $db->select($core->t_events_sd, "A", "fk_subscriber_id='{$subscr_id}'", "fk_event_date_id");

        return getIndexedArray($out, null, 'fk_event_date_id');
    }

    /**
     * Ritorna le informazioni dell'iscritto
     */
    public function getSubscriberData($id)
    {
        global $db, $core;
        return $db->select($core->t_events_s, "R", "id='{$id}'");
    }

    /**
     * Ritorna tutti gli iscritti ad uno specifico evento
     */
    public function exportSubscribers()
    {
        global $db;

        $event_id = $_GET['event_id'];
        require_once('excel.class.php');
        $excel = new Excel();

        $data = array();
        $datesList = $this->getDatesList($event_id);

        foreach ($datesList as $day => $dates)
            foreach ($dates as $id => $info) {
                $sql = "SELECT * FROM {$core->t_events_s} WHERE id IN (SELECT fk_subscriber_id FROM {$core->t_events_sd} WHERE fk_event_date_id='{$id}')";
                $data[$info['description']] =  array('sql' => $sql, 'head' => getLabel('_EVENTS_SUBSCRIBERS') . " a: {$info['description']}", 'altcolor' => false);
            }

        $excel->quickXLS(getLabel('_EVENTS_SUBSCRIBERS_LIST'), $data, true);
    }

    /**
     * Ritorna tutti gli iscritti ad uno specifico appuntamento
     */
    public function exportDateSubscribers()
    {
        global $db;

        $date_id = $_GET['date_id'];
        require_once('excel.class.php');
        $excel = new Excel();
        $sql = "SELECT * FROM {$core->t_events_s} WHERE id IN (SELECT fk_subscriber_id FROM {$core->t_events_sd} WHERE fk_event_date_id='{$date_id}')";
        $data = array();

        $description = $db->select($core->t_events_d, "S", "id='{$date_id}'", "container_description");
        $data[$description] =  array('sql' => $sql, 'head' => getLabel('_EVENTS_SUBSCRIBERS') . " a: {$description}", 'altcolor' => false);
        $excel->quickXLS(getLabel('_EVENTS_SUBSCRIBERS_DATES_LIST'), $data, true);
    }

    /**
     * Invia mail all'iscritto
     */
    private function sendMail($mode, $dates = null)
    {
        global $db, $core;

        require_once('mailer.class.php');
        $mail = new Mailer();

        switch ($mode) {
            case 'add':
                $event_title = $db->select($core->t_events, 'S', "id={$_POST['fk_event_id']}", "container_title");
                $subject = "Registrazione all'evento $event_title";
                $body = "<p>Gentile <b>[NAME]</b>,<br/>
				grazie per esserti registrato all'evento <b>$event_title</b>
				per i seguenti appuntamenti:</p>
                <ul>";
                if (!empty($dates))
                    foreach ($dates as $d) {
                        $row = $db->select($core->t_events_d, 'R', "id='{$d}'");
                        $body .= "<li>il " . convertDate($row['date']) . " " . substr($row['time_start'], 0, -3) . "-" . substr($row['time_end'], 0, -3) . " in " . "<strong>" . $row['address'] . "</strong>" . "</li>";
                        // $datestart = date('Ymd\THis\Z', strtotime($row['date'] . ' ' . $row['time_start']) - intval(date('Z')));
                        // $dateend = date('Ymd\THis\Z', strtotime($row['date'] . ' ' . $row['time_end']) - intval(date('Z')));
                        // $body .= " <a href='https://www.google.com/calendar/event?action=TEMPLATE&amp;dates={$datestart}%2F{$dateend}&amp;text=" . urlencode($event_title) . "&amp;location=" . urlencode($row['address']) . "&amp;details={$row['container_description']}'>Aggiungi a Google Calendar</a>&nbsp;";
                        // $body .= " <a href='{$core->site_url}download/downloader_ics.php?id={$row['id']}'>Scarica file per Outlook</a>";
                    }
                $body .= "</ul> <p> Distinti Saluti <br/> {$core->company} </p>";
                break;
        }

        // implementazione iCal
        // $first = $dates[0];
        // $end = end($dates);
        // $startData = $db->select($core->t_events_d, 'R', "id='{$first['id']}'");
        // $end = $db->select($core->t_events_d, 'R', "id='{$end['id']}'");

        // $given = new DateTime("{$startData['date']} {$startData['time_start']}", new DateTimeZone("Europe/Rome"));
        // $given->setTimezone(new DateTimeZone("GMT"));
        // $start = $given->format("Ymd\THis\Z");

        // $given = new DateTime("{$end['date']} {$end['time_end']}", new DateTimeZone("Europe/Rome"));
        // $end = $given->format("Ymd\THis\Z");

        // require_once('ics.class.php');
        // $ics = new ICS(array(
        //     'description' => $startData['container_description'],
        //     'location' => $startData['address'],
        //     //'url' => $link,
        //     'dtstart' => $start,
        //     'dtend' => $end,
        //     'summary' => $event_title
        // ));
        
        // $mailer->setIcal($ics->to_string());
        $mail->quickMultiple($body, array(array('name' => $_POST['fname'] . " " . $_POST['lname'], 'email' => $_POST['email'])), $subject, array(), array(), true);
        $mail->close();
    }
}
