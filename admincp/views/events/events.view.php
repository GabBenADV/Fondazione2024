<?php
/**
 * AdminCP Events View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printEdit()
{
    global $admincp;
    $data = $admincp->controller->getEventData($_GET['id']);
    printForm(true, $data);
    formController('events', 'update');
}

function printAdd()
{
    printForm(false, null);
    formController('events', 'add');
}

function printForm($isUpdate, $data)
{
    global $core, $admincp, $langs;
    require_once(LIB . 'labels.class.php');
    $lbl = new Labels();
    ?>
    <form id="admin_form" enctype="multipart/form-data" novalidate>
        <?php
        if ($isUpdate) {
        ?>
            <input type="hidden" name="event_id" value="<?= $data['id'] ?>" />
        <?php
        }
        ?>
        <h5><?= getLabel('_FORM_GENERIC_DATA') ?></h5>
        <?php
        $catList = $admincp->controller->getEventsCategories();
        createSelect(false, 'fk_cat_id', getLabel('_CATEGORY'), true, $catList, $data['fk_cat_id']);

        $date_published = $isUpdate ? convertDate($data['date_published']) : date('d/m/Y');
        createInput('text', 'date_published',  getLabel('_DATE_PUBLISH'), true, $date_published, 'datepicker');

        $date_expire = $isUpdate ? convertDate($data['date_expire']) : '';
        createInput('text', 'date_expire', getLabel('_DATE_EXPIRE'), false, $date_expire, 'datepicker');

        $date_start = $isUpdate ? convertDate($data['date_start']) : '';
        createInput('text', 'date_start', getLabel('_DATE_START'), true, $date_start, 'datepicker');

        $date_end = $isUpdate ? convertDate($data['date_end']) : '';
        createInput('text', 'date_end', getLabel('_DATE_END'), true, $date_end, 'datepicker');

        createSwitch('hidden_header', getLabel('_FORM_HIDDEN_HEADER'), 1, $data['hidden_header']);
        createInput('text', 'container_title', getLabel('_FORM_CONTAINER_TITLE'), true, $data['container_title']);
        ?>
        <hr>
        <h5><?= getLabel('_TRANSLATE') ?></h5>
        <?php

        // traduzioni
        $langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
        createSelect(false, 'lang', getLabel('_LANG'), true, $langList, $admincp->admincp_language);

        foreach ($langList as $lang => $name) {
            $hidden = $lang != $admincp->admincp_language ? 'hidden' : '';
            ?>
            <div id="translation-container-<?= $lang ?>" class="translation-container <?= $hidden ?>">
                <?php
                if ($isUpdate) {
                ?>
                    <div class="form-group row">
                        <?php
                        $slug_label = getValue("slug", $core->t_events_c, "id='{$data['fk_cat_id']}'");
                        $slug = $lbl->getTranslation($slug_label, $lang);
                        ?>
                        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12"></div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <a target="_blank" href="<?= "{$core->site_url}{$lang}/{$slug}/{$data['translations'][$lang]['slug']}?preview=enabled" ?>" class="btn btn-outline-danger">Visualizza preview <?= strtoupper($lang) ?></a>
                        </div>
                    </div>
                <?php 
                }
                createSwitch("translations[{$lang}][active]", getLabel('_VISIBLE') . ' ' . strtoupper($lang), 1, isset($data['translations'][$lang]) ? $data['translations'][$lang]['active'] : "");
                createInput('text', "translations[{$lang}][title]", getLabel('_TITLE') . ' '. strtoupper($lang), false, isset($data['translations'][$lang]) ? $data['translations'][$lang]['title'] : "");
                createInput('text', "translations[{$lang}][slug]", 'URI ' . strtoupper($lang), false, isset($data['translations'][$lang]) ? $data['translations'][$lang]['slug'] : "");
                createTextarea("translations[{$lang}][abstract]", 'Abstract ' . strtoupper($lang), false, isset($data['translations'][$lang]) ? $data['translations'][$lang]['abstract'] : "");
                createTinyMCE("translations[{$lang}][body]", getLabel('_FORM_BODY') . ' '. strtoupper($lang), isset($data['translations'][$lang]) ? $data['translations'][$lang]['body'] : "");
                ?>
            </div>
        <?php
        }
        createCropImage('image', getLabel('_FORM_IMG'), 520, 321, 'events', $data['image'], 100000000, false, 'jpeg', 1);
        ?>
    </form>

    <script>
        $("#lang").on('change', function() {
            $('.translation-container').addClass('hidden');
            $('#translation-container-' + $(this).val()).removeClass('hidden');
        });
    </script>
<?php
}

function printList()
{
    global $admincp;
    $list = $admincp->controller->getAll();
    ?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th class="text-center"><?= getLabel('_DATE_START') ?></th>
                <th class="text-center"><?= getLabel('_DATE_END') ?></th>
                <th><?= getLabel('_CATEGORY') ?></th>
                <th><?= getLabel('_TITLE') ?></th>
                <th><?= getLabel('_FEATURED') ?></th>
                <th><?= getLabel('_HOME_PAGE') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (is_array($list)) {
                foreach ($list as $l) { 
                ?>
                    <tr id="row-<?= $l['id'] ?>">
                        <td class="text-center"><?= convertDate($l['date_start']) ?></td>
                        <td class="text-center"><?= convertDate($l['date_end']) ?></td>
                        <td><?= getLabel($l['events_cat']) ?></td>
                        <td><?= $l['container_title'] ?></td>
                        <td id="featured-<?= $l['id'] ?>" data-sort="<?= $l['featured'] ?>"><?php getCheckIcon($l['featured']) ?></td>
                        <td id="homepage-<?= $l['id'] ?>" data-sort="<?= $l['home_page'] ?>"><?php getCheckIcon($l['home_page']) ?></td>
                        <td class="text-center">
                            <?php
                            createAction('internal', 'edit', $l['id'], 'edit', getLabel('_ACTION_EDIT'));

                            $featured_label = $l['featured'] ? 'OFF' : 'ON';
                            $featured_icon = strtolower($featured_label);
                            createAction('js', 'toggle-featured', $l['id'], 'featured_' . $featured_icon, getLabel('_ACTION_FEATURED_' . $featured_label));

                            $homepage_label = $l['home_page'] ? 'OFF' : 'ON';
                            $homepage_icon = strtolower($homepage_label);
                            createAction('js', 'toggle-homepage', $l['id'], 'home_' . $homepage_icon, getLabel('_ACTION_HOMEPAGE_' . $homepage_label));

                            createAction('internal', 'attachments', $l['id'], $admincp->controller->getCountAttach($l['id']) ? 'attachments_on' : 'attachments', getLabel('_ACTION_ATTACHMENTS'));

                            $gallery_icon = intval($l['gallery_counter']) > 0 ? '_on' : '';
                            createAction('internal', 'gallery', $l['id'], 'photo' . $gallery_icon, getLabel('_ACTION_GALLERY'));

                            createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE'));

                            createAction('external', null, array('module' => 'dates', 'event_id' => $l['id']), 'calendar', getLabel('_EVENTS_DATES'), null, 'events');
                            createAction('external', null, array('module' => 'subscribers', 'event_id' => $l['id']), 'people' . ($admincp->controller->getCountSubs($l['id']) ? "_alerts" : ""), getLabel('_EVENTS_SUBSCRIBERS'), null, 'events');
                            ?>
                        </td>
                    </tr>
                <?php
                }
            }
            ?>
        </tbody>
    </table>
    <?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

    <script>
        $(document).ready(function() {
            $(document).on("click", 'a.toggle-featured', function() {
                var id = $(this).attr('data-id');
                var button = $(this);
                var featured = function(data) {
                    if (data.ret == '1') {
                        $('#featured-' + id).html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/check.png" />');
                        button.attr('data-original-title', "<?= getLabel('_ACTION_FEATURED_OFF') ?>");
                        button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/featured_off.png" />');
                    } 
                    else {
                        $('#featured-' + id).html('');
                        button.attr('data-original-title', '<?= getLabel('_ACTION_FEATURED_ON') ?>');
                        button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/featured_on.png" />');
                    }
                    showResponse(data);
                };

                ajaxCall('<?= $admincp->do ?>', 'setFeatured', {
                    'id': id
                }, null, featured);
            });

            $(document).on("click", 'a.toggle-homepage', function() {
                var id = $(this).attr('data-id');
                var button = $(this);
                var home_page = function(data) {
                    if (data.ret == '1') {
                        $('#homepage-' + id).html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/check.png" />');
                        button.attr('data-original-title', '<?= getLabel('_ACTION_HOMEPAGE_OFF') ?>');
                        button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/home_off.png" />');
                    }
                    else {
                        $('#homepage-' + id).html('');
                        button.attr('data-original-title', '<?= getLabel('_ACTION_HOMEPAGE_ON') ?>');
                        button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/home_on.png" />');
                    }
                    showResponse(data);
                }
                ajaxCall('<?= $admincp->do ?>', 'toggleHomepage', {
                    'id': id
                }, null, home_page);
            });

            $(document).on("click", 'a.delete', function() {
                $('#delete-button').attr('data-id', $(this).attr('data-id'));
                $('#delete-dialog').modal('toggle');
            });

            $(document).on("click", '#delete-button', function() {
                var id = $(this).attr('data-id');
                var deleteFunc = function(data) {
                    if (data.msg.search("error") === -1)
                        deleteRow('table', '#row-' + id);
                    showResponse(data);
                    $("#delete-dialog").modal('toggle');
                }

                ajaxCall('<?= $admincp->do ?>', 'delete', null, [id], deleteFunc);
            });
        });
    </script>

    <?php
    getDataTableScript('table', '0:desc', array(6));
}

function printAttach()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createAttachments('events_translations', 'fk_event_id', $id);
}

function printGallery()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createPhotogallery('events', $id);
}
?>
