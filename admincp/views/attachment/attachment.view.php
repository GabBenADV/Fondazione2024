<?php

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $admincp, $core;

//Richiamo la classe
require(LIB . 'attachments.class.php');
$attachs = new Attachments();
$attachs->setData($fk_table_id, $column, $fk_record_id, $cats);

formController('attachments', 'add', false, array(), 'add_attach', true);

$langList = getIndexedArray($db->select("lng_languages", 'A', "symbol IN('" . implode("','", array_keys($attachs->lang_index)) . "')"), 'symbol', 'language_it');

?>
<div class='row mb-3'>
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-xs-6">
        <select class="form-control d-inline-block" name="languages" id="languages">
            <?php foreach ($langList as $id => $val) { ?>
                <option value="<?= $attachs->lang_index[$id] ?>" <?= ($id == $core->site_lang) ? 'selected' : ''; ?>><?= $val ?></option>
            <?php
            } ?>
        </select>
    </div>
</div>
<?php $cats = $attachs->getDocCats(); ?>
<?php foreach ($langList as $lang => $language) { ?>
    <div class="attach-lang hidden" id='attach-lang-<?= $attachs->lang_index[$lang] ?>'>
        <h6><?= getLabel('_ACTION_ATTACHMENTS') . " " . $language ?></h6>
        <?php $atts = $attachs->getLangAttachs($lang, true);
        if (is_array($atts)) {
            foreach ($atts as $c => $att) { ?>
                <label class='p-3'><?= $cats[$c] ?></label>
                <?php if (!empty($att)) { ?>
                    <ul class="menu-tree" cat='<?= $c ?>' style="list-style-type: none;">
                        <?php foreach ($att as $a) { ?>
                            <li id="list-<?= $a['id_link'] ?>" class='row mb-3 p-3 mr-1 bg-light rounded shadow'>

                                <div class="col-md-1 mb-3 text-center my-auto">
                                    <?php createAction('js', 'delete', $a['id_link'], 'delete'); ?>
                                </div>
                                <div class="col-md-3 my-auto">
                                    <a target="_blank" href="<?= $core->site_url . DOWNLOADER_PATH ?>downloader.php?id=<?= $a['id'] ?>"><?= $a['title'] ?></a>
                                </div>
                            </li>
                        <?php
                        } ?>
                    </ul>
        <?php
                }
            }
        } ?>
    </div>
<?php
} ?>

<h5 class='pt-3'><?= getLabel('_ADD') ?></h5>
<div class="bg-secondary mb-3 p-3 rounded shadow text-white">
    <form id="add_attach" enctype="multipart/form-data" novalidate>
        <input type='hidden' value="<?= $_GET['id'] ?>" name='data_id'>
        <input type='hidden' value="<?= $fk_table_id ?>" name='fk_table_id'>
        <input type='hidden' value="<?= $admincp->do ?>" name='do'>
        <input type='hidden' value="<?= $attachs->lang_index[$core->site_lang] ?>" name='lang_new' id='lang_new'>
        <input type='hidden' value="<?= $core->site_lang ?>" name='lang_sy' id='lang_sy'>
        <?php
        createRadioButtons('filetype', getLabel('_FILE_TYPE'), array('new' => getLabel('_NEW_FILE'), 'old' => getLabel('_EXISTING_FILE')), 'new');
        createFileInput('file', getLabel('_NEW_FILE'), true, 999999999999);
        createInput('text', "title", getLabel('_TITLE'), true);
        createSwitch('library', getLabel('_FILES_CHOICE'));
        foreach ($attachs->lang_index as $lang) { ?>
            <div class='file_exist'>
                <?php createSelect(false, 'file_' . $lang, getLabel('_INCLUDE FILE'), true, $attachs->getAllDocs($lang)); ?>
            </div>
        <?php }
        createSelect(false, 'fk_cat_id', getLabel('_CATEGORY'), true, $cats);
        ?>
        <button type="submit" class="btn btn-outline-light"><?= getLabel('_ACTION_ADD') ?></button>
    </form>
</div>
<?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

<script type="text/javascript" src="js/tree/jquery.tree.js"></script>
<script>
    $(document).ready(function() {
        $('.menu-tree').sortable({
            placeholder: "ui-state-highlight",
            update: function(event, ui) {
                ajaxCall('attachments', 'reorder', null, $(this).sortable('toArray'), showResponse);
            }
        });

        $('a.delete').on('click', function() {
            $('#delete-button').attr('data-id', $(this).attr('data-id'));
            $('#delete-dialog').modal('toggle');
        });


        $('#delete-button').on('click', function() {
            var id = $(this).attr('data-id');
            var response = function(data) {
                location.reload();
            };
            ajaxCall('attachments', 'delete', null, [id], response);
        });

        function checkLang() {
            var l = $('#languages').val();
            $('.attach-lang:not(.hidden)').addClass('hidden');
            $('#attach-lang-' + l).removeClass('hidden');
            $('#lang_new').val(l);
            $('.file_exist').addClass('hidden');
            $('#div-file_' + l).parent().removeClass('hidden');
        }

        $('#languages').on('change', function() {
            checkLang();
        });

        checkLang();
        checkType();

        function checkType(val = null) {
            var type = val === null ? $('#filetype').val() : val;
            if (type === 'new') {
                $('#div-file').removeClass("d-none");
                $('#div-library').removeClass("d-none");
                $('#div-title').removeClass("d-none");
                $('.file_exist').addClass("d-none");
            } else {
                $('#div-file').addClass("d-none");
                $('#div-library').addClass("d-none");
                $('#div-title').addClass("d-none");
                $('.file_exist').removeClass("d-none");
            }
        }

        $('input[type=radio]').on('change',function() {
            checkType($(this).val());
        });
    });
</script>