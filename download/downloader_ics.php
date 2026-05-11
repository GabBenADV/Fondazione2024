<?php
define("_VALID_PHP", true);
require_once('../includes/init.inc.php');
require_once(APP . 'lib/ics.class.php');

$date_id = intval($_GET['id']);

$date = $db->select('events_dates', 'R', "id={$date_id}");
if (!empty($date)) {
	header('Content-Type: text/calendar; charset=utf-8');
	header('Content-Disposition: attachment; filename=invite.ics');

	$event_title = $db->select('events', 'S', "id={$date['fk_event_id']}", "container_title");

	$datestart = date('Y-m-d H:i:s', strtotime($date['date'] . ' ' . $date['time_start']) - intval(date('Z')));
	$dateend = date('Y-m-d H:i:s', strtotime($date['date'] . ' ' . $date['time_end']) - intval(date('Z')));

	$ics = new ICS(array(
		'location' => $date['address'],
		'description' => $date['container_description'],
		'dtstart' => $datestart,
		'dtend' => $dateend,
		'summary' => $event_title
	));

	echo $ics->to_string();
} else {
	redirect_to(getPageUrl(2));
}
