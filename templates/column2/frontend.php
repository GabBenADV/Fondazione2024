<?php class column2
{



    public function printFrontend($parameters)
    {
        global $db, $core;
        ob_start();

?>
        <div class="page-section" id="<?= $parameters['blocktitleid'] ?>" style="<?= "background-color:{$parameters['color']};" ?>">
            <div class="row clearfix mx-0">

                <div class="col-lg-6 col-12 <?= $parameters['cover-optionsSx'] === 'opt-cover' ? "p-0" : "pb-0 px-6 pt-6" ?>">
                    <?php switch ($parameters['cover-optionsSx']) {
                        case 'opt-cover': ?>
                            <a href="<?= !is_null($parameters['linkSx']) && !empty($parameters['linkSx']) ? $parameters['linkSx'] : '#' ?>">
                                <img src="<?= $parameters['coverSx'] ?>" alt="" data-animate="fadeInLeft" data-delay="100" style="width: 100%; height: 100%">
                            </a>
                        <?php break;
                        case 'opt-virtualtour': ?>
                            <iframe src="<?= $parameters['virtualtourSx'] ?>" style="width: 100%; height: 600px" data-delay="100"></iframe>
                        <?php break;
                        case 'opt-tinymce': ?>
                            <div class="lead" data-animate="fadeIn" data-delay="300"><?= $parameters['bodySx'] ?></div>
                            <?php if (!empty($parameters['docsSx'])) {
                                $dList = str_replace("|", ",", $parameters['docsSx']);
                                $docList = $db->select("{$core->t_docs} d JOIN {$core->t_doc_version} v ON d.id = v.fk_doc_id", "A", "v.active AND d.id IN ($dList)");
                                foreach ($docList as $d) {
                                    $url = $core->site_url . "download/downloader.php?id={$d['fk_doc_id']}"; ?>
                                    <a class='trace_url' link-type='download' link-data='<?= $d['title'] ?>' href="<?= $url ?>" target="_blank"><i class="icon-line-download"></i><?= $d['title'] ?></a><br>
                            <?php }
                            } ?>

                    <?php } ?>

                </div>

                <div class="col-lg-6 col-12 <?= $parameters['cover-optionsDx'] === 'opt-cover' ? "p-0" : "pb-0 px-6 pt-6" ?>">
                    <?php switch ($parameters['cover-optionsDx']) {
                        case 'opt-cover': ?>
                            <a href="<?= !is_null($parameters['linkDx']) && !empty($parameters['linkDx']) ? $parameters['linkDx'] : '#' ?>">
                                <img src="<?= $parameters['coverDx'] ?>" alt="" data-animate="fadeInLeft" data-delay="100" style="width: 100%; height: 100%">
                            </a>
                        <?php break;
                        case 'opt-virtualtour': ?>
                            <iframe src="<?= $parameters['virtualtourDx'] ?>" style="width: 100%; height: 600px" data-delay="100"></iframe>
                        <?php break;
                        case 'opt-tinymce': ?>
                            <div class="lead" data-animate="fadeIn" data-delay="300"><?= $parameters['bodyDx'] ?></div>
                            <?php if (!empty($parameters['docsDx'])) {
                                $dList = str_replace("|", ",", $parameters['docsDx']);
                                $docList = $db->select("{$core->t_docs} d JOIN {$core->t_doc_version} v ON d.id = v.fk_doc_id", "A", "v.active AND d.id IN ($dList)");
                                foreach ($docList as $d) {
                                    $url = $core->site_url . "download/downloader.php?id={$d['fk_doc_id']}"; ?>
                                    <a class='trace_url' link-type='download' link-data='<?= $d['title'] ?>' href="<?= $url ?>" target="_blank"><i class="icon-line-download"></i><?= $d['title'] ?></a><br>
                            <?php }
                            } ?>
                    <?php } ?>
                </div>

            </div>

            <div class="pb-5 d-block d-sm-none"></div>

        </div>
<?php

        $body = ob_get_contents();
        ob_end_clean();
        return $body;
    }
}

?>