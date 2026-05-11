<?php
/**
 * AdminCP Core Class
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Core
{
	public function __construct()
	{
		$tables = getValues("*", "site_table");
		foreach ($tables as $t)
			$this->{"t_" . $t['table_ref']} = $t['table_name'];

		$this->getAdmincpSettings();
		$this->getSiteSettings();
		date_default_timezone_set('GMT');
	}

	public function validate($action)
	{
		global $admincp;

		switch ($action) {
			case 'updateSiteConfig':
				if (empty($_POST['site_name']))
					$admincp->msgs['site_name'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['site_url']))
					$admincp->msgs['site_url'] = getLabel('_REQUIRED_FIELD');
				if (empty($_POST['site_email']))
					$admincp->msgs['site_email'] = getLabel('_REQUIRED_FIELD');
				elseif (!filter_var($_POST['site_email'], FILTER_VALIDATE_EMAIL))
					$admincp->msgs['site_email'] = getLabel('_INVALID_FIELD');
		}
		
		$admincp->msgStatus();
	}

	/**
	 * Ottiene le impostazioni di AdminCP
	 */
	public function getAdmincpSettings()
	{
		global $db;

		$row = $db->select($this->t_be_settings, 'R');

		$this->perpage = $row['perpage'];
		$this->lang = $row['lang'];
		$this->flood = $row['flood'];
		$this->attempt = $row['attempt'];
		$this->version = $row['version'];
		$this->smtp_server = $row['smtp_server'];
		$this->smtp_host = $row['smtp_host'];
		$this->smtp_username = $row['smtp_username'];
		$this->smtp_password = $row['smtp_password'];
		$this->smtp_auth = $row['smtp_auth'];
		$this->smtp_secure_protocol = $row['smtp_secure_protocol'];
		$this->smtp_port = $row['smtp_port'];
	}

	/**
	 * Ottiene le impostazioni del sito frontend
	 */
	public function getSiteSettings()
	{
		global $db;

		$row = $db->select($this->t_site_settings, 'R');

		$this->site_name = $row['site_name'];
		$this->company = $row['company'];
		$this->site_url = $row['site_url'];
		$this->site_email = $row['site_email'];
		$this->theme = $row['theme'];
		$this->site_lang = $row['site_lang'];
		$this->site_country = $row['site_country'];
		$this->country_check = $row['country_check'];
		$this->offline = $row['offline'];
		$this->offline_data = $row['offline_data'];
		$this->analytics = $row['analytics'];
		$this->iubenda = null;
		/*if (!empty($row['iubenda'])) {
			$this->iubenda = [];
			foreach (explode("|", $row['iubenda']) as $v) {
				list($lng, $cod) = explode(':', $v);
				$this->iubenda["{$lng}"] = $cod;
			}
		}*/
		if (!empty(unserialize($row['iubenda']))) 
			if(is_array(unserialize($row['iubenda']))) 
				$this->iubenda = unserialize($row['iubenda']);

		$this->prevent_select = $row['prevent_select'];
		$this->recaptcha_public = $row['recaptcha_public'];
		$this->recaptcha_secret = $row['recaptcha_secret'];
		$this->frontend_perpage = $row['perpage'];
		$this->use_cache = $row['use_cache'];
	}

	/**
	 * Salva le impostazioni di AdminCP
	 */
	public function updateAdmicpConfig()
	{
		global $db, $appsec, $admincp;

		$data = array(
			'lang' => sanitize($_POST['lang']),
			'perpage' => intval($_POST['perpage']),
			'flood' => intval($_POST['flood']),
			'attempt' => intval($_POST['attempt']),
			'smtp_server' => isset($_POST['smtp_server']) ? 1 : 0,
			'smtp_host' => $_POST['smtp_host'],
			'smtp_username' => $_POST['smtp_username'],
			'smtp_password' => $_POST['smtp_password'],
			'smtp_auth' => isset($_POST['smtp_auth']) ? 1 : 0,
			'smtp_secure_protocol' => $_POST['smtp_secure_protocol'],
			'smtp_port' => $_POST['smtp_port'],
		);

		$update = $db->update($this->t_be_settings, $data);
		$appsec->writeLog("updateAdmicpConfig: SUCCESS", 'core');

		$admincp->admincp_language = sanitize($_POST['lang']);

		$this->getAdmincpSettings();

		if (!empty($update))
			$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
		else
			$admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Salva le impostazioni del sito frontend
	 */
	public function updateSiteConfig()
	{
		global $db, $appsec, $admincp, $langs;

		$data = array(
			'site_name' => sanitize($_POST['site_name']),
			'company' => sanitize($_POST['company']),
			'site_url' => sanitize($_POST['site_url']),
			'site_email' => sanitize($_POST['site_email']),
			'theme' => sanitize($_POST['theme']),
			'site_lang' => sanitize($_POST['site_lang']),
			'country_check' => isset($_POST['country_check']) ? 1 : 0,
			'site_country' => $_POST['site_country'],
			//'iubenda' => serialize(array($_POST['iubenda'] => sanitize($_POST['iubendaCode']))),
			'offline' => isset($_POST['offline']) ? 1 : 0,
			'offline_data' => (empty($_POST['offline_data'])) ? "DEFAULT(offline_data)" : sanitize($_POST['offline_data']),
			'analytics' => sanitize($_POST['analytics']),
			'recaptcha_public' => trim($_POST['recaptcha_public']),
			'recaptcha_secret' => trim($_POST['recaptcha_secret']),
			'perpage' => intval($_POST['perpage']),
			'use_cache' => isset($_POST['use_cache']) ? 1 : 0,
		);

		$list = $langs->getSiteLanguages();
        $lang = getIndexedArray($list, 'symbol', 'language');
		$iubenda = array();
		foreach($lang as $key => $value) {
			if(!empty(sanitize($_POST['iubendaCode-' . $key])))
				$iubenda[$_POST['iubenda-'. $key]] = sanitize($_POST['iubendaCode-' . $key]);
		}
		$data += array('iubenda' => serialize($iubenda));
		$update = $db->update($this->t_site_settings, $data);
		$appsec->writeLog("updateSiteConfig: SUCCESS", 'core');

		$this->getSiteSettings();

		if (!empty($update))
			$admincp->response('success', getLabel('_ACTION_UPDATE_SUCCESS'));
		else
			$admincp->response('process', getLabel('_SYSTEM_PROCCESS'));
	}

	/**
	 * Restituisce la lista dei template (ritorna le cartelle all'interno della cartella che contiene template)
	 * 
	 * @param dir: directory madre dei temi 
	 */
	function getTemplates($dir)
	{
		$getDir = dir($dir);
		$out = array();
		while (false !== ($templDir = $getDir->read())) {
			if ($templDir != "." && $templDir != ".." && $templDir != "index.php")
				$out[$templDir] = $templDir;
		}
		$getDir->close();
		return $out;
	}

	function getCountries()
	{
		global $db;
		$countries = $db->select($this->t_lng_countries, 'A', "active=1 ORDER BY country_name ASC", "country_code, country_name");
		return getIndexedArray($countries, 'country_code', 'country_name');
	}
}
?>