<?php
/**
 * AdminCP Events Subscribers View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printEdit()
{
    global $admincp;

    $data = $admincp->controller->getSubscriberData($_GET['subscr_id']);
    $data['fk_event_id'] = $_GET['event_id'];
    printForm(true, $data);
    formController('subscribers', 'update');
}
    
function printAdd()
{
    printForm(false, array('fk_event_id' => $_GET['event_id']));
    formController('subscribers', 'add');
}

function printForm($isUpdate, $data)
{
    global $admincp;
    $event_id= $data['fk_event_id'];
    ?>
    <form id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="fk_event_id" value="<?= $event_id ?>" />
        <?php 
        if($isUpdate) {
        ?>
            <input type="hidden" name="fk_subscriber_id" value="<?= $data['id'] ?>" />
        <?php
        }
        else {
            $data=null;
        }

        createInput('text', 'fname', getLabel('_NAME'), true, $data['fname']);
        createInput('text', 'lname', getLabel('_SURNAME'), true, $data['lname']);
        createInput('email', 'email', getLabel('_EMAIL'), true, $data['email']);
        createInput('text', 'business', getLabel('_BUSINESS'), true, $data['business']);
        createInput('text', 'role', getLabel('_ROLE'), true, $data['role']);
        createInput('text', 'telephone', getLabel('_TELEPHONE'), true, $data['telephone']);
        $datesList= $admincp->controller->getDatesList($event_id);
        $subscriber_dates = $isUpdate ? $admincp->controller->getDateSubscriber($data['id'], $event_id) : null;
        ?>

        <div class="form-group row">
            <label for="access" class="col-md-2 col-form-label"><?= getLabel('_FORM_AVAILABLE_DATES') . " " . required() ?></label>
            <div class="col-md-4">
                <select class="form-control" name="dates[]" multiple="multiple" id='dates'>
                    <?php 
                    if(is_array($datesList))
                        foreach($datesList as $day=>$dates) {
                        ?> 
                            <optgroup class="tp-1" style="font-weight:bold; font-style:italic;" label="<?= convertDate($day)?>"></optgroup>
                            <?php
                            foreach($dates as $id=>$info) {
                            ?> 
                                <option style="padding-left:15px;" <?= !$info['available'] ? 'disabled' : '' ?> value="<?= $id ?>" <?= $isUpdate ?(in_array_r($id, $subscriber_dates) ? 'selected="selected"' :  ''): ''?>> <?= $info['description'] . (!$info['available'] ? ' - '. getLabel('_FORM_NO_PLACES') : '') ?></option> 
                            <?php
                            }
                        }
                        ?>
                </select>
                <div id="dates-json-alert" class="json-tooltip-container"></div>  
            </div>
		</div>
    </form>
<?php
}

function printFromDateList()
{
    global $admincp;
    $list= $admincp->controller->getAllFromDate($_GET['date_id']);
?>
    <table class="table table-hover table-sm table-bordered" id="table">
    <thead class="thead-dark">
        <tr>
            <th><?= getLabel('_NAME') ?></th>
            <th><?= getLabel('_SURNAME') ?></th>
            <th><?= getLabel('_EMAIL') ?></th>
            <th><?= getLabel('_BUSINESS') ?></th>
            <th class="text-center"><?= getLabel('_DATE_SUBS') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if(is_array($list)) {
            foreach($list as $l) { 
            ?>
                <tr id="row-<?= $l['id'] ?>">
                    <td><?= $l['fname'] ?></td>
                    <td><?= $l['lname'] ?></td>
                    <td><?= $l['email'] ?></td>
                    <td><?= $l['business'] ?></td>
                    <td class="text-center"><?= convertDate($l['registered'], true, 'd/m/Y H:i') ?></td>
                </tr>
            <?php
            }
        }
        ?>
    </tbody>
</table>

<?php
    getDataTableScript('table', '0:desc');
}

function printList()
{
    global $admincp;
    $list= $admincp->controller->getAllFromEvent($_GET['event_id']);
    ?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th><?= getLabel('_NAME') ?></th>
                <th><?= getLabel('_SURNAME') ?></th>
                <th><?= getLabel('_EMAIL') ?></th>
                <th><?= getLabel('_BUSINESS') ?></th>
                <th class="text-center"><?= getLabel('_DATE_SUBS') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(is_array($list)) {
                foreach($list as $l) {
                ?>
                    <tr id="row-<?= $l['id'] ?>">
                        <td><?= $l['fname'] ?></td>
                        <td><?= $l['lname'] ?></td>
                        <td><?= $l['email'] ?></td>
                        <td><?= $l['business'] ?></td>
                        <td class="text-center" data-sort='<?= $l['registered'] ?>' ><?= convertDate($l['registered'], true, 'd/m/Y H:i') ?></td>
                        <td class="text-center">
                            <?php 
                            createAction('internal', 'edit', array('subscr_id' => $l['id'], 'event_id' => $_GET['event_id']), 'edit', getLabel('_ACTION_EDIT'));     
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
        $(document).ready(function(){
            $('a.delete').on('click',function(){
                $('#delete-button').attr('data-id', $(this).attr('data-id'));
                $('#delete-dialog').modal('toggle');
            });
            
            $('#delete-button').on('click',function(){
                var id = $(this).attr('data-id');
                var deleteFunc = function(data){
                    if(data.msg.search("error") === -1)
                        deleteRow('table', '#row-'+id);
                    showResponse(data);
                    $("#delete-dialog").modal('toggle');
                }

                ajaxCall('subscribers', 'delete', null, [id], deleteFunc);
            });
        });
    </script>

    <?php
    getDataTableScript('table', '0:desc', array(5));
}
?>
