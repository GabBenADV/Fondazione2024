<?php

/**
 * Functions
 */

use JetBrains\PhpStorm\Internal\PhpStormStubsElementAvailable;

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

/**
 * sanitize()
 *
 * @param mixed $string
 * @param bool $trim
 * @return
 */
function sanitize($string, $trim = false, $int = false, $str = false)
{
    $string = filter_var($string, FILTER_SANITIZE_STRING);
    $string = trim($string);
    $string = stripslashes($string);
    $string = strip_tags($string);
    $string = str_replace(array('â€˜', 'â€™', 'â€œ', 'â€�'), array("'", "'", '"', '"'), $string);

    if ($trim) 
        $string = substr($string, 0, $trim);
    if ($int)
        $string = preg_replace("/[^0-9\s]/", "", $string);
    if ($str)
        $string = preg_replace("/[^a-zA-Z\s]/", "", $string);

    return $string;
}

/**
 * Effettua la sanitize() per un intero array
 * @param  [type] $array [description]
 * @return [type]        [description]
 */

function sanitizeArray($array, $trim = false, $int = false, $str = false){

	$sanitized = array();

	foreach($array as $key => $value){
		$sanitized[$key] = sanitize($value, $trim, $int, $str);
	}

	return $sanitized;

}

/**
 * redirect_to()
 *
 * @param mixed $location
 * @return
 */
function redirect_to($location)
{
    if (!headers_sent()) {
        header('Location: ' . $location);
        exit;
    } else
        echo '<script type="text/javascript">';
    echo 'window.location.href="' . $location . '";';
    echo '</script>';
    echo '<noscript>';
    echo '<meta http-equiv="refresh" content="0;url=' . $location . '" />';
    echo '</noscript>';
}

function in_array_r($needle, $haystack, $strict = false)
{
    if (!empty($haystack))
        foreach ($haystack as $item) {
            if (($strict ? $item === $needle : $item === $needle) || (is_array($item) && in_array_r($needle, $item, $strict))) {
                return true;
            }
        }
    return false;
}

/**
 * Cerca un elemento dell'array cercando in uno dei campi
 */
function in_array_multi($array, $field, $value)
{
    foreach ($array as $key => $item) {
        if ($item[$field] === $value) {
            return $item;
        }
    }
    return false;
}

/**
 * cleanOut()
 *
 * @param mixed $text
 * @return
 */
function cleanOut($text)
{
    $text = strtr($text, array('\r\n' => "", '\r' => "", '\n' => ""));
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $text = str_replace('<br>', '<br />', $text);
    return stripslashes($text);
}

/**
 * getTime()
 *
 * @return
 */
function getTime()
{
    $timer = explode(' ', microtime());
    $timer = $timer[1] + $timer[0];
    return $timer;
}

/**
 *
 * cutString()
 * @param $testo $maxChars
 */
function cutString($text, $maxChars = 10)
{
    $nchars = strlen($text);
    if ($nchars > $maxChars) {
        return substr($text, 0, $maxChars) . "...";
    } else {
        return $text;
    }
}

/**
 * Scorre un cazzo di array, proveniente forse dal db e mi fa un cavolo di array con id->value e l'id può essere vuoto
 *
 * @param array: array di dato
 * @param value: indice del valore da mettere come value (OPTIONAL: mette tutto l'elemento)
 * @param key: indice del valore da mettere come chiave (OPTIONAL: mette un elemento nuovo con indice normale)
 * @param translate: indica se bisogna tradurre il valore (OPTIONAL: trasla nella lingua corrente il value se è un etichetta)
 */
function getIndexedArray($array, $key = null, $value = null, $translate = false)
{

    $retArray = array();
    if (!empty($array)) {
        foreach ($array as $a) {
            $data = (is_null($value)) ? $a : ($translate ? getLabel($a[$value]) : $a[$value]);
            if (is_null($key)) {
                $retArray[] = $data;
            } else {
                $retArray[$a[$key]] = $data;
            }
        }
    }

    return $retArray;
}

/**
 * Converte una data per la visualizzazione o la memorizzazione a DB
 */

function convertDate($date, $fromDB = true, $format = 'd/m/Y')
{

    if ($fromDB) {
        //Se la data è nulla restituisco stringa vuota
        if ($date === '0000-00-00' || $date === '0000-00-00 00:00:00' || is_null($date)) {
            return '';
        }
        $convertedDate = date($format, strtotime($date));
    } else {
        //Se la data è vuota restituisco stringa nulla
        if ($date === '') {
            return '0000-00-00';
        }

        $date = str_replace('/', '-', $date);
        if (!$convertedDate = date('Y-m-d', strtotime($date))) {
            return false;
        }
    }
    return $convertedDate;
}

function convertGlobalDate($dateString, $fromFormat = 'Y-m-d H:i:s', $toFormat = 'd/m/Y H:i:s')
{
    global $langs;
    $myDateTime = DateTime::createFromFormat($fromFormat, $dateString);
    return $myDateTime->format($toFormat);
}

/**
 * Recupera la traduzione di un'etichetta da DB.
 */

/*function getLabel($label)
{
    global $langs, $admincp;
    require_once(LIB . 'labels.class.php');
    $lbl = new Labels();
        $lang = $langs->frontend_lang;

    return html_entity_decode($lbl->getTranslation($label, $lang), ENT_QUOTES, 'UTF-8');
}*/

function getLabel($label, $is_admincp = false)
{
    global $langs, $admincp;
    require_once(LIB . 'labels.class.php');
    $lbl = new Labels();
    return html_entity_decode($lbl->getTranslation($label, isset($admincp) || $is_admincp ? $langs->admincp_lang : $langs->frontend_lang), ENT_QUOTES, 'UTF-8');
}

function getDateString($start, $end = '')
{
    if ($start != '' && $end != '') {
        list($yearB, $monthB, $dayB) = explode('-', date('Y-m-d', strtotime($start)));
        list($yearE, $monthE, $dayE) = explode('-', date('Y-m-d', strtotime($end)));

        $monthBL = ucfirst(utf8_encode(strftime('%b', strtotime($start))));
        $monthEL = ucfirst(utf8_encode(strftime('%b', strtotime($end))));

        if ($yearE - $yearB > 0) {
            $date = "{$dayB} {$monthBL} {$yearB} / {$dayE} {$monthEL} {$yearE}";
        } else if ($monthE - $monthB > 0) {

            $date = "{$dayB} {$monthBL} - {$dayE} {$monthEL} {$yearE}";
        } else if ($dayE - $dayB > 0) {
            $date = "{$dayB}-{$dayE} {$monthEL} {$yearE}";
        } else {
            $date = "{$dayE} {$monthEL} {$yearE}";
        }
    } else if ($start != '') {

        list($yearB, $monthB, $dayB) = explode('-', date('Y-m-d', strtotime($start)));
        $monthBL = ucfirst(utf8_encode(strftime('%b', strtotime($start))));

        $date = "{$dayB} {$monthBL} {$yearB}";
    } else if ($end != '') {

        list($yearE, $monthE, $dayE) = explode('-', date('Y-m-d', strtotime($end)));
        $monthEL = ucfirst(utf8_encode(strftime('%b', strtotime($end))));

        $date = "{$dayE} {$monthEL} {$yearE}";
    }
    return $date;
}


function getRowById($table, $id, $and = false, $is_admin = true)
{

    global $db;
    $id = sanitize($id, 8, true);
    if ($and) {
        $sql = "SELECT * FROM " . (string) $table . " WHERE id = '" . $db->escape((int) $id) . "' AND " . $db->escape($and) . "";
    } else
        $sql = "SELECT * FROM " . (string) $table . " WHERE id = '" . $db->escape((int) $id) . "'";

    $row = $db->query($sql);

    if (count($row) > 0)
        $row = $row[0];
    else
        $row = false;

    if ($row) {
        return $row;
    } else {
        if ($is_admin)
            // $this->error('You have selected an Invalid Id - #'.$id, 'Core::getRowById()');
            return null;
    }
}

function getValue($what, $table, $where = '1=1')
{
    global $db;

    $sql = "SELECT $what FROM $table WHERE $where";
    $row = $db->query($sql);

    return !empty($row) > 0 ? $row[0][$what] : false;
}

function getValues($what, $table, $where = '1=1')
{
    global $db;
    $sql = "SELECT $what FROM $table WHERE $where";
    $row = $db->query($sql);

    return ($row) ? $row : 0;
}

/**
 * Genera un codice casuale di length cifre
 * se si iseriscono gli altri paramentri li genera fino a quando non trova più duplicati
 */
function generateCode($length, $table = null, $field = null)
{
    $characters = '01234567890123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvz01234567890123456789';
    $charactersLength = strlen($characters);
    $barcode = '';
    $check = 1;
    while ($check > 0) {
        $barcode = '';
        for ($i = 0; $i < $length; $i++) {
            $barcode .= $characters[rand(0, $charactersLength - 1)];
        }

        $check = 0;
        if (!is_null($table))
            $check = getValue('count(*)', $table, "$field='$barcode'");

        if ($check == 0) break;
    }

    return $barcode;
}

//Funzioni per criptare e decriptare dati con chiave simmetrica ($key dev'essere uguale)
function encrypt($plaintext, $key = "7We&j!Ij^fBu")
{
    $ivlen = openssl_cipher_iv_length($cipher = "AES-256-CBC");
    $iv = openssl_random_pseudo_bytes($ivlen);
    $ciphertext_raw = openssl_encrypt($plaintext, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
    $hmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
    $ciphertext = base64_encode($iv . $hmac . $ciphertext_raw);
    return $ciphertext;
}

function decrypt($ciphertext, $key = "7We&j!Ij^fBu")
{
    $c = base64_decode($ciphertext);
    $ivlen = openssl_cipher_iv_length($cipher = "AES-256-CBC");
    $iv = substr($c, 0, $ivlen);
    $hmac = substr($c, $ivlen, $sha2len = 32);
    $ciphertext_raw = substr($c, $ivlen + $sha2len);
    $original_plaintext = openssl_decrypt($ciphertext_raw, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
    $calcmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);
    if (hash_equals($hmac, $calcmac)) //PHP 5.6+ timing attack safe comparison
    {
        return $original_plaintext;
    } else
        return false;
}


function getPageUrl($page_id, $lang = false)
{
    global $db, $core, $langs;

    $page_id = intval($page_id);
    $lang = $lang ? $lang : $langs->frontend_lang;
    $base_url = "{$core->site_url}{$lang}/";
    $url = null;

    if ($page_id === 1)
        return $base_url;

    $checkmenu = $db->select($core->t_menus, "R", "fk_cnt_content_id=2 AND fk_record_id='{$page_id}' AND lang='{$lang}' AND active=1");

    if (!empty($checkmenu)) {
        $end_url = $checkmenu['page_slug'];
        $next_url = "";
        while (!is_null($checkmenu['parent_id'])) {
            $checkmenu = $db->select($core->t_menus, "R", "id='{$checkmenu['parent_id']}' AND active=1");
            if (!empty($checkmenu))
                $next_url .= $checkmenu['page_slug'] . "/";
        }
        $url = $base_url . $next_url . $end_url;
    } else {
        $page_slug = $db->select($core->t_pages_t, "S", "fk_page_id='{$page_id}' AND lang='{$lang}' AND active=1", "slug");
        if (!empty($page_slug))
            $url = $base_url . $page_slug;
    }

    return $url;
}

function getBrowser($user_agent){
    $t = strtolower($user_agent);
    $t = " " . $t;
    if     (strpos($t, 'opera'     ) || strpos($t, 'opr/')     ) return 'Opera'            ;   
    elseif (strpos($t, 'edge'      )                           ) return 'Edge'             ;   
    elseif (strpos($t, 'chrome'    )                           ) return 'Chrome'           ;   
    elseif (strpos($t, 'safari'    )                           ) return 'Safari'           ;   
    elseif (strpos($t, 'firefox'   )                           ) return 'Firefox'          ;   
    elseif (strpos($t, 'msie'      ) || strpos($t, 'trident/7')) return 'Internet Explorer';
    return 'Unkown';
}

function byteConvert($bytes)
{
    if ($bytes == 0)
        return "0.00 B";

    $s = array('B', 'KB', 'MB', 'GB', 'TB', 'PB');
    $e = floor(log($bytes, 1024));

    return round($bytes/pow(1024, $e), 2).$s[$e];
}