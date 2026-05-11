<?php
/**
 * AdminCP Configuration View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printConfig()
{
    global $core, $admincp, $langs;
    ?>
    <form id="admin_form" enctype="multipart/form-data" novalidate>
        <?php
        $list = $langs->getAdminCPLanguages();
        $lang = getIndexedArray($list, 'symbol', 'language');
        createSelect(false, 'lang', 'Lingua back-end', true, $lang, $core->lang);        
        createInput('number', 'perpage', 'Risultati per pagina', true, $core->perpage, null, 'Numero di default di righe per pagina');
        createInput('number', 'flood', 'Tempo attesa login errata', true, $core->flood);
        createInput('number', 'attempt', 'Tentativi login', true, $core->attempt);            
        createSwitch('smtp_server', 'Usare server SMTP?', 1, $core->smtp_server);
        ?>
        <div id='smtp_data'>
            <div class="mb-3 p-3 bg-light rounded shadow">
                <h6 class="border-bottom border-gray pb-2 mb-2 font-weight-bold">Dati Server Mail</h6>
                <?php 
                createInput('text', 'smtp_host', 'Host SMTP', false, $core->smtp_host);
                createInput('text', 'smtp_username', 'Username SMTP', false, $core->smtp_username);
                createInput('text', 'smtp_password', 'Password SMTP', false, $core->smtp_password);
                createSwitch('smtp_auth', 'SMTP Autenticato?', 1, $core->smtp_auth);
                createSelect(false, "smtp_secure_protocol", 'Protocollo SMTP', false, array('-','ssl', 'tls'), $core->smtp_secure_protocol);
                createInput('text', 'smtp_port', 'Porta SMTP', false, $core->smtp_port);
                ?>
            </div>	
        </div>
    </form>
    <link rel="stylesheet" href="js/jquery-ui/css/themes/base/jquery-ui.css">
    <script type="text/javascript" src="plugin/tinymce/tinymce.min.js"></script>
    <script type="text/javascript" src="js/jQuery 3.3.1/jquery.js"></script>
    <script type="text/javascript" src="js/jquery-ui/jquery-ui.min.js"></script>
    <script type="text/javascript" src="js/jquery.form.min.js"></script>
    <script type="text/javascript" src="js/nestedSortable/jquery.nestedsortable.js"></script>

    <!-- Includo Timepicker-->
    <link rel="stylesheet" href="<?= ADMINURL ?>js/datepicker/jquery-ui-timepicker-addon.css">
    <script type="text/javascript" src="<?= ADMINURL ?>js/datepicker/jquery-ui-timepicker-addon.js"></script>
    <script type="text/javascript" src="<?= ADMINURL ?>js/datepicker/jquery.ui.datepicker-it.js"></script>
    <script>
        $(document).ready(function() {
            function checkSMTP() {
                if($('#smtp_server').prop('checked'))
                    $('#smtp_data').show();
                else
                    $('#smtp_data').hide();
            }

            checkSMTP();
            $('#smtp_server').on('change', function() {
                checkSMTP();
            });
        });
    </script>
    <?php 
    formController('admincpconf', 'updateAdmicpConfig');
}

/**
 * Funzione per aggiungere menù padre
 */
function addFather()
{
    global $db, $core, $admincp;

    $menu_id = isset($_GET['menu_id']) ?  $_GET['menu_id'] : null;
    $menu= $admincp->controller->getAdmincpMenusParent();
    
    formController('admincpconf', 'processFatherMenu', true, array(), 'father_form');
    ?>

    <form method="post" id="father_form" enctype="multipart/form-data" novalidate>
        <div class="form-group row" id="permission">
            <label for="menus" class="col-md-2 col-form-label"><?= getLabel('_LBL') ?></label>
            <div class="col-md-4">
                <select class="form-control" name="labels" id="labels">
                    <?php 
                    $labelsAdminCp = $db->select($core->t_lbl, "A", "type = 'ADMINCP' AND description != ''","description,label"); 
                    foreach($labelsAdminCp as $key => $value) {
                    ?>
                        <option value="<?= $value['label'] ?>"  <?= $menu_id ?( $menu_id == $key ? 'selected="selected"' :  ''): ''?>> <?= $value['description'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <?php 
        createInput('text','icon', 'Icona', true);
        createSwitch('active', getLabel('_ACTIVE'), 1, isset($data['menu']) ? $data['menu']['active'] : '' );
        ?>
        <a href="javascript:void(0);" class="btn btn-sm btn-outline-success form-submit"><?= getLabel('_ADD') ?></a>
    </form>
<?php 
}

function managePermission()
{
    global $db, $core, $admincp;

    $menu_id = isset($_GET['menu_id']) ?  $_GET['menu_id'] : null;
    // $menu= $admincp->controller->getAdmincpMenus();
    $menu= $admincp->controller->getAdmincpMenusParent();
    
    formController('admincpconf', 'processMenu', true, array(), 'menu_form');
    ?>

    <div class="form-group row" id="permission">
        <label for="menus" class="col-md-2 col-form-label"><?= getLabel('_MENUS') ?></label>
        <div class="col-md-4">
            <select class="form-control" name="menus" id="menus">
                <?php
                foreach($menu as $macro=>$subs) { 
                    if(count($subs) > 1) {
                    ?> 
                        <optgroup class="tp-1" style="font-weight:bold; font-style:italic;" value="<?= $subs['id'] ? $subs['id'] : ''?>" label="<?=$macro?>"></optgroup>
                    <?php 
                    }
                    else {
                    ?>
                        <option class="tp-1" style="font-weight:bold; font-style:italic;" value="<?= $subs['id'] ?>" label="<?=$macro?>" <?= $menu_id ?( $menu_id == $subs['id'] ? 'selected="selected"' :  ''): ''?>></option>
                    <?php 
                    }
                    foreach($subs as $id=>$trans) { 
                        if($id !== 'id') { ?> 
                            <option style="padding-left:25px;" value="<?= $id ?>" <?= $menu_id ?( $menu_id == $id ? 'selected="selected"' :  ''): ''?>> <?= $trans ?></option> 
                        <?php
                        }
                    }
                }
                ?>
            </select>
        </div>
    </div>
    <?php
    if (!is_null($menu_id))
        $data= $admincp->controller->getItemMenuData($menu_id);
    ?>
    <form method="post" id="menu_form" enctype="multipart/form-data" novalidate>
    <h5><?= getLabel('_ADMINCP_MENU_MANAGER') ?></h5>
    <?php 
    createSwitch('active', getLabel('_ACTIVE'), 1, isset($data['menu']) ? $data['menu']['active'] : '' );
    createInput('number','seqno', getLabel('_ADMINCP_MENU_ORDER'), true, isset($data['menu']) ? $data['menu']['seqno'] : '');

    $father_menu= $admincp->controller->getAdmincpMenusFather();
    ?> 
    <div class="form-group row" id="permission"> 
        <label for="father" class="col-md-2 col-form-label"><?= getLabel('_FATHER_ADMINCP_MENU') . " " . required() ?></label>
        <div class="col-md-4">
            <select class="form-control" name="father" id="father">
                <?php 
                if(!in_array($menu_id,array_keys($father_menu))) {
                    foreach($father_menu as $id => $trans) {
                    ?>
                            <option value="<?= $id ?>" <?= isset($data['menu']) ? ($data['menu']['parent_id'] == $id ? 'selected="selected"' :  '') : '' ?>> <?= $trans ?></option> 
                    <?php 
                    }
                } 
                else {
                ?>
                    <option value="<?=$menu_id?>"></option> 
                <?php
                }
                ?>
            </select>
        </div>
    </div>
    <?php printPermissionList(isset($data['permission']) ? $data["permission"]: null)?>
    
    <?php
    if(!is_null($menu_id)) {
    ?>
        <input type='hidden' value="<?= $menu_id ?>" name='menu_id'>
        <a href="javascript:void(0);" class="btn btn-sm btn-outline-success form-submit"><?= getLabel('_ACTION_UPDATE') ?></a>
    <?php 
    }
    else {
    ?>
        <a href="javascript:void(0);" class="btn btn-sm btn-outline-success form-submit"><?= getLabel('_ADD') ?></a>
    <?php
    }
    ?>
    </form>

    <script>
        $(function() {
            $("#menus").on('change', () => {
                var menu= $('#menus').val();
                location.replace('index.php?do=<?= $admincp->do ?>&action=<?= $admincp->action ?>&menu_id=' + menu);
            })
        });
    </script>
<?php 
}

function printPermissionList($permission)
{
    global $admincp;
    ?>
    <h5><?= getLabel('_ADMINCP_PERMISSION_MANAGER') ?>
        <a href="javascript:void(0);" id='add-perm' class="btn btn-sm btn-outline-secondary"><?= getLabel('_ADD') ?></a>
    </h5>
    <?php
    if(!empty($permission)) {
        foreach($permission as $p) {
        ?>
            <div class=' row mb-3 p-3 bg-light rounded shadow'>
                <div class='col-md-3 mb-3 text-center my-auto'>
                    <input type='text' class="form-control d-inline-block" value='<?= $p['local_const'] ?>' name='label[<?= $p['id'] ?>]' placeholder="<?= getLabel('_LBL') ?>">
                </div>
                <div class='col-md-3 mb-3 text-center my-auto'>
                    <input type='text' class="form-control d-inline-block" value='<?= $p['do'] ?>' placeholder="do" name="do[<?= $p['id'] ?>]">
                </div>
                <div class='col-md-3 mb-3 text-center my-auto'>
                    <input type='text' class="form-control d-inline-block" value='<?= $p['module'] ?>' placeholder="module" name="module[<?= $p['id'] ?>]">
                </div>
                <div class='col-md-1 mb-3 text-center my-auto'>
                    <input type='number' class="form-control d-inline-block" value='<?= $p['is_menu'] ?>' placeholder="Menù" name="is_menu[<?= $p['id'] ?>]">
                </div>
                <div class='col-md-1 mb-3 text-center my-auto'>
                    <input type='number' class="form-control d-inline-block" value='<?= $p['sorting'] ?>' placeholder="Ordine" name="sorting[<?= $p['id'] ?>]">
                </div>
                <div class="col-md-1 mb-3 text-center my-auto">
                    <?php createAction('js', 'delete', $p['id'], 'delete'); ?>
                </div>
            </div>
        <?php
        }
    }
    ?>
    <div id='add_perm'></div>
    <script>
        $(function() {
            $('a.delete').on('click',function() {
                $(this).parent().parent().remove();
            });

            $("#add-perm").on('click', function(e) {
                e.preventDefault();
                $("#add_perm").append("<div class=' row mb-3 p-3 bg-light rounded shadow'>"+
                "<div class='col-md-3 mb-3 text-center my-auto'>"+
                    "<input type='text' class='form-control d-inline-block' name='label[new][]' placeholder='<?= getLabel('_LBL') ?>'>"+
                "</div>"+
                "<div class='col-md-3 mb-3 text-center my-auto'>"+
                    "<input type='text' class='form-control d-inline-block' placeholder='do' name='do[new][]'>"+
                "</div>"+
                "<div class='col-md-3 mb-3 text-center my-auto'>"+
                    "<input type='text' class='form-control d-inline-block' placeholder='module' name='module[new][]'>"+
                "</div>"+
                "<div class='col-md-1 mb-3 text-center my-auto'>"+
                "<input type='number' class='form-control d-inline-block' value='0' placeholder='Menù' name='is_menu[new][]'>"+
                "</div>"+
                "<div class='col-md-1 mb-3 text-center my-auto'>"+
                    "<input type='number' class='form-control d-inline-block' placeholder='Ordine' name='sorting[new][]'>"+
                "</div>"+
                "<div class='col-md-1 mb-3 text-center my-auto'>"+
                    "<a href='javascript:void(0);' class='delete'>"+
                        "<img class='table-icon' src='http://admincp3.dev.adverteaser.com/admincp/images/icons/actions/delete.png'>"+
                    "</a>"+
                "</div>"+
            "</div>");
            });
        });
    </script>
<?php
}
?>
