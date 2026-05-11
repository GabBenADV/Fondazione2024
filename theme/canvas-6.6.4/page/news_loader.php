<?php

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $db, $frontend;
if (empty($frontend->type->news_data)) {
    getNewsList();
} else getNewsContent();

function getNewsContent()
{
    global $frontend, $core, $langs;

    $result = $frontend->type->news_data;
    $currentUrl = $frontend->menu_link[end($frontend->breadcrumb)]['link'] ?? ($langs->frontend_url . getLabel(getValue("slug", $core->t_nws_c, "id='{$frontend->type->cat}'")));

?>
    <section id="page-title" class="page-title-mini">

        <div class="container clearfix">

            <h1><?= $result['title'] ?></h1>

            <?php $frontend->printBreadcrumb(true, false, "breadcrumb-item"); ?>
        </div>
    </section>

    <section id="content">
        <div class="content-wrap">
            <div class="container clearfix">
                <div class="row gutter-40 col-mb-60">

                    <div class="postcontent col-lg-9">

                        <?php if ($result['hidden_header'] == 0) {

                            if (!empty($result['image']) && file_exists(UPLOADPATH . 'news/' . $result['image'])) { ?>
                                <div class="col-9">
                                    <div class="post-image">
                                        <div class="text-center">
                                            <div class="img-thumbnail">
                                                <img class="img-responsive" src="<?= UPLOADURL . 'news/' . $result['image'] ?>" alt="<?= $result['title'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="col">
                                <ul class="entry-meta clearfix">
                                    <li>
                                        <i class="icon-calendar3"></i> <?= getDateString($result['date_published']) ?>
                                    </li>
                                </ul>
                            </div>
                            <br>
                            <div class="col">
                                <?php if (!empty($result['abstract'])) {
                                    print cleanOut($result['abstract']);
                                ?>
                                    <div class="line line-sm"></div>
                                <?php }
                            } else { ?>
                                <div class="col">
                                <?php }
                            print cleanOut($result['body']);
                                ?>

                                </div>
                                <?php
                                $checkForm = false;
                                if (intval($result['has_form'])) {
                                    $today = strtotime(date("Y-m-d"));
                                    if ($today >= strtotime($result['form_start'])) {
                                        if (!empty($result['form_end'])) {
                                            if ($today <= strtotime($result['form_end']))
                                                $checkForm = true;
                                        } else
                                            $checkForm = true;
                                    }
                                }
                                ?>
                                <?php if ($checkForm) {
                                    $fk_table_id = "news";
                                    $fk_record_id = $result['fk_news_id'];
                                ?>
                                    <div class="col">
                                        <?php require_once(THEMEDIR . "page/forms/news_form.php"); ?>
                                    </div>
                                <?php } ?>
                            </div>

                            <!-- Sidebar
            ============================================= -->
                            <div class="sidebar col-lg-3">

                                <div class="sidebar-widgets-wrap">

                                    <div class="widget widget_links widget-li-noicon clearfix">

                                        <?php
                                        $attachs = $frontend->getAttachment();
                                        require_once(THEMEDIR.'page/functions/functions.class.php');
                                        if (!empty($attachs)) { ?>
                                            <?php loadAttachments($attachs);?>
                                        <?php } ?>
                                        <br>
                                        <?php
                                        $gallery = $frontend->getPhotogallery();
                                        portfolioCarousel($gallery); ?>
                                        <br>
                                        <br>

                                        <?php /*if (!empty($gallery) > 0) { ?>
                                            <div data-lightbox="gallery" class="mb-3">
                                                <?php
                                                $first = true;
                                                foreach ($gallery as $image) {
                                                    if ($first) { ?>
                                                        <a href="<?= $image['img']; ?>" class="thumb-info" data-lightbox="gallery-item" title="<?= $image['description'] ?>">
                                                            <button class="button button-mini text-white m-0 photogallery_btn" type="button"><i class="fa fa-camera"></i> Photogallery
                                                            </button>
                                                        </a>
                                                    <?php
                                                        $first = false;
                                                    } else { ?>
                                                        <a href="<?= $image['img']; ?>" data-lightbox="gallery-item" class="thumb-info d-none" title="<?= $image['description'] ?>"></a>
                                                <?php }
                                                } ?>
                                            </div>
                                        <?php }*/ ?>

                                        <div>
                                            <a href="<?= $currentUrl ?>">
                                                <button class="button button-3d m-0 button-mini text-white m-0 photogallery_btn" type="button">
                                                    <?= getLabel("_RETURN_LIST") ?>&#160;
                                                    <i class="icon-backspace"></i>
                                                </button>
                                            </a>
                                        </div>

                                    </div>

                                </div>

                            </div>

                    </div>
                </div>
            </div>
    </section>
<?php

}

function getNewsList()
{
    global $db, $langs, $pager, $frontend, $core;

    $fk_cat_id = $frontend->type->cat;

    $anno = empty($_GET['anno']) ? false : intval($_GET['anno']);

    $result = $frontend->type->controller->getFrontendNewsByCat($fk_cat_id, $anno);

    $currentUrl = $frontend->menu_link[end($frontend->breadcrumb)]['link'] ?? ($langs->frontend_url . getLabel(getValue("slug", $core->t_nws_c, "id='{$fk_cat_id}'")));

?>
    <section id="page-title" class="page-title-mini">

        <div class="container clearfix">

            <h1><?= getLabel($db->select("nws_categories", 'S', "id={$fk_cat_id}", 'local_const')) ?>
                <?php
                if (!empty($anno)) { ?>
                    - <?= $anno ?>
                <?php } ?>
            </h1>
            <?php $frontend->printBreadcrumb();
            ?>
        </div>
    </section>

    <section id="content">
        <div class="content-wrap">
            <div class="container clearfix">
                <div class="row gutter-40 col-mb-60">

                    <div class="postcontent col-lg-9">

                        <?php
                        if (!empty($result)) {
                            // PAGING
                            require_once(THEMEDIR . 'composer/ThemePaginator.class.php');
                            $pager = new ThemePaginator();
                            $counter = count($result);
                            $pager->items_total = $counter;
                            $pager->items_per_page = $pager->default_ipp;
                            $pager->mid_range = 1;
                            $pager->paginate();

                            if ($counter === 0)
                                $pager->limit = null;

                            $result = array_slice($result,  $pager->limit[0],  $pager->limit[1]);

                            // END PAGING

                            foreach ($result as $row) {

                                if (!empty($row['image']) && file_exists(UPLOADPATH . "news/" . $row['image'])) {
                                    $thumb_image = UPLOADURL . "news/" . $row['image'];
                                } else {
                                    $thumb_image = UPLOADURL . "default_img/news_img.jpg";
                                }
                        ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="entry-image mb-0">
                                            <img class="img-responsive" src="<?= $thumb_image ?>" alt="<?= $row['title'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="post-content">
                                            <h3 class="mb-0">
                                                <a href="<?= $currentUrl . "/" . paranoia($row['slug']) ?>"><?= $row['title'] ?></a>
                                            </h3>
                                            <ul class="entry-meta clearfix">
                                                <li>
                                                    <i class="icon-calendar3"></i> <?= getDateString($row['date_published']) ?>
                                                </li>
                                            </ul>
                                            <blockquote class="mb-3"><?= cleanOut($row['abstract']) ?></blockquote>
                                        </div>
                                    </div>
                                </div>

                                <div class="line line-sm"></div>
                            <?php
                            }

                            if ($pager->items_total > 0) {
                            ?>
                                <div class="row">
                                    <div class="col-12">
                                        <ul class="pagination">
                                            <?= $pager->display_pages() ?>
                                        </ul>
                                    </div>
                                </div>

                            <?php
                            }
                        } else {
                            ?>
                            <h2>Nessun contenuto disponibile</h2>
                        <?php
                        }
                        ?>
                    </div>

                    <!-- Sidebar
        ============================================= -->
                    <div class="sidebar col-lg-3">

                        <div class="sidebar-widgets-wrap">

                            <div class="widget widget_links clearfix">

                                <?php if ($anno) { ?>
                                    <div class="mb-3">
                                        <a href="<?= $currentUrl ?>">
                                            <button class="button button-3d m-0 button-mini text-white m-0 photogallery_btn" type="button">
                                                <?= getLabel("_RETURN_LIST") ?>
                                            </button>
                                        </a>
                                    </div>
                                    <?php }

                                if (!empty($row)) {
                                    $archiviati = getIndexedArray($frontend->type->controller->getFrontendNewsByCat($fk_cat_id, false, false), null, 'date_published');

                                    if (count($archiviati)) { ?>
                                        <h4>Anno</h4>
                                        <ul>
                                            <?php
                                            $anni = array();
                                            foreach ($archiviati as $arch) {
                                                $anno = date('Y', strtotime($arch));
                                                if (!in_array($anno, $anni))
                                                    $anni[] = $anno;
                                            }

                                            foreach ($anni as $anno) { ?>
                                                <li>
                                                    <a href="<?= $currentUrl ?>?anno=<?= $anno ?>"><?= $anno ?></a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                <?php
                                    }
                                }
                                ?>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
    </section>

<?php

    if (!$result) {
        //$content->id = 2; // Apre il 404 programmaticamente.
        //$content->getPageContent();
        return;
    }
} ?>