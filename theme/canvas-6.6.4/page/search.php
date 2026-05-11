<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $langs, $db, $frontend;
require_once(THEMEDIR.'page/functions/functions.class.php');

if (!empty($_GET['q'])) {

    $mysql_safe['q'] = $db->escape($_GET['q']);

    // Cerco tra i contenuti
    $sql = "SELECT m.id AS menu_id, p.id, pt.title, pt.description
	        FROM cnt_pages p
	        JOIN cnt_menus m ON m.fk_record_id=p.id
	        JOIN cnt_pages_translations pt ON pt.fk_page_id=p.id
	        WHERE pt.lang = '$langs->frontend_lang' AND pt.active=1 AND m.fk_cnt_content_id='2' AND (
	            pt.title LIKE '%$mysql_safe[q]%' OR pt.abstract LIKE '%$mysql_safe[q]%' OR pt.body LIKE '%$mysql_safe[q]%' OR pt.keywords LIKE '%$mysql_safe[q]%' OR
	            m.name LIKE '%$mysql_safe[q]%' 
	        ) AND m.active=1 AND m.lang = '$langs->frontend_lang' 
	        ORDER BY p.created DESC
            LIMIT 30";
    $pagine = $db->query($sql);

    // Cerco tra le news
    $sql = "SELECT n.id AS id
	        FROM nws_news n JOIN nws_translations nt ON nt.fk_news_id=n.id
	        JOIN nws_categories c ON c.id=n.fk_cat_id
	        WHERE nt.active=1 AND (nt.title LIKE '%$mysql_safe[q]%' OR nt.abstract LIKE '%$mysql_safe[q]%' OR nt.body LIKE '%$mysql_safe[q]%') AND nt.lang='{$langs->frontend_lang}' AND (n.date_expire IS NULL OR n.date_expire > NOW())
	        ORDER BY n.date_published DESC
	        LIMIT 30";
    $news = getIndexedArray($db->query($sql), null, 'id');

    // Cerco tra gli eventi
    $sql = "SELECT e.id AS id
	        FROM events e
	        JOIN events_translations et ON et.fk_event_id=e.id
	        JOIN events_categories c ON c.id=e.fk_cat_id
	        WHERE et.active=1 AND (et.title LIKE '%$mysql_safe[q]%' OR et.abstract LIKE '%$mysql_safe[q]%' OR et.body LIKE '%$mysql_safe[q]%') AND et.lang='{$langs->frontend_lang}' AND (e.date_expire IS NULL OR e.date_expire > NOW())
	        ORDER BY e.date_published DESC
	        LIMIT 30";
    $events = getIndexedArray($db->query($sql), null, 'id');

    // Cerco tra i titoli degli allegati
    $sql = "SELECT DISTINCT d.id
	        FROM doc_docs d JOIN doc_links l ON l.fk_doc_id=d.id JOIN doc_versions v ON v.fk_doc_id=d.id AND v.active=1
	        WHERE d.title LIKE '%$mysql_safe[q]%'
	        LIMIT 30";

    $allegati = getIndexedArray($db->query($sql), null, 'id');
    $occorrenze = count($pagine) + count($allegati) + count($news) + count($events);
} else {
    $occorrenze = 0;
}
?>

<div class="row gutter-40 col-mb-60">
    <div class="postcontent col-lg-9">
        <h4 class="color"><strong>Risultati per "<?= $_GET['q']?>"</strong></h4>

        <?php
        if ($occorrenze > 0) {
            if (!empty($pagine)) { ?>
                <h3 class="mb-3"><?= getLabel("_PAGES_LIST") ?>&#160;&#160;<i class="icon-screen"></i></h3>
                <ul class="iconlist mb-0">
                    <?php
                    searchResult($pagine,null,"pages",0); ?>
                </ul>
                <hr>
            <?php }

            if (!empty($news)) { ?>
                <h3 class="mb-3"><?= getLabel("_NEWS_LIST") ?>&#160;&#160;<i class="icon-news"></i></h3>
                <div class="row">
                    <?php
                    $sql = "SELECT * FROM nws_categories";
                    $cat_news = getIndexedArray($db->query($sql), 'id');

                    if (!empty($cat_news)) {
                        foreach ($cat_news as $id => $data) {
                            if(is_array($news)) {
                                $lEl = end($news);
                                foreach($news as $nw) {
                                    $implNews .= "'" . $nw . "'";
                                    if($nw !== $lEl) {
                                        $implNews .= ",";
                                    }
                                }
                            }
                            $sql = "SELECT nt.slug, nt.title, n.date_published, n.image
                            FROM nws_news n INNER JOIN nws_translations nt ON nt.fk_news_id=n.id
	                        WHERE n.id IN ($implNews) AND n.fk_cat_id='{$id}' AND nt.lang='{$langs->frontend_lang}'
	                        ORDER BY n.date_published DESC
	                        LIMIT 30";
                            $ns = $db->query($sql);
                            searchResult($ns,$data,"news",3);
                        }
                    } ?>
                </div>
                <hr>
            <?php }

            if (!empty($events)) { ?>
                <h3 class="mb-3"><?= getLabel("_EVENTS_LIST") ?>&#160;&#160;<i class="icon-line-calendar"></i></h3>
                <div class="row">

                    <?php
                    $sql = "SELECT * FROM events_categories";
                    $cat_events = getIndexedArray($db->query($sql), 'id');

                    if (!empty($cat_events)) {
                        foreach ($cat_events as $id => $data) {
                            if(is_array($events)) {
                                $lastElement = end($events);
                                foreach($events as $ev) {
                                    $impl .= "'" . $ev . "'";
                                    if($ev !== $lastElement) {
                                        $impl .= ",";
                                    }
                                }
                            }
                            $sql = "SELECT et.slug, et.title, e.date_start, e.date_end, e.image FROM events e INNER JOIN events_translations et ON et.fk_event_id=e.id 
                            WHERE e.id IN({$impl}) AND e.fk_cat_id='{$id}' AND et.lang='{$langs->frontend_lang}'
	                        ORDER BY e.date_published DESC
	                        LIMIT 30";
                            $es = $db->query($sql);
                            searchResult($es,$data,"events",5);
                        }
                    } ?>
                </div>
            <?php }
        } else { ?>
            <h4><?= getLabel("_NO_RESULT") ?></h4>
        <?php } ?>
    </div>

    <!-- Sidebar
============================================= -->

    <div class="sidebar col-lg-3">

        <div class="sidebar-widgets-wrap">

            <div class="widget widget_links widget-li-noicon clearfix">

                <?php $categorie = getIndexedArray($db->select("categorie", 'A'), 'id', 'nome', true);

                if (!empty($categorie) && !empty($allegati)) { ?>
                    <h3>Allegati trovati&#160;&#160;<i class="icon-line-file"></i></h3>
                    <div class="mb-3" id="accordion">
                        <?php foreach ($categorie as $key => $cat) {
                            $sql = "SELECT DISTINCT d.id, d.title, v.size, v.created
                                FROM doc_docs d JOIN doc_links l ON l.fk_doc_id=d.id JOIN doc_versions v ON v.fk_doc_id=d.id AND v.active=1 ";
                            $sql .= "WHERE l.fk_categoria_id='{$key}' AND d.id IN ('" . implode("','", $allegati) . "') ORDER BY v.created LIMIT 30";
                            $allegati = $db->query($sql);
                            loadAttachmentsSearch($allegati);
                        } ?>
                    </div>
                <?php } ?>
            </div>

        </div>
    </div>
</div>