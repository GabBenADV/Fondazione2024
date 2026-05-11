<?php
/**
 * AdminCP Functions View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

/**
 * Richiama la parte informativa della view
 */
function showInfo($string = '', $required = 'false')
{
    $text = $string;
    if ($required === 'true')
        $text .=  getLabel('_REQ') . " " . required() . " " . getLabel('_REQUIRED_FIELD');
    elseif ($string === '')
        return;
    ?>
    <div>
        <div>
            <div class="alert alert-light alert-dismissible fade show" role="alert">
                <i class="fa fa-info-circle"></i>
                <?= $text ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="<?= getLabel('_CLOSE') ?>">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>
    <?php
}

function showSubtitle($title = '', $buttons = array())
{ 
    global $admincp;
    ?>
    <div class="row sticky-top" id="view-second-line">
        <div class="col-md-6 col-xs-4 align-middle" id="view-subtitle">
            <h4 style="display:inline;"><?= $title ?></h4>
        </div>
        <div class="col-md-6 col-xs-8" id="view-top-buttons">
            <?php
            // if (!empty($buttons)) {
            //     $checkbtn = getIndexedArray($buttons, null, 'type');
            //     if (in_array('form', $checkbtn)) {
            //         foreach ($checkbtn as $id => $val) {
            //             if ($val != 'form') {
            //                 getButton($buttons[$id]);
            //                 unset($buttons[$id]);
            //             }
            //         }
            //     }
            // }
            if (!empty($buttons))
                foreach ($buttons as $b)
                    getButton($b);
            ?>
        </div>
    </div>
    <script>
        window.onscroll = function() {
            customSticky()
        };

        // get the header
        var header = $("#view-second-line");

        // get the offset position of the navbar
        var sticky = header.offset().top;

        // add the sticky class to the header when you reach its scroll position. Remove "sticky" when you leave the scroll position
        function customSticky() {
            if (window.pageYOffset > sticky) {
                header.css('padding', '5px 0px').css('border-bottom', '1px solid #000');
            } else {
                header.css('padding', '').css('border-bottom', 'none');
            }
        }
    </script>
    <?php
}

function required()
{
    return '<img class="icon-img d-inline-block" src="' . ADMINURL . 'images/icons/general/required.png" alt="' . getLabel('_REQUIRED_FIELD') . '" data-toggle="tooltip" title="' . getLabel('_REQUIRED_FIELD') . '" />';
}

function tooltip($text)
{
    return '<img class="icon-img d-inline-block" src="' . ADMINURL . 'images/icons/general/question.png" alt="Tip" data-toggle="tooltip" title="' . $text . '" />';
}

function createDialog($id = null, $title = '', $body = '', $action = array())
{ 
    ?>
    <div class="modal fade" tabindex="-1" role="dialog" id="<?= $id ?>">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $title ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Chiudi">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?= $body ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" id="<?= $action['action'] ?>-button" data-id=""><?= $action['label'] ?></button>
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal"><?= getLabel('_CLOSE') ?></button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function getButton($b)
{
    global $admincp;
    $class = $b['class'];

    switch ($b['type']) {
        case 'internal':
            $link = isset($b['action']) ? 'index.php?do=' . $admincp->do . '&action=' . $b['action'] : 'index.php?do=' . $admincp->do;
            if (isset($_GET['module']))
                $link .= "&module={$_GET['module']}";
            break;
        case 'external':
            $link = $b['link'];
            break;
        case 'function':
            if (isset($b['action']))
                $link = "controller/controller.php?realcontroller=" . (isset($b['classname']) ? $b['classname'] : $admincp->do) . "&action={$b['action']}";
            break;
        case 'form':
            $link = 'javascript:void(0);';
            $class .= ' form-submit';
            break;
        default:
            break;
    }

    if (!is_null($b['params'])) {
        $params = explode('|', $b['params']);
        foreach ($params as $p)
            if (isset($_GET[$p]))
                $link .= "&{$p}={$_GET[$p]}";
    }

    ?>
    <a href="<?= $link ?>" style="display:inline;" class="btn btn-outline-<?= $class ?>"><?= $b['label'] ?></a>
    <?php 
}
?>
