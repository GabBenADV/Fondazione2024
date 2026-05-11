<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Langs
{

    public $admincp_lang; //Lingua corrente per admincp
    public $frontend_lang; //Lingua corrente frontend
    public $frontend_url; //Lingua corrente frontend
    public $frontend_country; //Country corrente frontend
    public $locale; //Locale corrente frontend
    public $cookieTime;

    public function __construct($scriptOnly = false)
    {
        global $core;

        $this->cookieTime = time() + 60 * 60 * 24 * 30;

        $data = $this->getLanguageAdmincp();
        $this->admincp_lang = $data['lang'];

        $data = $this->getLanguageFrontend();
        $this->frontend_lang = $data['lang'];
        if ($core->country_check && isset($data['country']))
            $this->frontend_country = $data['country'];
        $this->frontend_url = SITEURL . "{$this->frontend_lang}/";
        $this->locale = $data['locale'];
    }

    public function getAll($active = false, $visible = false)
    {
        global $db, $core;

        $str = '1 AND 1';
        if ($active) {
            $str .= " AND active<>'N'";
        }
        if ($visible)
            $str .= " AND visible=1";

        return $db->select($core->t_lng_l, 'A', $str);
    }

    //Ritorna la lista delle lingue di admincp 
    public function getAdminCPLanguages()
    {
        global $db, $core;

        return $db->select($core->t_lng_l, 'A', "active='B' OR active='A'");
    }

    //Ritorna la lista delle lingue del sito 
    public function getSiteLanguages()
    {
        global $db, $core;

        return $db->select($core->t_lng_l, 'A', "active='F' OR active='A'");
    }

    /**
     * Carica la lingua corrente del frontend
     */
    public function getLanguageFrontend()
    {
        global $core, $db;

        $default = array();
        $site_langs = $this->getSiteLanguages();

        //1. Controllo se nell'uri c'è selezionata la lingua
        if (isset($_GET['lang'])) {
            $isLang = $db->select($core->t_lng_l, 'R', "symbol='{$_GET['lang']}' AND (active='F' OR active='A')", "symbol, id");
            if (!empty($isLang)) {
                $_COOKIE['SITE_LANG'] = $isLang['symbol'];
                $default['lang'] = $isLang['symbol'];

                if ($core->country_check) {
                    if (isset($_COOKIE['SITE_COUNTRY'])) {
                        $country = $_COOKIE['SITE_COUNTRY'];
                    } else
                        $country = $db->select("{$core->t_lng_countries} tc JOIN {$core->t_lng_cl} tl ON tc.id=tl.fk_language_id", 'S', "fk_language_id='{$isLang['id']}'", "tc.country_code");
                    if (empty($country))
                        $country = $core->site_country;
                    $default['country'] = $country;
                    setcookie('SITE_COUNTRY', $country, $this->cookieTime, "/");
                }
            }
        } else

            //2. Già settata lingua in cookie

            if (isset($_COOKIE['SITE_LANG'])) {

                $default['lang'] = $_COOKIE['SITE_LANG'];
                if (in_array_r($default['lang'], $site_langs))
                    $default['lang'] = isset($default['lang']) ? $default['lang'] : $core->site_lang;
                else
                    $default['lang'] = $core->site_lang;
                if ($core->country_check)
                    $default['country'] = isset($_COOKIE['SITE_COUNTRY']) ? $_COOKIE['SITE_COUNTRY'] : $core->site_country;
            }

            //3. Rilevamento automatico

            else {

                $default = $this->getUserAgentLanguage();

                if (in_array_r($default['lang'], $site_langs))
                    $default['lang'] = isset($default['lang']) ? $default['lang'] : $core->site_lang;
                else
                    $default['lang'] = $core->site_lang;

                if ($core->country_check) {
                    $default['country'] = isset($default['country']) ? $default['country'] : $core->site_country;
                    $_COOKIE['SITE_COUNTRY'] = $default['country'];
                }
            }
        setcookie('SITE_LANG', $default['lang'], $this->cookieTime, "/");
        $default['locale'] = setlocale(LC_ALL, $db->select($core->t_lng_l, 'S', "symbol='{$default['lang']}'", 'locale'));

        return $default;
    }

    /**
     * Carica la lingua corrente dell'admincp
     */
    public function getLanguageAdmincp()
    {
        global $core;

        $default = array();
        $admincp_langs = $this->getAdminCPLanguages();

        //1. Già settata lingua in cookie

        if (isset($_COOKIE['ADMINCP_LANG'])) {

            $default['lang'] = $_COOKIE['ADMINCP_LANG'];
            if (in_array_r($default['lang'], $admincp_langs))
                $default['lang'] = isset($default['lang']) ? $default['lang'] : $core->lang;
            else
                $default['lang'] = $core->lang;
        }

        //2. Rilevamento automatico

        else {
            $default = $this->getUserAgentLanguage();
            if (in_array_r($default['lang'], $admincp_langs))
                $default['lang'] = isset($default['lang']) ? $default['lang'] : $core->lang;
            else
                $default['lang'] = $core->lang;

            $_COOKIE['ADMINCP_LANG'] = $default['lang'];
        }

        return $default;
    }

    private function getUserAgentLanguage()
    {
        global $db, $core;

        $string = $_SERVER['HTTP_ACCEPT_LANGUAGE'];

        //Prelevo la prima parte della stringa

        if ($pos = strpos($string, ';') !== false) {
            $langsString = substr($string, 0, strpos($string, ';'));
        } else {
            $langsString = $string;
        }

        //Rilevo lingua e nazione

        $langsList = explode(',', $langsString);

        //Ho sia lingua che nazione

        if (strpos($langsList[0], '-') !== false) {
            list($lang, $country) = explode('-', $langsList[0]);
        }

        //Non ho la nazione

        else {
            $lang = $langsList[0];
            $langId = $db->select($core->t_lng_l, 'S', "symbol='{$langsList[0]}'", "id");
            $country = $db->select("{$core->t_lng_countries} tc JOIN {$core->t_lng_cl} tl ON tc.id=tl.fk_language_id", 'S', "fk_language_id='{$langId}'", "tc.country_code");
        }

        return array('lang' => $lang, 'country' => $country);
    }

    /**
     * Ritorna la lista di tutte le country disponibili per il frontend o, in alternativa per il backend
     */
    public function getCountriesList($frontend = true)
    {
        global $db, $core;

        $out = array();
        $activeLangs = $db->select($core->t_lng_l, 'A', ($frontend ? "active IN ('F','A')" : "active IN ('B','A')"), "id, symbol");
        $availableLangs = getIndexedArray($activeLangs, null, 'id');
        $activeLangs = getIndexedArray($activeLangs, 'id', 'symbol');
        $availableLangs = implode(',', $availableLangs);
        $continents = $db->select($core->t_lng_continents);

        foreach ($continents as $cnt) {

            $countries = $db->select("{$core->t_lng_countries} tc JOIN {$core->t_lng_cl} tl ON tl.fk_country_id = tc.id", 'A', "fk_continent_id={$cnt['id']} AND active=1 AND tl.fk_language_id IN ($availableLangs) GROUP BY country_code ORDER BY country_name ", "country_name, country_code, fk_language_id");
            if (is_array($countries)) {

                $out[$cnt['continent']] = array();
                foreach ($countries as $c) {

                    $out[$cnt['continent']][] = array(
                        'country' => $c['country_name'],
                        'flag' => $c['country_code'],
                        'languages' => $activeLangs[$c['fk_language_id']]
                    );
                }
            }
        }
        return $out;
    }

    /**
     * Le prossime funzioni mettono/tolgono le cose in Backend/Frontend e modificano la loro visibilità 
     */

    public function toggleBackend()
    {
        global $admincp, $db, $core;
        $id = sanitize($_POST['id']);

        $isBackend = $db->select($core->t_lng_l, 'R', "id={$id}");
        switch ($isBackend['active']) {
            case 'N':
                $save = 'B';
                break;
            case 'A':
                $save = 'F';
                break;
            case 'F':
                $save = 'A';
                break;
            case 'B':
                $save = 'N';
                break;
        }

        $data = array(
            'active' => $save
        );

        $db->update($core->t_lng_l, $data, "id='{$id}'");

        $admincp->response('success', getLabel('_LANG') . " " . ($save === 'B' || $save === 'A' ? getLabel('_ACTIVE') : getLabel('_DEACTIVE')), null, $save);
    }

    public function toggleFrontend()
    {
        global $admincp, $db, $core;
        $id = sanitize($_POST['id']);

        $isFrontend = $db->select($core->t_lng_l, 'R', "id={$id}");
        switch ($isFrontend['active']) {
            case 'N':
                $save = 'F';
                break;
            case 'A':
                $save = 'B';
                break;
            case 'F':
                $save = 'N';
                break;
            case 'B':
                $save = 'A';
                break;
        }

        $data = array(
            'active' => $save
        );

        $db->update($core->t_lng_l, $data, "id='{$id}'");

        $admincp->response('success', getLabel('_LANG') . " " . ($save === 'F' || $save === 'A' ? getLabel('_ACTIVE') : getLabel('_DEACTIVE')), null, $save);
    }

    public function toggleVisible()
    {
        global $admincp, $db, $core;
        $id = sanitize($_POST['id']);

        $isVisible = $db->select($core->t_lng_l, 'R', "id={$id}");
        $save = $isVisible['visible'] ? 0 : 1;

        $data = array(
            'visible' => $save
        );

        $db->update($core->t_lng_l, $data, "id='{$id}'");

        $admincp->response('success', getLabel('_LANG') . " " . ($save === 1 ? getLabel('_VISIBLE') : getLabel('_INVISIBLE')), null, $save);
    }
}
