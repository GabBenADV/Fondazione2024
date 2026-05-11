<?php
/**
 * AdminCP Pages Class
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printList()
{
    global $core, $admincp;

    $pagesList = $admincp->controller->getList();
    ?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th><?= getLabel('_TITLE') ?></th>
                <th><?= getLabel('_MENU_PATH') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (is_array($pagesList)) {
                foreach ($pagesList as $p) {
                    ?>
                    <tr id="row-<?= $p['id'] ?>" <?= $p['issystem'] ? 'class="table-danger"' : '' ?>>
                        <td><?= $p['container_title'] ?></td>
                        <td></td>
                        <td class="text-center">
                            <?php
                            $real_permission = str_split($p['permissions']);
                            $permissions = $_SESSION['userlevel'] == 10 ? $admincp->controller->getDefaultPermissions() : $real_permission;

                            if ($_SESSION['userlevel'] == 10 || ($_SESSION['userlevel'] != 10 && $p['issystem'] != 1 && !$p['issystem'] && in_array('e', $permissions)))
                                createAction('internal', 'edit', $p['id'], 'edit', getLabel('_ACTION_EDIT'), ($_SESSION['userlevel'] == 10 && (!in_array('e', $real_permission) || $p['issystem'] == 1 || $p['issystem']) ? 'opacity-action' : ''));

                            if (in_array('a', $permissions))
                                createAction('internal', 'attachments', $p['id'], $admincp->controller->getCountAttach($p['id']) ? 'attachments_on' : 'attachments', getLabel('_ACTION_ATTACHMENTS'), ($_SESSION['userlevel'] == 10 && !in_array('a', $real_permission) ? 'opacity-action' : ''));

                            if (in_array('g', $permissions)) {
                                $gallery_icon = intval($p['gallery_counter']) > 0 ? '_on' : '';
                                createAction('internal', 'gallery', $p['id'], 'photo' . $gallery_icon, getLabel('_ACTION_GALLERY'), ($_SESSION['userlevel'] == 10 && !in_array('g', $real_permission) ? 'opacity-action' : ''));
                            }

                            if (in_array('d', $permissions))
                                createAction('js', 'delete', $p['id'], 'trash', getLabel('_ACTION_DELETE'), ($_SESSION['userlevel'] == 10 && !in_array('d', $real_permission) ? 'opacity-action' : ''));

                            if ($p['has_form']) {
                                $countform = intval(getValue("COUNT(*)", $core->t_fe_form, "fk_table_id='pages' AND fk_record_id='{$p['id']}'")) ? "_alerts" : "";
                                createAction('internal', 'forms', $p['id'], "people" . $countform, getLabel('_ACTION_FORMS'));
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
                unset($row);
            } 
            ?>
        </tbody>
    </table>

    <?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

    <script type="text/javascript">
        $(document).ready(function() {
            $('a.delete').on('click', function() {
                $('#delete-button').attr('data-id', $(this).attr('data-id'));
                $('#delete-dialog').modal('toggle');
            });

            // da verificare se è possibile convertirla in funzione generica
            $('#delete-button').on('click', function() {
                var id = $(this).attr('data-id');

                var delElement = function(data) {
                    deleteRow('table', '#row-' + id);
                    showResponse(data);
                    $("#delete-dialog").modal('toggle');
                };
                ajaxCall('<?= $admincp->do ?>', 'delete', {
                    'id': id
                }, null, delElement);
            });

            $('a.qr').on('click', function() {
                var parent = $(this).closest('tr');
                var id = parent.attr('id').replace('item_', '');
                var title = $(this).attr('rel');

                $(".ui-dialog-title").html('Genera QR per ' + title);

                $.ajax({
                    type: 'post',
                    url: 'controller/controller.php',
                    dataType: 'html',
                    data: 'realcontroller=qr&action=getPageMenuEntries&args[id]=' + id,
                    success: function(data) {
                        $("#qrlist").html(data);
                    }
                });

                $("#dialog-qr").data({
                    'id': id,
                    'parent': parent,
                    'title': title
                }).dialog('open');
                return false;
            });

            $('a.clone').on('click', function() {
                var parent = $(this).closest('tr');
                var id = parent.attr('id').replace('item_', '');
                var title = $(this).attr('rel');

                $(".ui-dialog-title").html('Duplica pagina ' + title);

                $("#dialog-clone").data({
                    'delid': id,
                    'parent': parent,
                    'title': title
                }).dialog('open');
                return false;
            });

            $("#dialog-qr").dialog({
                resizable: false,
                bgiframe: true,
                autoOpen: false,
                width: 400,
                height: "auto",
                zindex: 9998,
                modal: true,
                position: {
                    my: "center",
                    at: "center",
                    of: window
                },
                beforeClose: function(event, ui) {
                    $(this).dialog("option", "position", 'center');
                    $("#qr-result").css('pointer-events', 'none');
                    $("#qr-result").html("");
                },
                buttons: {
                    'Genera': function() {
                        var parent = $(this).data('parent');
                        var id = $(this).data('id');
                        var title = $(this).data('title');
                        var menu_id = $("#qr-select").val();
                        var data = 'section=pages&id=' + id;
                        if (menu_id !== undefined) data = data + '&menu_id=' + menu_id;

                        $.ajax({
                            type: 'get',
                            url: "views/qr.php",
                            dataType: "html",
                            data: data,

                            success: function(data) {
                                $("#qr-result").html(data);
                                $("#qr-result").css('pointer-events', '');
                            }

                        });
                    },
                    '<?php echo "Annulla"; ?>': function() {
                        $(this).dialog('close');
                    }
                }
            });

            $("#dialog-clone").dialog({
                resizable: false,
                bgiframe: true,
                autoOpen: false,
                width: 400,
                height: "auto",
                zindex: 9998,
                modal: true,
                position: {
                    my: "center",
                    at: "center",
                    of: window
                },
                beforeClose: function(event, ui) {
                    $(this).dialog("option", "position", 'center');
                },
                buttons: {
                    '<?php echo "Duplica"; ?>': function() {
                        var parent = $(this).data('parent');
                        var id = $(this).data('delid');
                        var title = $('input[name=title]').attr('value');
                        var lang = $('#lang').val();

                        var diag = $(this);

                        var form_data = new FormData();

                        form_data.append('realcontroller', 'content');
                        form_data.append('action', 'copyPage');
                        form_data.append('title', title);
                        form_data.append('id', id);
                        form_data.append('lang', lang);


                        $.ajax({
                            type: 'post',
                            url: "controller/controller.php",

                            contentType: false,
                            processData: false,
                            cache: false,
                            jsonpCallback: 'callback',
                            dataType: 'json',
                            data: form_data,
                            beforeSend: function() {
                                showLoader();

                            },
                            success: function(data) {

                                hideLoader();

                                if (data.item == 'false') {
                                    $('#dialog-clone').append(data.msg);
                                } else {

                                    window.location = "./index.php?do=pages&action=edit&pageid=" + data.item;
                                }
                            }
                        });
                    },
                    '<?php echo "Annulla"; ?>': function() {
                        $(this).dialog('close');
                    }
                }
            });
        });
    </script>
    <?php
    getDataTableScript('table', '0:asc', array(2));
}

function printAdd()
{
    printForm();
    formController('pages', 'add');
}

function printEdit()
{
    global $admincp;
    $data = $admincp->controller->getPageData($_GET['id']);
    printForm(true, $data);
    formController('pages', 'update');
}

function testgrapes()
{
    global $core, $admincp;
    $data = $admincp->controller->getPageData($_GET['id']);
    // var_dump($data['translations']['it']['body']);
    ?>

    <!--<link href="<?= ADMINURL ?>vendor/grapes/plugins/grapesjs-preset-webpage.min.css" rel="stylesheet"/>-->

    <script src="<?= ADMINURL ?>vendor/grapes/grapes.min.js"></script>
    <script src="<?= ADMINURL ?>vendor/grapes/plugins/grapesjs-preset-webpage.min.js"></script>
    <script src="<?= ADMINURL ?>vendor/grapes/plugins/grapesjs-blocks-bootstrap4.min.js"></script>
    <script src="<?= ADMINURL ?>vendor/grapes/plugins/grapesjs-plugin-forms.min.js"></script>

    <form method="post" id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="id" value="<?= $_GET['id'] ?>" />
        <div id="gjs" style="display: block; height: 100%">
            <?= html_entity_decode($data['translations']['it']['body'], ENT_QUOTES) ?>
        </div>
        <textarea id="storage" name="translations[it][body]" style="width: 100%; height: 600px"><?= html_entity_decode($data['translations']['it']['body'], ENT_QUOTES) ?></textarea>
    </form>
    <script>
        $(window).keydown(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });

        const editor = grapesjs.init({
            // Indicate where to init the editor. You can also pass an HTMLElement
            container: '#gjs',
            // Get the content for the canvas directly from the element
            // As an alternative we could use: `components: '<h1>Hello World Component!</h1>'`,
            fromElement: true,
            // Size of the editor
            height: '800px',
            width: 'auto',
            // Disable the storage manager for the moment
            storageManager: {
                id: 'gjs-', // Prefix identifier that will be used inside storing and loading
                type: 'local', // Type of the storage
                autosave: true, // Store data automatically
                autoload: false, // Autoload stored data on init
                stepsBeforeSave: 1, // If autosave enabled, indicates how many changes are necessary before store method is triggered
                storeComponents: true, // Enable/Disable storing of components in JSON format
                storeStyles: true, // Enable/Disable storing of rules in JSON format
                storeHtml: true, // Enable/Disable storing of components as HTML string
                storeCss: true, // Enable/Disable storing of rules as CSS string
            },

            plugins: ['grapesjs-blocks-bootstrap4'],
            pluginsOpts: {
                'grapesjs-blocks-bootstrap4': {
                    // options
                }
            },
            canvas: {
                styles: [
                    'https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css'
                ],
                scripts: [
                    'https://code.jquery.com/jquery-3.3.1.slim.min.js',
                    'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js',
                    'https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'
                ],
            },
            assetManager: {

                // Upload endpoint, set `false` to disable upload, default `false`
                upload: '<?= $core->site_url ?>uploads/uploader.php',

                // The name used in POST to pass uploaded files, default: `'files'`
                uploadName: 'files',

            }
        });

        // autosave
        setInterval(() => {
            $('#storage').html(editor.getHtml());
        }, 10);
    </script>
    <link rel="stylesheet" href="<?= ADMINURL ?>vendor/grapes/css/grapes.min.css">
    <style>
        .gjs-sm-sector-caret,
        .gjs-sm-clear {
            width: 20px !important;
            float: right;
        }
    </style>
    <?php
    formController('pages', 'testUpdateGrapes');
}

function printForm($isUpdate = false, $data = null)
{
    global $core, $admincp, $langs;
    $langList = implode(",", array_diff(getIndexedArray($langs->getSiteLanguages(), null, 'symbol'), array('en')));
    ?>
    <form method="post" id="admin_form" enctype="multipart/form-data" novalidate>
        <?php 
        if ($isUpdate) {
        ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>" />
            <?php 
            if (intval($data['ishome'])) {
            ?>
                <input type="hidden" name="ishome" value="<?= intval($data['ishome']) ?>" />
            <?php
            }
        } 
        ?>
        <h5>Dati generici</h5>
        <?php
        createInput('text', 'container_title', getLabel('_FORM_CONTAINER_TITLE'), true, $data['container_title']);
        // createSwitch("ishome", getLabel('_HOME_PAGE'), 1, $data['ishome']);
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
        $settingsArr = $isUpdate ? getIndexedArray($data['settings'], null, "fk_setting_id") : array();
        $setList = getIndexedArray($admincp->controller->getAvailableSettings(), 'id', 'type', true);
        createSelect(true, 'fk_setting_id', getLabel('_FORM_PAGE_SETTINGS'), false, $setList, $settingsArr);
        ?>

        <div id="type-container" <?= $isUpdate && intval($data['ishome']) == 1 ? 'class="hidden"' : '' ?>>
            <?php
            $typeList = array(
                0 => getLabel('_NORMAL'),
                1 => getLabel('_HARDCODED'),
                2 => getLabel('_HYBRID'),
                3 => getLabel('_ONEPAGE')
            );
            createSelect(false, 'isapp', getLabel('_TYPE_PAGE'), false, $typeList, $isUpdate ? $data['isapp'] : 0);
            ?>
            <div <?= !$isUpdate || $isUpdate && !in_array(intval($data['isapp']), array(1, 2)) ? 'class="hidden"' : '' ?> id="file-container">
                <?php
                $fileList = $admincp->controller->getHCFileList();
                createSelect(false, 'file', getLabel('_INCLUDE FILE'), false, $fileList, $data['file']);
                ?>
            </div>
        </div>
        <div id="permissions-container" <?= $isUpdate && intval($data['ishome']) == 1 ? 'class="hidden"' : '' ?>>
            <?php
            createSwitch("issystem", getLabel('_SYSTEM_PAGE'), 1, $data['issystem']);
            $permissionSet = array(
                'e' => getLabel('_ACTION_EDIT'),
                'a' => getLabel('_ACTION_ATTACHMENTS'),
                'g' => getLabel('_ACTION_GALLERY'),
                'd' => getLabel('_ACTION_DELETE')
            );
            $pagePermissions = !$isUpdate ? $admincp->controller->getDefaultPermissions() : str_split($data['permissions']);
            createCheckboxSet('permissions', getLabel('_PAGE_PERMISSION'), $permissionSet, $pagePermissions);
            ?>
        </div>

        <div id="translations-container">
            <hr>
            <h5><?= getLabel('_TRANS') ?></h5>
            <?php
            // traduzioni
            $langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
            createSelect(false, 'lang', 'Lingua', true, $langList, $admincp->admincp_language);

            foreach ($langList as $lang => $name) {
                $hidden = $lang != $admincp->admincp_language ? 'hidden' : '';
                ?>
                <div id="translation-container-<?= $lang ?>" class="translation-container <?= $hidden ?>">

                    <div id="normal-page-<?= $lang ?>">
                        <?php 
                        if ($isUpdate) {
                        ?>
                            <div class="form-group row">
                                <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12"></div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <a target="_blank" href="<?= "{$core->site_url}{$lang}/{$data['translations'][$lang]['slug']}?preview=enabled" ?>" class="btn btn-outline-danger">Visualizza preview <?= strtoupper($lang) ?></a>
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                        <div <?= $isUpdate && $data['ishome'] ? 'class="hidden"' : '' ?>>
                            <?php
                            createSwitch("translations[{$lang}][active]", getLabel('_VISIBLE') . ' ' . strtoupper($lang), 1, $data['translations'][$lang]['active']);
                            createInput('text', "translations[{$lang}][title]", getLabel('_TITLE') . ' ' . strtoupper($lang), false, $data['translations'][$lang]['title']);
                            createInput('text', "translations[{$lang}][slug]", 'URI ' . strtoupper($lang), false, $data['translations'][$lang]['slug']);
                            ?>
                            <div class="body-container <?= $isUpdate && intval($data['isapp']) > 1 ? 'hidden' : '' ?>">
                                <?php
                                createTextarea("translations[{$lang}][abstract]", 'Abstract ' . strtoupper($lang), false, $data['translations'][$lang]['abstract']);
                                createTinyMCE("translations[{$lang}][body]", getLabel('_FORM_BODY') . ' ' . strtoupper($lang), $data['translations'][$lang]['body']);
                                ?>
                            </div>

                            <div id="one-page-<?= $lang ?>" class="one-page <?= !$isUpdate || $data['isapp'] != 3 ? 'hidden' : '' ?>">
                                <?php
                                createSwitch("translations[{$lang}][anchors]", 'Visualizza menu blocchi ' . strtoupper($lang), 1, $data['translations'][$lang]['anchors']);
                                include('onepage.view.php');
                                ?>
                            </div>
                        </div>
                        <?php
                        createTextarea("translations[{$lang}][keywords]", 'Meta Keywords ' . strtoupper($lang), false, $data['translations'][$lang]['keywords']);
                        createTextarea("translations[{$lang}][description]", 'Meta Description ' . strtoupper($lang), false, $data['translations'][$lang]['description']);
                        createTextarea("translations[{$lang}][meta_title]", 'Meta Title ' . strtoupper($lang), false, $data['translations'][$lang]['meta_title']);
                        ?>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </form>

    <script>
        function checkForm() {
            var check = $("#has_form").is(":checked");
            if (check)
                $("#has_form_dates").removeClass("d-none");
            else
                $("#has_form_dates").addClass("d-none");
        }

        function checkApp() {
            var option = parseInt($('#isapp').val());

            $(".one-page").addClass('hidden');
            $(".normal-page").removeClass('hidden');

            switch (option) {
                case 0:
                    $("#file-container").addClass('hidden');
                    $(".body-container").removeClass('hidden');
                    break;
                case 1:
                    $("#file-container").removeClass('hidden');
                    $(".body-container").addClass('hidden');
                    break;
                case 2:
                    $("#file-container").removeClass('hidden');
                    $(".body-container").removeClass('hidden');
                    break;
                case 3:
                    $("#file-container").addClass('hidden');
                    $(".body-container").addClass('hidden');
                    $(".normal-page").addClass('hidden');
                    $(".one-page").removeClass('hidden');
                    break;
            }
        }

        function checkHome() {
            var checked = $('#ishome').prop('checked');
            if (checked) {
                $("#type-container").addClass('hidden');
                $('.body-container').addClass('hidden');
                $('#permissions-container').addClass('hidden');
            } else {
                $("#type-container").removeClass('hidden');
                $('.body-container').removeClass('hidden');
                $('#permissions-container').removeClass('hidden');
            }
        }

        $(function() {
            checkForm()
            checkApp()
            checkHome()
        });

        $(document).on('change', "#has_form", function() {
            checkForm()
        });

        var required = '<?= required() ?>';
        $("#lang").on('change', function() {
            $('.translation-container').addClass('hidden');
            $('#translation-container-' + $(this).val()).removeClass('hidden');
        });

        function checkPublished(lang) {
            if ($('#translations\\[' + lang + '\\]\\[active\\]').prop('checked'))
                $("label[for='translations\\[" + lang + "\\]\\[title\\]']").append(required);
            else
                $("label[for='translations\\[" + lang + "\\]\\[title\\]'] > img").remove();
        }

        <?php 
        foreach ($langList as $lang => $name) {
        ?>
            $('#translations\\[<?= $lang ?>\\]\\[active\\]').on('change', function() {
                checkPublished('<?= $lang ?>');
            });
            checkPublished('<?= $lang ?>');
        <?php
        }
        ?>

        $("#isapp").on('change', function() {
            checkApp()
        })

        $('#ishome').on('click', function() {
            checkHome()
        })
    </script>
<?php
}

function printAttach()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createAttachments('cnt_pages_translations', 'fk_page_id', $id);
}

function printGallery()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createPhotogallery('cnt_pages', $id);
}

// 2023-01-18 aggiunto metodo per visualizzare i dati del form della pagina
function printSubForm()
{
    global $admincp;
    $id = sanitize($_GET['id']);
    createSubForm('pages', $id);
}
?>
