<?php

	if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

	getSitemap();

	function getSitemap() {
        global $db, $frontend, $langs;
    ?>

    <!-- Page Title
    ============================================= -->
        <?php
        $menu = $frontend->getMenuList();
        if (!empty($menu)){ ?>
            <ul class="iconlist topmargin-sm">
                <?php recSitemap($menu); ?>
            
            <?php 
                //Pagine on nel menu
                $pages_menu= array();
                foreach($menu as $m){
                    if($m['content_type']==2)
                    $pages_menu[]= $m['record_id'];
                }
                if(!empty($pages_menu)){
                    $pages_menu= implode(',', $pages_menu);
                    $pages= $db->select("cnt_pages p JOIN cnt_pages_translations pt ON p.id=pt.fk_page_id", 'A', "pt.active=1 AND pt.lang='{$langs->frontend_lang}' AND fk_page_id NOT IN($pages_menu) AND fk_page_id NOT IN (SELECT fk_record_id FROM cnt_menus WHERE fk_cnt_content_id= 2 AND active=0) AND logged=0", "slug, title");
                    
                    foreach($pages as $p){ ?>
                        <li> > <a href="<?= $langs->frontend_url. $p['slug'] ?>.html"><?= $p['title'] ?></a></li>
                    <?php } 
                } ?>
            </ul>
            <?php }
    }
    function recSitemap($menu, $breadcrumb = ""){
        global $frontend;
        foreach ($menu as $element) { ?>
            <li> > <a href="<?= $frontend->menu_link[$element['id']]['link'] ?>" <?= !empty($frontend->menu_link[$element['id']]['target']) ? "target='{$frontend->menu_link[$element['id']]['target']}'" : "" ?>><?= $frontend->menu_link[$element['id']]['name'] ?></a></li>
            <?php if (!empty($element['submenu'])) { ?>
                <ul>
                    <?php recSitemap($element['submenu'], $breadcrumb . '/' . paranoia($element['name'])); ?>
                </ul>
            <?php }
        }
    }

?>