<?php
/**
 * AdminCP Menus View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printAdd()
{
    global $admincp;
    $lang = isset($_GET['lang']) ? $_GET['lang'] : $admincp->admincp_language;
    printForm(false, null, $lang);
    formController('menus', 'add');
}

function printEdit()
{
    global $admincp;

    $id = $_GET['id'];
    $row = $admincp->controller->getMenuVoice($id);
    $lang = isset($_GET['lang']) ? $_GET['lang'] : $admincp->admincp_language;
    printForm(true, $row, $lang);
    formController('menus', 'update');
}

function printForm($isUpdate = false, $data = null, $lang)
{
    global $admincp, $langs;
    ?>

    <form method="post" id="admin_form" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="lang" value="<?= $lang ?>" />
        <?php 
        if ($isUpdate) { 
        ?>
            <input type="hidden" name="id" value="<?= $data['id'] ?>" />
        <?php 
        }
        createInput('text', 'name', getLabel('_NAME'), true, $data['name']);
        createSwitch("logged", getLabel('_LOGIN_REQUIRED'), 1, $data['logged']);

        $menuList = $admincp->controller->getMenuDropListByLang($lang, $data['id']);
        createSelect(false, 'parent_id', getLabel('_POSITION'), false, $menuList, $isUpdate ? $data['parent_id'] : 0);

        $typeList = $admincp->controller->getMenusType();
        createSelect(false, 'fk_cnt_content_id', getLabel('_CONTENT_TYPE'), true, $typeList, $data['fk_cnt_content_id']);
        ?>
        <div class="content-div <?= !$isUpdate || ($isUpdate && $data['fk_cnt_content_id'] != 4) ? 'hidden' : '' ?>" id="target-selector">
            <?php createSelect(false, 'target', "Target", true, array('_blank' => 'Pagina nuova', '_self' => 'Pagina corrente'), $isUpdate ? $data['target'] : '_self'); ?>
        </div>
        <div class="content-div <?= !$isUpdate || ($isUpdate && $data['fk_cnt_content_id'] != 2) ? 'hidden' : '' ?>" id="content-selector">
            <?php
            $pagesList = $admincp->controller->getPagesList($lang);
            if (!$isUpdate)
                $pagesList[0] = '<strong>' . getLabel('_PAGE_NEW') . '</strong>';
            createSelect(false, 'fk_record_id[2]', 'Pagina', true, $pagesList, $data['fk_record_id']);
            ?>
        </div>

        <div class="content-div <?= !$isUpdate || ($isUpdate && $data['fk_cnt_content_id'] != 3) ? 'hidden' : '' ?>" id="news-selector">
            <?php
            $newsList = $admincp->controller->getNewsCategoriesList($lang);
            createSelect(false, 'fk_record_id[3]', getLabel('_NEWS_CATEGORY'), true, $newsList, $data['fk_record_id']);
            ?>
        </div>

        <div class="content-div <?= !$isUpdate || ($isUpdate && $data['fk_cnt_content_id'] != 5) ? 'hidden' : '' ?>" id="events-selector">
            <?php
            $eventsList = $admincp->controller->getEventsCategoriesList($lang);
            createSelect(false, 'fk_record_id[5]', getLabel('_EVENTS_CATEGORY'), true, $eventsList, $data['fk_record_id']);
            ?>
        </div>

        <div class="content-div <?= !$isUpdate || ($isUpdate && $data['fk_cnt_content_id'] != 4) ? 'hidden' : '' ?>" class="content-div" id="content-link">
            <?php
            createInput('text', 'link', 'Link', true, $data['link']);
            ?>
        </div>
        <?php
        createSwitch('active', getLabel('_PUBLISH'), 1, $data['active']);
        // createSwitch('home_page', 'Home page', 1, $data['home_page']);
        ?>
    </form>

    <script>
        $("#view-subtitle > h4").append(' > <?= strtoupper(sanitize($_GET['lang'])) ?>');
        $(document).ready(function() {
            $('#fk_cnt_content_id').on('change',function() {

                $('.content-div').addClass('hidden');
                var option = $(this).val();

                switch (option) {
                    case '2':
                        $('#content-selector').removeClass('hidden');
                        $('#news-selector').addClass('hidden');
                        $('#content-link').addClass('hidden');
                        $('#events-selector').addClass('hidden');
                        $('#target-selector').addClass('hidden');
                        break;
                    case '4':
                        $('#content-selector').addClass('hidden');
                        $('#news-selector').addClass('hidden');
                        $('#content-link').removeClass('hidden');
                        $('#events-selector').addClass('hidden');
                        $('#target-selector').removeClass('hidden');
                        break;
                    case '3':
                        $('#content-selector').addClass('hidden');
                        $('#news-selector').removeClass('hidden');
                        $('#content-link').addClass('hidden');
                        $('#events-selector').addClass('hidden');
                        $('#target-selector').addClass('hidden');
                        break;
                    case '5':
                        $('#content-selector').addClass('hidden');
                        $('#news-selector').addClass('hidden');
                        $('#content-link').addClass('hidden');
                        $('#events-selector').removeClass('hidden');
                        $('#target-selector').addClass('hidden');
                        break;
                    default:
                        break;
                }
            });
        });
    </script>
<?php
}

function printList()
{
    global $admincp, $langs, $user;
    $lang = isset($_GET['lang']) ? $_GET['lang'] : 'it';
    ?>

    <div class="row">
        <div class="col-md-3">
            <select class="form-control" name="langSel" id="langSel">
                <?php 
                foreach (getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it') as $key => $val) { 
                ?>
                    <option value="<?= $key ?>" <?= ($lang === $key) ? 'selected="selected" ' : ''; ?>><?= $val ?></option>
                <?php 
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <?php 
            if ($user->uid == 1) {
            ?>
                <a class="export_dt btn btn-outline-success" name="duplicate" href="#" title="<?= getLabel('_DUPLICATE_MENU_EXPLAIN') ?>"><?= getLabel('_DUPLICATE_MENU') ?></a>
            <?php 
            }
            ?>
            <a class="btn btn-outline-primary" href="#" id="serialize"><?= getLabel('_SAVE') ?></a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <ol id="menu-tree" class="sortable">
                <?= printMenuTree($lang, $admincp->controller->getMenuTree($lang)); ?>
            </ol>
        </div>
    </div>
    <?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>
    <script type="text/javascript" src="js/nestedSortable/jquery.nestedsortable.js"></script>
    <script type="text/javascript">
        $('a.delete').on('click', function() {
            $('#delete-button').attr('data-id', $(this).attr('data-id'));
            $('#delete-dialog').modal('toggle');
        });

        // da verificare se è possibile convertirla in funzione generica
        $('#delete-button').on('click', function() {

            var id = $(this).attr('data-id');
            $.ajax({
                type: 'post',
                url: 'controller/controller.php',
                data: 'realcontroller=<?= $admincp->do ?>&action=delete&id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#list_' + id).remove();
                    showResponse(data);
                    $("#delete-dialog").modal('toggle');
                }
            });
        });

        function loadContent() {
            $('.content').addClass('hidden');
            var option = $('#fk_cnt_content_id option:selected').val();
            if (option === 'page')
                $('#content-selector').removeClass('hidden');
            if (option === 'web')
                $('#content-link').removeClass('hidden');
        }

        $(document).ready(function() {
            //setto in sessione l'id del menù clikkato
            $('a[name^="duplicate"]').on('click', function() {
                //e.preventDefault();
                mylang = $('#langSel option:selected').val();
                if (mylang === 'it') {
                    alert('<?= getLabel('_ALERT_DUPLICATE') ?>');
                    return false;
                }
                if (confirm('<?= getLabel('_DUPLICATE_LANG_CONFIRM') ?>')) 
                    ajaxCall('<?= $admincp->do ?>', 'duplicateMenu', null, [mylang], showResponse);
            });

            $('#langSel').on('change', function() {
                var nl = $('#langSel option:selected').val();
                window.location.href = 'index.php?do=menus&lang=' + nl;
            });

            $('#menu-tree').nestedSortable({
                forcePlaceholderSize: true,
                handle: 'div',
                helper: 'clone',
                listType: 'ol',
                items: 'li',
                //isTree: true,
                opacity: .6,
                placeholder: 'placeholder',
                tabSize: 25,
                tolerance: 'pointer',
                toleranceElement: '> div',
            });

            $('#serialize').on('click', function() {
                var serialized = $('#menu-tree').nestedSortable('serialize');
                $.ajax({
                    type: 'post',
                    url: "controller/controller.php",
                    data: "realcontroller=menus&action=sortMenuItems&" + serialized,
                    dataType: 'json',
                    success: function(msg) {
                        if (checkLogged(msg)) {
                            hideLoader();
                            showResponse(msg);
                        }
                    }
                });
            })

            $('#contenttype').on('change', function() {
                loadContent();
            });
        });
    </script>
<?php
}

function printMenuTree($lang, $menu)
{
    if (is_array($menu)) {
        foreach ($menu as $m) {
            $class = ($m['fk_cnt_content_id'] == 1 || $m['parent_id'] == 0) ? 'parent' : 'child';
            ?>
            <li <?= !$m['active'] ? "class='table-danger'" : "" ?>id="list_<?= $m['id'] ?>">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-10">
                        <img class="list-img" id="list-<?= $m['id'] ?>-img" src="<?= ADMINURL ?>images/icons/menus/<?= $class ?>.png" width="20" />
                        <a href="index.php?do=menus&action=edit&id=<?= $m['id'] ?>&lang=<?= $lang ?>" class="<?= $class ?>"><?= $m['name'] ?></a>
                    </div>
                    <div class="col-md-6 col-sm-6 col-2 text-right">
                        <?php createAction('js', 'delete', $m['id'], 'delete') ?>
                    </div>
                </div>
                <?php 
                if (isset($m['children'])) {
                ?>
                    <ol>
                        <?php printMenuTree($lang, $m['children']); ?>
                    </ol>
                <?php 
                }
                ?>
            </li>
        <?php
        }
    }
}
?>
