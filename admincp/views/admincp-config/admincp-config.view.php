<?php
/**
 * AdminCP Configuration View
 */


if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');


/**
 * Stampa un form per la modifica della configurazione di AdminCP
 */
function printAdminCPConfig()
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
    formController('admincpconf', 'updateAdmiCPConfig');
}


/**
 * Stampa un form per l'aggiunta o la modifica di un Menù di AdminCP
 */
function printManageMenus()
{
    global $db, $core, $admincp;

    $menu_id = isset($_GET['menu_id']) ?  $_GET['menu_id'] : null;
    $menus = $admincp->controller->getAdminCPMenus();

    formController('admincpconf', 'processMenu', true, array(), 'menu_form');
    ?>
    <div class="alert alert-warning">
        Attenzione, questa funzionalità è in versione di test.<br>
        Per modifiche precise, modificare il database.
    </div>
    <div class="form-group row">
        <label for="menus" class="col-md-2 col-form-label"><?= getLabel('_MENUS') ?></label>
        <div class="col-md-4">
            <select class="form-control" name="menus" id="menus">
                <option value="0" style="font-style:italic;"> -- Nuovo Menù --</option>
                <?php
                foreach($menus as $macro => $subs) { 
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
                    foreach($subs as $id => $trans) { 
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
        $data= $admincp->controller->getAdminCPMenuData($menu_id);
    ?>
    <form method="post" id="menu_form" enctype="multipart/form-data" novalidate>
        <?php
        if(!is_null($menu_id)) {
        ?>
            <h5><?= getLabel('_ADMINCP_MENU_MANAGE') ?></h5>
        <?php 
        }
        else {
        ?>
            <h5><?= getLabel('_ADMINCP_MENU_ADD') ?></h5>
        <?php
        }
        ?>
        <div class="form-group row"> 
            <label for="parent" class="col-md-2 col-form-label"><?= getLabel('_PARENT_ADMINCP_MENU') ?></label>
            <div class="col-md-4">
                <select class="form-control" name="parent" id="parent">
                    <?php 
                    $parent_menu = $admincp->controller->getAdminCPParentMenus();
                    if(!in_array($menu_id, array_keys($parent_menu))) {
                        foreach($parent_menu as $id => $trans) {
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
        <div class="form-group row">
            <label for="label" class="col-md-2 col-form-label"><?= getLabel('_LBL') ?></label>
            <div class="col-md-4">
                <select class="form-control" name="label" id="label">
                    <?php 
                    $labelsAdminCp = $db->select($core->t_lbl, "A", "type = 'ADMINCP' AND description != ''","description, label"); 
                    foreach($labelsAdminCp as $key => $value) {
                    ?>
                        <option value="<?= $value['label'] ?>" <?= isset($data['menu']) ? ($data['menu']['local_const'] == $value['label'] ? 'selected="selected"' :  '') : '' ?>> <?= $value['description'] ?></option>
                    <?php 
                    } 
                    ?>
                </select>
            </div>
        </div>
        <?php
        createInput("text", "do", "Do", true, isset($data['menu']) ? $data['menu']['do'] : "");
        createInput("text", "module", "Module", false, isset($data['menu']) ? $data['menu']['module'] : '');
        createInput("number", "sorting", getLabel('_ADMINCP_MENU_ORDER'), true, isset($data['menu']) ? $data['menu']['sorting'] : '');

        createSwitch('is_menu', "Sidebar", 1, isset($data['menu']) ? $data['menu']['is_menu'] : '' );
        createSwitch('active', getLabel('_ACTIVE'), 1, isset($data['menu']) ? $data['menu']['active'] : '' );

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
                var menu = $('#menus').val();
                if (menu != 0) {
                    location.replace('index.php?do=<?= $admincp->do ?>&action=<?= $admincp->action ?>&menu_id=' + menu);
                }
                else {
                    location.replace('index.php?do=<?= $admincp->do ?>&action=<?= $admincp->action ?>');
                }
            })
        });
    </script>
<?php 
}


/**
 * Stampa un form per l'aggiunta un Menù Genitore di AdminCP
 */
function printAddParent()
{
    global $db, $core;
    
    formController('admincpconf', 'processParentMenu', true, array(), 'parent_form');
    ?>
    <div class="alert alert-warning">
        Attenzione, questa funzionalità è in versione di test.<br>
        Per modifiche precise, modificare il database.
    </div>
    <form method="post" id="parent_form" enctype="multipart/form-data" novalidate>
        <div class="form-group row">
            <label for="label" class="col-md-2 col-form-label"><?= getLabel('_LBL') ?></label>
            <div class="col-md-4">
                <select class="form-control" name="label" id="label">
                    <?php 
                    $labelsAdminCp = $db->select($core->t_lbl, "A", "type = 'ADMINCP' AND description != ''","description, label"); 
                    foreach($labelsAdminCp as $key => $value) {
                    ?>
                        <option value="<?= $value['label'] ?>"> <?= $value['description'] ?></option>
                    <?php 
                    } 
                    ?>
                </select>
            </div>
        </div>
        <?php 
        createInput('text', 'icon', 'Icona', true);
        createSwitch('is_menu', "Sidebar", 1, isset($data['menu']) ? $data['menu']['is_menu'] : '' );
        createSwitch('active', getLabel('_ACTIVE'), 1, isset($data['menu']) ? $data['menu']['active'] : '' );
        ?>
        <a href="javascript:void(0);" class="btn btn-sm btn-outline-success form-submit"><?= getLabel('_ADD') ?></a>
    </form>
    <?php 
}
?>
