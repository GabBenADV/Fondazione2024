<?php
/**
 * AdminCP FAQ Categories View
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printEdit()
{
    global $admincp;
    $data= $admincp->controller->getDataData($_GET['id']);
    printForm(true, $data);
    formController('faq', 'updateData');
}

function printAdd()
{
    printForm(false, null);
    formController('faq', 'addData');
}

function printForm($isUpdate=false, $data=null)
{
	global $admincp, $langs;
	?>
    <form id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="type" value="CAT" />

        <?php 
        if($isUpdate) {
        ?>
            <input type="hidden" name="fk_data_id" value="<?= $data['id'] ?>" />
        <?php 
        }
        ?>
        <h5><?= getLabel('_FORM_GENERIC_DATA') ?></h5>

        <?php
        createInput('text', 'data_container',  getLabel('_FORM_CONTAINER_CAT'), true, $data['data_container']);
        ?>
        <hr>
        <h5><?= getLabel('_TRANSLATE') ?></h5>
        <?php

        // traduzioni
        $langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
        createSelect(false, 'lang', getLabel('_LANGS'), true, $langList, $admincp->admincp_language);

        foreach($langList as $lang => $name) {
            $hidden = $lang!=$admincp->admincp_language ? 'hidden' : '';
            ?>
            <div id="translation-container-<?= $lang ?>" class="translation-container <?= $hidden ?>">
                <?php
                createInput('text', "translations[{$lang}][translation]", getLabel('_DESCRIPTION') . ' ' . strtoupper($lang), false, isset($data['translations'][$lang]) ? $data['translations'][$lang]['translation'] : "");
                ?>
            </div>
        <?php
        }
        ?>
    </form>

    <script>
        $("#lang").on('change', function() {
            $('.translation-container').addClass('hidden');
            $('#translation-container-'+$(this).val()).removeClass('hidden');
        });
    </script>
<?php
}

function printList() {
    global $admincp;
	$list= $admincp->controller->getAll('CAT');
    ?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th><?= getLabel('_FAQ_CAT') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(is_array($list)) {
                foreach($list as $l) {
                ?>
                    <tr id="row-<?= $l['id'] ?>">
                        <td><?= $l['id'] ?></td>
                        <td><?= $l['data_container'] ?></td>
                        <td class="text-center">
                            <?php 
                            createAction('internal', 'edit', $l['id'], 'edit', getLabel('_ACTION_EDIT'));     
                            createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE'));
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
            $('a.delete').on('click', function() {
                $('#delete-button').attr('data-id', $(this).attr('data-id'));
                $('#delete-dialog').modal('toggle');
            });
            
            $('#delete-button').on('click', function() {
                var id = $(this).attr('data-id');
                var deleteFunc = function(data) {
                    if(data.msg.search("error") === -1)
                        deleteRow('table', '#row-'+id);
                    showResponse(data);
                    $("#delete-dialog").modal('toggle');
                }

                ajaxCall('faq', 'deleteData', null, [id], deleteFunc);
            });
        });
    </script>

    <?php
    getDataTableScript('table', '0:desc', array(2));
}
?>
