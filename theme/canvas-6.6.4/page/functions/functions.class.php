<?php
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');


/**
 * Metodo per la gestione degli allegati
 * 2022-09-20
 */
function loadAttachments($attachs) {
	global $core, $db; 
    ?>
        <?php
		    $rows = $db->select($core->t_cats,'A',"1 AND 1","*");
			$category = ($rows) ? $rows : array();
            if (!empty($category)) { ?>
                <div class="tabs mb-3 clearfix" id="sidebar-tabs">
                    <ul class="tab-nav clearfix">
					    <?php foreach($category as $t_cat) { ?>
                		    <li>
							    <a class="px-2" href="#tabs-<?= getLabel($t_cat['nome']) ?>"><?= getLabel($t_cat['nome']) ?></a>
						    </li>
					    <?php } ?>
                    </ul>
                    <div class="tab-container">
                            <?php foreach ($attachs as $cat => $atts) { ?>
                                <div class="tab-content clearfix" id="tabs-<?=$cat?>">
                                    <div class="posts-sm row col-mb-60">
                                        <?php
                                        foreach ($atts as $a) {
                                            $url = $core->site_url . DOWNLOADER_PATH . "downloader.php?id={$a['id']}"; ?>
                                            <div class="entry col-12 pb-3">
                                                <div class="grid-inner row g-0">
                                        	        <div class="col ps-3">
                                        		        <div class="entry-title">
                                            		        <h5 class="mb-2"><a href="<?= $url ?>"> <i class="icon-line-download"></i> <?= $a['title'] ?></a></h5>
                                        		        </div>
                                                        <div class="entry-meta">
                                                        <?php if(round($a['size'] / 1024, 1) > 0) {
                                                                $fileSize = round($a['size'] / 1024, 1) . "Kb";
                                                            }
                                                            else {
                                                                $fileSize = $a['size'] . "Byte";
                                                            }
                                                            ?>
                                                            <ul>
                                                                <li><i class="icon-calendar21"></i><?= convertDate($a['created'])?></li>
                                                                <li><i class="icon-line-hard-drive"></i><?= $fileSize ?></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                    } ?>
                                    </div>
                                </div>
                        </div>
                <?php } ?>
                </div>
			<?php } ?>
<?php } 

/**
 * Funzione per la creazione di allegati a seguito di una ricerca
 * 2022-10-05
 */
function loadAttachmentsSearch($attachs) {
    global $core, $db; 
    ?>
    <?php
    $rows = $db->select($core->t_cats,'A',"1 AND 1","*");
    $category = ($rows) ? $rows : array();
    if (!empty($category)) { ?>
        <div class="tabs mb-3 clearfix" id="sidebar-tabs">
            <ul class="tab-nav clearfix">
                <?php foreach($category as $t_cat) { ?>
                    <li>
                        <a class="px-2" href="#tabs-<?= getLabel($t_cat['nome']) ?>"><?= getLabel($t_cat['nome']) ?></a>
                    </li>
                <?php } ?>
            </ul>
            <div class="tab-container">
                <div class="tab-content clearfix" id="tabs-<?=$attachs['id']?>">
                    <div class="posts-sm row col-mb-60">
                        <?php
                        foreach ($attachs as $a) {
                            $flag = 0;
                            if(!is_array($a)) {
                                $a = $attachs;
                                $flag = 1;
                            }
                            $url = $core->site_url . DOWNLOADER_PATH . "downloader.php?id={$a['id']}"; ?>
                            <div class="entry col-12 pb-3">
                                <div class="grid-inner row g-0">
                                    <div class="col ps-3">
                                        <div class="entry-title">
                                            <h5 class="mb-2"><a href="<?= $url ?>"> <i class="icon-line-download"></i> <?= $a['title'] ?></a></h5>
                                        </div>
                                        <div class="entry-meta">
                                        <?php if(round($a['size'] / 1024, 1) > 0) {
                                                $fileSize = round($a['size'] / 1024, 1) . "Kb";
                                            }
                                            else {
                                                $fileSize = $a['size'] . "Byte";
                                            } ?>
                                            <ul>
                                                <li><i class="icon-calendar21"></i><?= convertDate($a['created'])?></li>
                                                <li><i class="icon-line-hard-drive"></i><?= $fileSize ?></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                if($flag === 1) {
                                    break;
                                }
                        } ?>
                    </div>
                </div>
            </div>
        </div>
<?php }
}

/**
 * Funzione per creare una mappa google
 */
function map() { ?>
<!-- INSERIRE API KEY -->
    <section class="gmap vh-40 vh-md-60" data-latitude="45.304840" data-longitude="8.399910" data-maptype="ROADMAP" data-zoom="13" data-scrollwheel="false" 
    data-markers='[{ latitude:45.304840, longitude:8.399910, html: "<div class=\"p-2\" style=\"width: 300px;\"><h4 class=\"mb-2\">Hi! We are <span>Adverteaser!</span></h4><p class=\"mb-0\" style=\"font-size:1rem;\">Our mission is ...</p></div>", icon: { image: "../../images/logo.png", iconsize: [32, 39], iconanchor: [13,39] } }]'></section>
<?php } ?>

<?php
/**
 * Funzione per creare un carosello di immagini
 */
function portfolioCarousel($gallery) {
    
    // se voglio mettere il nome alla gallery (es. "Evento di prova" gallery)
    global $frontend;
    if($frontend->type === 'page') {
        $slug = paranoia($frontend->slug);
        $slug = str_replace("-"," ",(string)$slug);
    }
    else {
        $title = paranoia($frontend->title);
        $title = str_replace("-"," ",(string)$title);
    }
    $galleryTitle = ($slug) ? $slug : $title;
    
    if(!empty($gallery)) { ?>
    <div class="widget clearfix">
        <h4>Photogallery</h4>
        <div id="oc-portfolio-sidebar" class="owl-carousel carousel-widget" data-items="1" data-margin="10" data-loop="true" data-nav="false" data-autoplay="5000">
        <?php foreach($gallery as $image) { ?>
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a href="#">
                        <img src="<?=$image['img']?>" alt="Image">
                    </a>
                    <div class="bg-overlay">
                        <div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
                            <a href="<?=$image['img']?>" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="zoomIn" data-hover-speed="350" data-lightbox="image"><i class="icon-line-plus"></i></a>
                        </div>
                        <div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
                    </div>
                </div>
                <div class="portfolio-desc center pb-0">
                    <h3><a href="#"><?=$image['description']?></a></h3>
                    <span><a href="#"><?=$image['name']?></a></span>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
<?php }
}

function searchResult($es,$data,$type,$id) {

    global $db,$frontend,$langs;

    if (!empty($es)) { ?>
        <div class="col-md-12">
            <!--<?php if(!empty(getLabel($data['local_const']))) { ?>
                <h5 class="mb-2"><?= getLabel($data['local_const']) ?>:</h5>
            <?php } ?>-->
            <br>
            <ul class="iconlist mb-0">
            <?php
            $menu_id = $db->select("cnt_menus", "S", "fk_cnt_content_id={$id} AND fk_record_id='{$data['id']}' AND lang='{$langs->frontend_lang}' ", 'id');
            foreach ($es as $e) {
                if (!empty($e['image']) && file_exists(UPLOADPATH . "{$type}/" . $e['image'])) {
                    $thumb_image = UPLOADURL . "{$type}/" . $e['image'];
                } else if($type !== "pages") {
                    $thumb_image = UPLOADURL . "default_img/{$type}_img.jpg";
                }
                if ($menu_id || $type === "pages") { ?>
                    <div class="row">
                    <?php if(!is_null($thumb_image)) { ?>
                        <div class="col-md-4">
                            <div class="entry-image mb-0">
                                
                                    <img class="img-responsive" src="<?= $thumb_image ?>" alt="<?= $e['title'] ?>">
                                
                            </div>
                        </div>
                        <?php } ?>
                        <div class="col-md-8">
                            <div class="post-content">
                                <h3 class="mb-0">
                                    <?php if($type === "events") { ?>
                                        <a href="<?= $frontend->menu_link[$menu_id]['link'] . "/" . $e['slug'] ?>" <?= !empty($frontend->menu_link[$menu_id]['target']) ? "target='{$frontend->menu_link[$menu_id]['target']}'" : "" ?>><?= $e['title'] ?></a>
                                    <?php } else if($type === "news") { ?>
                                        <a href="<?= $frontend->menu_link[$menu_id]['link'] . "/" . $e['slug'] ?>" target="_self"><?= $e['title'] ?></a>
                                    <?php } else {?>
                                        <a href="<?= $frontend->menu_link[$e['menu_id']]['link'] ?>" <?= !empty($frontend->menu_link[$e['menu_id']]['target']) ? "target='{$frontend->menu_link[$e['menu_id']]['target']}'" : "" ?>><?= $frontend->menu_link[$e['menu_id']]['name'] ?></a>
                                        <p class="sitemap_desc"><?= $e['description'] ?></p>
                                    <?php } ?> 
                                </h3>
                                <?php if($type !== "pages") { ?>
                                    <ul class="entry-meta clearfix">
                                        <li>
                                            <?php if ($type === "events") { ?>
                                                <i class="icon-calendar3"></i><?= getDateString($e['date_start'], $e['date_end']) ?></li>
                                            <?php } 
                                            else if($type === "news") { ?>
                                                <i class="icon-calendar3"></i><?= getDateString($e['date_published']) ?></li>
                                            <?php } ?>   
                                    </ul>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <br>
            <?php }
                } ?>
            </ul>
        </div>
       <?php } ?>
        <br>
    <?php
}

function passwordValidate($name) { ?>
    <!-- Password CSS -->
    <link rel="stylesheet" href="../theme/canvas-6.6.4/password.css"></script>
    <!-- Password Js -->
    <script src="../theme/canvas-6.6.4/js/password.js"></script>
    <script>
    $(document).ready(function(){
        $('#<?=$name?>').password();
    });
    </script>
<?php
}
?>
