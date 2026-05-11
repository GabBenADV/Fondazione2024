<?php
/**
 * AdminCP News View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printList()
{
    global $core, $admincp;

    $newsList = $admincp->controller->getNewsList();
    ?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th class="text-center"><?= getLabel('_DATE') ?></th>
                <th><?= getLabel('_TYPE') ?></th>
                <th><?= getLabel('_TITLE') ?></th>
                <th><?= getLabel('_FEATURED') ?></th>
                <th><?= getLabel('_HOME_PAGE') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (is_array($newsList)) {
                foreach ($newsList as $n) {
                ?>
                    <tr id="row-<?= $n['id'] ?>">
                        <td class="text-center"><?= convertDate($n['date_published']) ?></td>
                        <td><?= getLabel($n['news_cat']) ?></td>
                        <td><?= $n['container_title'] ?></td>
                        <td id="featured-<?= $n['id'] ?>"><?php getCheckIcon($n['featured']) ?></td>
                        <td id="homepage-<?= $n['id'] ?>"><?php getCheckIcon($n['home_page']) ?></td>
                        <td class="text-center">
                            <?php
                            createAction('internal', 'edit', $n['id'], 'edit', getLabel('_ACTION_EDIT'));

                            $featured_label = $n['featured'] ? 'OFF' : 'ON';
                            $featured_icon = strtolower($featured_label);
                            createAction('js', 'toggle-featured', $n['id'], 'featured_' . $featured_icon, getLabel('_ACTION_FEATURED_' . $featured_label));

                            $homepage_label = $n['home_page'] ? 'OFF' : 'ON';
                            $homepage_icon = strtolower($homepage_label);
                            createAction('js', 'toggle-homepage', $n['id'], 'home_' . $homepage_icon, getLabel('_ACTION_HOMEPAGE_' . $homepage_label));

                            $attach_icon = intval($admincp->controller->getCountAttach($n['id'])) ? "attachments_on" : "attachments";
                            createAction('internal', 'attachments', $n['id'], $attach_icon, getLabel('_ACTION_ATTACHMENTS'));

                            $gallery_icon = intval($n['gallery_counter']) > 0 ? '_on' : '';
                            createAction('internal', 'gallery', $n['id'], 'photo' . $gallery_icon, getLabel('_ACTION_GALLERY'));

                            createAction('js', 'delete', $n['id'], 'trash', getLabel('_ACTION_DELETE'));

                            if ($n['has_form']) {
                                $countform = intval(getValue("COUNT(*)", $core->t_fe_form, "fk_table_id='news' AND fk_record_id='{$n['id']}'")) ? "_alerts" : "";
                                createAction('internal', 'forms', $n['id'], "people" . $countform, getLabel('_ACTION_FORMS'));
                            }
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
            $('a.toggle-featured').on('click', function() {
                var id = $(this).attr('data-id');
                var button = $(this);
                var featured = function(data) {
                    if (data.ret == '1') {
                        $('#featured-' + id).html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/check.png" />');
                        button.attr('data-original-title', "<?= getLabel('_ACTION_FEATURED_OFF') ?>");
                        button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/featured_off.png" />');
                    } else {
                        $('#featured-' + id).html('');
                        button.attr('data-original-title', "<?= getLabel('_ACTION_FEATURED_ON') ?>");
                        button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/featured_on.png" />');
                    }
                    showResponse(data);
                };

                ajaxCall('<?= $admincp->do ?>', 'setFeatured', {
                    'id': id
                }, null, featured);
            });

            $('a.toggle-homepage').on('click', function() {
                var id = $(this).attr('data-id');
                var button = $(this);
                $.ajax({
                    type: 'post',
                    url: 'controller/controller.php',
                    data: 'realcontroller=<?= $admincp->do ?>&action=toggleHomepage&id=' + id,
                    dataType: 'json',
                    success: function(data) {
                        if (data.ret == '1') {
                            $('#homepage-' + id).html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/check.png" />');
                            button.attr('data-original-title', "<?= getLabel('_ACTION_HOMEPAGE_OFF') ?>");
                            button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/home_off.png" />');
                        } 
                        else {
                            $('#homepage-' + id).html('');
                            button.attr('data-original-title', "<?= getLabel('_ACTION_HOMEPAGE_ON') ?>");
                            button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/home_on.png" />');
                        }
                        showResponse(data);
                    }
                });
            });

            $('a.delete').on('click', function() {
                $('#delete-button').attr('data-id', $(this).attr('data-id'));
                $('#delete-dialog').modal('toggle');
            });

            // da verificare se è possibile convertirla in funzione generica
            $('#delete-button').on('click', function() {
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
    getDataTableScript('table', '0:desc', array(5));
}

function printEdit()
{
    global $admincp;

    $data = $admincp->controller->getNewsData($_GET['id']);

    printForm(true, $data);
    formController('news', 'update');
}

function printAdd()
{
    printForm(false, null);
    formController('news', 'add');
}

function printForm($isUpdate, $data)
{
    global $core, $langs, $admincp;

    require_once(LIB . 'labels.class.php');
    $lbl = new Labels();
    ?>

    <form method="post" id="admin_form" enctype="multipart/form-data" novalidate>
        <?php
        if ($isUpdate) { 
        ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>" />
        <?php
        }
        ?>
        <h5><?= getLabel('_FORM_GENERIC_DATA') ?></h5>
        <?php
        $catList = $admincp->controller->getNewsCategories();
        createSelect(false, 'fk_cat_id', getLabel('_CATEGORY'), true, $catList, $data['fk_cat_id']);

        $date_published = $isUpdate ? convertDate($data['date_published']) : date('d/m/Y');
        createInput('text', 'date_published', getLabel('_DATE_PUBLISH'), true, $date_published, 'datepicker');

        $date_expire = $isUpdate ? convertDate($data['date_expire']) : '';
        createInput('text', 'date_expire', getLabel('_DATE_EXPIRE'), false, $date_expire, 'datepicker');

        createSwitch('hidden_header', getLabel('_FORM_HIDDEN_HEADER'), 1, $data['hidden_header']);

        createSwitch('has_form', getLabel('_HAS_FORM'), 1, $data['has_form']);
        ?>
        <div id="has_form_dates" class="d-none">
            <?php
            $form_start = $isUpdate ? convertDate($data['form_start']) : date('d/m/Y');
            createInput('text', 'form_start', getLabel('_DATE_FORM_START'), true, $form_start, 'datepicker');

            $form_end = $isUpdate ? convertDate($data['form_end']) : '';
            createInput('text', 'form_end', getLabel('_DATE_FORM_END'), false, $form_end, 'datepicker');
            ?>
        </div>
        <?php
        createInput('text', 'container_title', getLabel('_FORM_CONTAINER_TITLE'), true, $data['container_title']);
        ?>
        <hr>
        <h5><?= getLabel('_TRANS') ?></h5>
        <?php
        // traduzioni
        $langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
        createSelect(false, 'lang', getLabel('_LANGS'), true, $langList, $admincp->admincp_language);

        foreach ($langList as $lang => $name) {
            $hidden = $lang != $admincp->admincp_language ? 'hidden' : '';
            ?>
            <div id="translation-container-<?= $lang ?>" class="translation-container <?= $hidden ?>">

                <?php 
                if ($isUpdate) {
                ?>
                    <div class="form-group row">
                        <?php
                        $slug_label = getValue("slug", $core->t_nws_c, "id='{$data['fk_cat_id']}'");
                        $slug = $lbl->getTranslation($slug_label, $lang);
                        ?>
                        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12"></div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <a target="_blank" href="<?= "{$core->site_url}{$lang}/{$slug}/{$data['translations'][$lang]['slug']}?preview=enabled" ?>" class="btn btn-outline-danger">Visualizza preview <?= strtoupper($lang) ?></a>
                        </div>
                    </div>
                <?php 
                }
                ?>
                <?php
                createSwitch("translations[{$lang}][active]", getLabel('_VISIBLE') . ' ' . strtoupper($lang), 1, $data['translations'][$lang]['active']);
                createInput('text', "translations[{$lang}][title]", getLabel('_TITLE') . ' ' . strtoupper($lang), false, $data['translations'][$lang]['title']);
                createInput('text', "translations[{$lang}][slug]", 'URI ' . strtoupper($lang), false, $data['translations'][$lang]['slug']);

                createTextarea("translations[{$lang}][abstract]", 'Abstract ' . strtoupper($lang), false, $data['translations'][$lang]['abstract']);
                
                echo 'VERSIONE SPERIMENTALE TINYMCE6';
                createTinyMCE6("translations[{$lang}][body]", getLabel('_FORM_BODY') . ' ' . strtoupper($lang), $data['translations'][$lang]['body']);
                ?>

            </div>
        <?php
        }

        createCropImage('image', getLabel('_FORM_IMG'), 1000, 563, 'news', $data['image'], 100000000, false, 'jpeg', 1);
        ?>
    </form>

    <script>
        function checkForm() {
            var check = $("#has_form").is(":checked");
            if (check)
                $("#has_form_dates").removeClass("d-none");
            else
                $("#has_form_dates").addClass("d-none");
        }

        $(document).on('change', "#has_form", function() {
            checkForm();
        });

        $(function() {
            checkForm();
        });
        $("#lang").on('change', function() {
            $('.translation-container').addClass('hidden');
            $('#translation-container-' + $(this).val()).removeClass('hidden');
        });
    </script>
<?php
}

function printAttach()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createAttachments('nws_translations', 'fk_news_id', $id);
}

function printGallery()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createPhotogallery('nws_news', $id);
}

function printSubForm()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createSubForm('news', $id);
}
?>
