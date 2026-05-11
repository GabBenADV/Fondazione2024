<?php
if (!defined('_VALID_PHP')) {
    die('REQUEST: DENIED.');
}

function printList()
{
    global $admincp;

    $list = $admincp->controller->getAll('FRONTEND');
?>
    <table class="table table-hover table-sm table-bordered" id="table">
        <thead class="thead-dark">
            <tr>
                <th><?= getLabel('_LBL') ?></th>
                <th><?= getLabel('_DESCRIPTION') ?></th>
                <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!is_null($list)) {
                foreach ($list as $l) {
            ?>
                    <tr id="row-<?= $l['id'] ?>">
                        <td><?= $l['label'] ?></td>
                        <td><?= $l['description'] ?></td>
                        <td class="text-center">
                            <?php createAction('internal', 'edit', $l['id'], 'edit', getLabel('_ACTION_EDIT')) ?>
                            <?php createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE')) ?>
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

            //Da verificare se è possibile convertirla in funzione generica

            $('#delete-button').on('click', function() {

                var id = $(this).attr('data-id');
                $.ajax({
                    type: 'post',
                    url: 'controller/controller.php',
                    data: 'realcontroller=<?= $admincp->do ?>&action=delete&id=' + id,
                    dataType: 'json',
                    success: function(data) {
                        deleteRow('table', '#row-' + id);
                        showResponse(data);
                        $("#delete-dialog").modal('toggle');
                    }
                });
            });
        });
    </script>
<?php

    getDataTableScript('table', '0:asc', array(2));
}

function printEdit()
{

    global $admincp;
    $data = $admincp->controller->getLabel($_GET['id']);

    printForm(true, $data);
    formController('labels', 'update');
}

function printAdd()
{
    printForm(false, null);
    formController('labels', 'add');
}

function printForm($isUpdate, $data)
{
    global $admincp, $core, $langs;
?>
    <form class="needs-validation" method="post" id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="type" value="FRONTEND" />
        <input type="hidden" name="redirect" value="do=labels" />

        <?php if ($isUpdate) { ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>" />
        <?php }

        createInput('text', 'label', getLabel('_LBL'), true, $data['label']);
        createInput('text', 'description', getLabel('_DESCRIPTION'), false, $data['description']);
        ?>

        <div class="mb-3 p-3 bg-light rounded shadow">

            <h6><?= getLabel('_TRANSLATE') ?></h6>
            <?php
            $langs = $langs->getAll(true);
            ?>
            <div id="translations-list" style="margin-left: 15px">
                <?php
                $trList = null;

                if ($isUpdate)
                    $trList = $admincp->controller->getTranslations($data['id']);

                foreach ($langs as $l) {
                    createTextarea("translations[{$l['symbol']}][translation]", $l['language_it'], false, isset($trList[$l['symbol']]) ? $trList[$l['symbol']] : null, null, false, 6, 15);
                    //createInput('text', "translations[{$l['symbol']}][translation]", $l['language_it'], false, isset($trList[$l['symbol']]) ? $trList[$l['symbol']] : null);
                }
                ?>

            </div>

        </div>

    </form>

    <script>
        var required = '<?= required() ?>';
        var default_site = "<?= $core->site_lang ?>";
        var default_admincp = "<?= $core->lang ?>";
        var equal = (default_admincp == default_site);
        var checkB = false;
        var checkF = false;
        $(document).ready(function() {
            function checkBackend() {
                if ($('#backend').prop('checked')) {
                    if (!checkF || !equal)
                        $("label[for='translations[" + default_admincp + "][translation]']").append(required);
                    checkB = true;
                } else {
                    if (!checkF || !equal)
                        $("label[for='translations[" + default_admincp + "][translation]'] > img").remove();
                    checkB = false;
                }
            }

            function checkFrontend() {
                if ($('#frontend').prop('checked')) {
                    if (!checkB || !equal)
                        $("label[for='translations[" + default_site + "][translation]']").append(required);
                    checkF = true;
                } else {
                    if (!checkB || !equal)
                        $("label[for='translations[" + default_site + "][translation]'] > img").remove();
                    checkF = false;
                }
            }
            $('#backend').on('change',function() {
                checkBackend();
            });

            $('#frontend').on('change',function() {
                checkFrontend();
            });

            checkBackend();
            checkFrontend();

        });
    </script>
<?php

}

function printImport()
{
    global $admincp, $core, $langs; ?>
    <form class="needs-validation" method="post" id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="type" value="FRONTEND" />
        <input type="hidden" name="redirect" value="do=labels" />
        <?php 
            createFileInput("imported", "Inserire qua l'excel da importare", true, 100000000, ".xls,.xlsx");
        ?>

    </form>
<?php
    formController('labels', 'import');
}

?>