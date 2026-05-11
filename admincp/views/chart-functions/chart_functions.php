<?php
/**
 * AdminCP Chart.js Utility Functions
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function getNewsByYear($year) {
    global $db, $core;

    $rows = $db->select($core->t_nws,'A',"date_published LIKE '%$year%'","*");
    if(!is_null($rows))
        if(is_array($rows))
            return count($rows);

    return 0;
}

function getEventsByYear($year) {
    global $db, $core;

    $rows = $db->select($core->t_events,'A',"date_published LIKE '%$year%'","*");
    if(!is_null($rows))
        if(is_array($rows))
            return count($rows);

    return 0;
}

function getDownloadByYear($year) {
    global $db, $core;

    $rows = $db->select($core->t_fe_logs,'A',"date LIKE '%$year%' AND action='download'","*");
    if(!is_null($rows))
        if(is_array($rows))
            return count($rows);

    return 0;
}

function getLoginByYear($year) {
    global $db, $core;

    $rows = $db->select($core->t_be_logs,'A',"created LIKE '%$year%' AND type='login'","*");
    if(!is_null($rows))
        if(is_array($rows))
            return count($rows);

    return 0;
}

function getFaqRatingByYear($year) {
    global $db, $core;

    $rows = $db->select($core->t_faq_r,'A',"created LIKE '%$year%'","*");
    if(!is_null($rows))
        if(is_array($rows))
            return count($rows);

    return 0;
}

function getLabelsByLang($lang) {
    global $db, $core;

    $rows = $db->select($core->t_lbl_t,'A',"lang LIKE '$lang'","*");
    if(!is_null($rows))
        if(is_array($rows))
            return count($rows);

    return 0;
}
?>
