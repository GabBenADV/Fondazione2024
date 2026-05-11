<?php

/**
 * Notifications Class
 */

if (!defined("_VALID_PHP"))
	die('Direct access to this location is not allowed.');

class Notifications
{

	function addSubscription()
	{
		global $core, $db;

		if (!empty($_POST['endpoint'])) {
			$endpoint = sanitize($_POST['endpoint']);
			$check = intval(getValue("COUNT(*)", $core->t_notifications, "endpoint='{$endpoint}'"));
			if (!$check) {

				$data = [
					'fk_user_id' => 'null',
					'endpoint' => $endpoint,
					'created' => 'NOW()'
				];
				$db->insert($core->t_notifications, $data);
			}
		}
		return array('rtype' => 'data', 'data' => array('result' => true));
	}
}
