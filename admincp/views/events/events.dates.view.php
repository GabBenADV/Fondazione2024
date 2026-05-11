<?php
/**
 * AdminCP Events Dates View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printEdit()
{
    global $admincp;

    $data = $admincp->controller->getDateData($_GET['date_id']);
    printForm(true, $data);
    formController('dates', 'update');
}
    
function printAdd()
{
    printForm(false, array('fk_event_id' => $_GET['event_id']));
    formController('dates', 'add');
}

function printForm($isUpdate, $data)
{
    global $admincp, $langs;
    $event_id=$data['fk_event_id'];
    ?>
    <form id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="fk_event_id" value="<?= $event_id ?>" />
        <?php 
        if($isUpdate) {
        ?>
            <input type="hidden" name="fk_date_id" value="<?= $data['id'] ?>" />
        <?php 
        }
        else { 
            $data=null;
        }
        ?>

        <h5><?= getLabel('_FORM_GENERIC_DATA') ?></h5>
        <?php
        $date = $isUpdate ? convertDate($data['date']) : '';
        createInput('text', 'date', getLabel('_FORM_DATE_DATES'), true, $date, 'datepicker');

        $time_start = $isUpdate ? (isset($data['time_start'])? $data['time_start'] : '') : '';
        createInput('text', 'time_start', getLabel('_TIME_START'), false, $time_start, 'timepicker');

        $time_end = $isUpdate ? (isset($data['time_end'])? $data['time_end'] : '') : '';
        createInput('text', 'time_end', getLabel('_TIME_END'), false, $time_end, 'timepicker');

        $sub_start = $isUpdate ? convertDate($data['sub_start']) : '';
        createInput('text', 'sub_start', getLabel('_FORM_START_SUB'), true, $sub_start, 'datepicker');

        $sub_end = $isUpdate ? convertDate($data['sub_end']) : '';
        createInput('text', 'sub_end',  getLabel('_FORM_END_SUB'), true, $sub_end, 'datepicker');

        createInput('text', 'address', getLabel('_FORM_ADDRESS'), true, $data['address']);
        createTextarea('container_description', getLabel('_FORM_CONTAINER_DESC'), true, $data['container_description']);
        createInput('number', 'places', getLabel('_FORM_AVAILABLE_PLACES'), true, $data['places']);
        ?>
        <hr>
        <h5><?= getLabel('_TRANSLATE') ?></h5>
        <?php

        // traduzioni
        $langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
        createSelect(false, 'lang', getLabel('_LANG'), true, $langList, $admincp->admincp_language);

        foreach($langList as $lang => $name) {
            $hidden = $lang!=$admincp->admincp_language ? 'hidden' : '';
            ?>
            <div id="translation-container-<?= $lang ?>" class="translation-container <?= $hidden ?>">
                <?php         
                createSwitch("translations[{$lang}][active]", getLabel('_VISIBLE'). ' ' . strtoupper($lang), 1, isset($data['translations'][$lang]) ? $data['translations'][$lang]['active'] : "");
                createTextarea("translations[{$lang}][description]", getLabel('_DESCRIPTION'). ' ' . strtoupper($lang), false, isset($data['translations'][$lang]) ? $data['translations'][$lang]['description'] : "");
                ?>
            </div>
            <?php
        }
        ?>
    </form>

    <script>
        $("#lang").on('change',function(){
            $('.translation-container').addClass('hidden');
            $('#translation-container-'+$(this).val()).removeClass('hidden');
        });
    </script>
<?php        
}

function printList()
{
    global $admincp;
    $list= $admincp->controller->getAll($_GET['event_id']);
    ?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th class="text-center"><?= getLabel('_DATE') ?></th>
                <th class="text-center"><?= getLabel('_TIME') ?></th>
                <th><?= getLabel('_DESCRIPTION') ?></th>
                <th class="text-center"><?= getLabel('_FORM_START_SUB') ?></th>
                <th class="text-center"><?= getLabel('_FORM_END_SUB') ?></th>
                <th><?= getLabel('_TOTAL_PLACES') ?></th>
                <th><?= getLabel('_FORM_AVAILABLE_PLACES') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(is_array($list)) {
                foreach($list as $l) {
                ?>
                    <tr id="row-<?= $l['id'] ?>">
                        <td class="text-center"><?= convertDate($l['date']) ?></td>
                        <td class="text-center"><?= (!empty($l['time_start']) && !empty($l['time_end'])) ? substr($l['time_start'], 0, -3) . " - " . substr($l['time_end'], 0, -3) : '-' ?></td>
                        <td><?= $l['container_description'] ?></td>
                        <td class="text-center"><?= convertDate($l['sub_start']) ?></td>
                        <td class="text-center"><?= convertDate($l['sub_end']) ?></td>
                        <td><?= $l['places'] ?></td>
                        <td><?= $l['places'] - $admincp->controller->getCountSubs($l['id']) ?></td>
                        <td class="text-center">
                            <?php 
                            createAction('internal', 'edit', array('event_id' => $l['fk_event_id'], 'date_id' => $l['id']), 'edit', getLabel('_ACTION_EDIT'));     
                            createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE'));
                            createAction('external', "dateSubscriber", array('module' => 'subscribers', 'date_id' => $l['id'], 'event_id' => $l['fk_event_id']), 'people' . ($admincp->controller->getCountSubs($l['id']) ? "_alerts" : ""), getLabel('_EVENTS_SUBSCRIBERS'), null, 'events');        
                            ?>
                        </td>
                    </tr>
                <?php
                }
            }
            ?>
        </tbody>
    </table>
    <?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE') , array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

    <script>
        $(document).ready(function() {
            $('a.delete').on('click',function() {
                $('#delete-button').attr('data-id', $(this).attr('data-id'));
                $('#delete-dialog').modal('toggle');
            });
            
            $('#delete-button').on('click',function() {
                var id = $(this).attr('data-id');
                var deleteFunc = function(data){
                    if(data.msg.search("error") === -1)
                        deleteRow('table', '#row-'+id);
                    showResponse(data);
                    $("#delete-dialog").modal('toggle');
                }

                ajaxCall('dates', 'delete', null, [id], deleteFunc);
            });
        });
    </script>
    <?php
    getDataTableScript('table', '0:desc', array(7));
}
?>
