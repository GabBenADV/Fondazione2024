<?php
//error_reporting(-1);
define('_VALID_PHP', true);
require_once('../../../includes/init.inc.php');

if (!$user->is_Admin())
    redirect_to('login.php');


define('UX_IMGC_W', 570);
define('UX_IMGC_H', 321);


// Ci portiamo in giro $res per tutto il codice
$res = array();
if(empty($_REQUEST['res']) || ($res = unserialize(base64_decode($_REQUEST['res']))) === FALSE)
{
    die("res: parameter missing");
}

$maxres = array('w' => 0, 'h' => 0);
foreach($res as $r)
{
    if($r['w'] > $maxres['w'] || $r['h'] > $maxres['h'])
    {
        $maxres = $r;
    }
}

function splitImagePath($imagePath)
{
    return Array(
        'dir' => substr($imagePath, 0, strrpos($imagePath, '/')),
        'name' => substr($imagePath, strrpos($imagePath, '/') +1, strrpos($imagePath, '.') - strrpos($imagePath, '/') -1),
        'exts' => substr($imagePath, strrpos($imagePath, '.'))
    );
}

function getCropSelectionFile($imagePath)
{
    $img = splitImagePath($imagePath);

    return UPLOADPATH . $img['dir'] .'/'. $img['name'] .'.txt';
}

function getOriginalImageUrl($imagePath)
{
    $img = splitImagePath($imagePath);

    return UPLOADURL . $img['dir'] .'/'. $img['name'] .'-bak'. $img['exts'];
}

function saveOriginalImage($imagePath)
{
    $img = splitImagePath($imagePath);

    $original_image = UPLOADPATH . $img['dir'] .'/'. $img['name'] .'-bak'. $img['exts'];

    if(!file_exists($original_image))
    {
        copy(UPLOADPATH . $imagePath, $original_image);
    }

    return $original_image;
}

// Croppiamo!
if (isset($_POST['file']) && $_POST['file']!="" &&
    isset($_POST['x']) && $_POST['x']!="" &&
    isset($_POST['y']) && $_POST['y']!="" &&
    isset($_POST['w']) && $_POST['w']!="" &&
    isset($_POST['h']) && $_POST['h']!="" &&
    isset($_POST['dimh']) && $_POST['dimh']!="" &&
    isset($_POST['dimw']) && $_POST['dimw']!="")
{
    // Imposta la dimensione dell'immagine croppata.
    if ($_POST['dimw'] == 0 && $_POST['dimh'] == 0)
    {
        // Non ci sono vincoli: l'immagine croppata ha le stesse dimensioni della selezione.
        $targ_w = $_POST['w'];
        $targ_h = $_POST['h'];
    } else {
        // L'immagine croppata è vincolata alle seguenti dimensioni.
        /*$targ_w = $_POST['dimw'];
        $targ_h = $_POST['dimh'];*/

    	/*if($_POST['w']>$_POST['h']){

    		$targ_w = $_POST['dimw'];
    		$targ_h = $_POST['h']*$_POST['dimh'] / $_POST['w'];
    	}*/
    	/*else{
    		$targ_w = $_POST['w']*$_POST['dimw'] / $_POST['h'];
    		$targ_h = $_POST['dimh'];

    	}*/

        $targ_w = $_POST['w']*$_POST['dimw'] / $_POST['h'];
        $targ_h = $_POST['dimh'];

    }

    $jpeg_quality = 100;

    // Verifico di aver copiato l'immagine di originale.
    $original_image = saveOriginalImage($_POST['file']);

    // Ottengo le informazioni dell'immagine originale per calcolare le proporzioni.
    list($width, $height, $type, $attr) = getimagesize($original_image);
    echo "\n\nLarghezza: $width px, Altezza $height px.\n\n";
    if($width > UX_IMGC_W || $height > UX_IMGC_H)
    {
        $scale = max($width / UX_IMGC_W, $height / UX_IMGC_H);
    } else {
        $scale = 1;
    }
    echo "\nScala: $scale\n\n";

    // Salvo le informazioni della selezione.
    $crop_selection = array(
        'x' => $_POST['x']
        ,'y' => $_POST['y']
        ,'w' => $_POST['w']
        ,'h' => $_POST['h']
    );

    file_put_contents(getCropSelectionFile($_POST['file']), json_encode($crop_selection));

    // Aggiusto la scala.
    $crop = array(
         'x' => $crop_selection['x'] * $scale
        ,'y' => $crop_selection['y'] * $scale
        ,'w' => $crop_selection['w'] * $scale
        ,'h' => $crop_selection['h'] * $scale
    );

    $targ_w *= $scale;
    $targ_h *= $scale;

    // Arrotondamenti in difetto per l'immagine croppata
    $targ_w = min(UX_IMGC_W, round($targ_w));
    $targ_h = min(UX_IMGC_H, round($targ_h));


    echo "x: {$crop['x']} y: {$crop['y']} w: {$crop['w']} h: {$crop['h']} targ_w: {$targ_w} targ_h: {$targ_h} scale: {$scale} width: {$width} height: {$height}";

    // Predipongo le immagini ed eseguo il ritaglio.
    $img_r = imagecreatefromjpeg($original_image);
    $dst_r = imagecreatetruecolor($targ_w, $targ_h);

    imagecopyresampled($dst_r, $img_r, 0, 0, $crop['x'], $crop['y'], $targ_w, $targ_h, $crop['w'], $crop['h']);
    imagejpeg($dst_r, UPLOADPATH . $_POST['file'], $jpeg_quality);

    // Per vedere l'immagine croppata togliere i commenti
    //header('Content-type: image/jpeg');
    //imagejpeg($dst_r, null, $jpeg_quality);

    exit;
}

// Carichiamo la UI.
if(!empty($_GET['img']) && preg_match("/([a-z]|[0-9]|\\/)+.jpg/is", $_GET['img']) && file_exists(UPLOADPATH . $_GET['img']))
{
    $html_safe['img'] = $_GET['img'];

    // Copio l'immagine originale come backup se non esiste.
    $original_image = saveOriginalImage($html_safe['img']);

    // Ottengo le informazioni dell'immagine originale per calcolare le proporzioni.
    list($width, $height, $type, $attr) = getimagesize($original_image);
    if($width > UX_IMGC_W || $height > UX_IMGC_H)
    {
        $scale = max($width / UX_IMGC_W, $height / UX_IMGC_H);
    } else {
        $scale = 1;
    }

    $scale = number_format($scale, 10, '.', '');
?>
    <!DOCTYPE HTML>
    <html>
    <head>
        <script type="text/javascript" src="<?= ADMINURL ?>plugin/imgcrop/js/jquery.Jcrop.js"></script>
        <link rel="stylesheet" type="text/css" href="<?= ADMINURL ?>plugin/imgcrop/css/jquery.Jcrop.css">

        <script type="text/javascript">
            var jcrop_api;
            $(function() {
                var boundx,
                boundy,

            	// Grab some information about the preview pane
                $preview = $('#preview-pane'),
                $pcnt = $('#preview-pane .preview-container'),
                $pimg = $('#preview-pane .preview-container img'),

                xsize = $pcnt.width(),
                ysize = $pcnt.height();


                $('#cropbox').Jcrop({

                    onSelect: updatePreview
                    , onChange: updatePreview
                    //, aspectRatio: <?= number_format($maxres['w'], 10, '.', '') ?> / <?= number_format($maxres['h'], 10, '.', '') ?>
                    //, aspectRatio: '<?= (!isset($crop_selection) || $crop_selection['w']>$crop_selection['h']) ? '16/9' : '9/16' ?>'
                    //, minSize: [ <?= $maxres['w'] / $scale ?>, <?= $maxres['h'] / $scale ?> ]
                    , minSize: [0,0]
                    <?php

                        if(file_exists(getCropSelectionFile($html_safe['img'])))
                        {
                            $crop_selection = json_decode(file_get_contents(getCropSelectionFile($html_safe['img'])), true);

                            ?>
                            , allowSelect: false
                            , setSelect: [ <?= $crop_selection['x'] ?>, <?= $crop_selection['y'] ?>, <?= $crop_selection['x'] + $crop_selection['w'] ?>, <?= $crop_selection['y'] + $crop_selection['h'] ?> ]

                            <?php if($crop_selection['w']/$crop_selection['h']==16/9 || $crop_selection['w']/$crop_selection['h']==9/16) { ?>

                                , aspectRatio: <?= (!isset($crop_selection) || $crop_selection['w']>$crop_selection['h']) ? '16/9' : '9/16' ?>

                            <?php } ?>

                            <?php
                        }

                        else { ?>

                        <?php }
                    ?>
                }, function() {
                    // Use the API to get the real image size
                    var bounds = this.getBounds();
                    boundx = bounds[0];
                    boundy = bounds[1];
                    // Store the API in the jcrop_api variable
                    jcrop_api = this;

                    // Move the preview into the jcrop container for css positioning
                    $preview.appendTo(jcrop_api.ui.holder);
                    param = {
                            x: <?= isset($crop_selection['x']) ? $crop_selection['x'] : 0 ?>,
                            y: <?= isset($crop_selection['y']) ? $crop_selection['y'] : 0 ?>,
                            w: <?= isset($crop_selection['w']) ? $crop_selection['w'] : 0 ?>,
                            h: <?= isset($crop_selection['h']) ? $crop_selection['h'] : 0 ?>,
                    };
                    updatePreview(param);

                    if(param.w/param.h==16/9 || param.w/param.h==9/16){

                    	$('#ratiof').prop('checked', false);

                        if(param.w >= param.h)
                            $('#ratioh').prop('checked', true);
	                    else
	                        $('#ratiov').prop('checked', true);
                    }
                    else
                    	$('#ratiof').prop('checked', true);
                });

                function updatePreview(c)
                {
                	updateCoords(c);
                    if (parseInt(c.w) > 0)
                    {
                        xsize = $('#preview-pane .preview-container').width();
                        ysize = $('#preview-pane .preview-container').height();

                        var rx = (xsize * <?= $scale ?>) / (c.w * <?= $scale ?>);
                        var ry = (ysize * <?= $scale ?>) / (c.h * <?= $scale ?>);

                        $pimg.css({
                            width: Math.round(rx * boundx) + 'px',
                            height: Math.round(ry * boundy) + 'px',
                            marginLeft: '-' + Math.round(rx * c.x) + 'px',
                            marginTop: '-' + Math.round(ry * c.y) + 'px'
                        });
                    }
                };
            });

            function updateCoords(c)
            {
                $('#x').val(c.x);
                $('#y').val(c.y);
                $('#w').val(c.w);
                $('#h').val(c.h);
            };

            function checkCoords()
            {
                if (parseInt($('#w').val()))
                {
                    $.ajax({
                        type: 'POST',
                        url: '<?= $_SERVER['PHP_SELF'] ?>',
                        data: $('#cropform').serialize(),
                        success: $('#output').fadeIn().text('Ritaglio effettuato.').delay(2500).fadeOut()
                    });
                }

                return false;
            };

            $('input[name="ratio"]').click(function(){

                var ratio = $('input[name="ratio"]:checked').val();
                if(ratio=='f')
                    jcrop_api.setOptions({aspectRatio: 0});
                if(ratio=='v')
                    jcrop_api.setOptions({aspectRatio: 9/16});
                if(ratio=='h')
                	jcrop_api.setOptions({aspectRatio: 16/9});

            });

        </script>
        <style type="text/css">
            /* FIX: evita che "all.css" dell'admincp interferisca sul tratteggiato della selezione. */
            .top, .bottom {
                padding: 0;
                border: 0;
            }

            /* Disabilita lo scrolling solo nell'area di lavoro */
            #working-area {
                -webkit-overflow-scrolling: touch;
            }

            #crop-area {
                margin-left: 20px;
            }

            #preview-pane {
                display: block;
                position: absolute;
                z-index: 2000;
                left: <?= UX_IMGC_W+10 ?>px;
                padding: 6px;
                border: 1px rgba(0,0,0,.4) solid;
                box-shadow: 0px 1px 5px 2px rgba(0, 0, 0, 0.2);
                border-radius: 6px;
                margin-right: 10px;
            }

            #preview-pane .preview-container {
                width: 250px;
                height: 141px;
                overflow: hidden;
            }
        </style>
    </head>
    <body>

        <form action="#" method="post" id="cropform" onsubmit="return checkCoords();">
            <input type="hidden" id="x" name="x">
            <input type="hidden" id="y" name="y">
            <input type="hidden" id="w" name="w">
            <input type="hidden" id="h" name="h">
            <input type="hidden" name="dimh" value="<?= isset($_GET['dimh']) && is_numeric($_GET['dimh']) && $_GET['dimh']>0 ? intval($_GET['dimh']) : '250' ?>">
            <input type="hidden" name="dimw" value="<?= isset($_GET['dimw']) && is_numeric($_GET['dimw']) && $_GET['dimw']>0 ? intval($_GET['dimw']) : '250' ?>">
            <input type="hidden" name="file" value="<?= $html_safe['img'] ?>">
            <input type="hidden" name="res" value="<?= base64_encode(serialize($res)) ?>">
            <div style="float: right; margin-right: 10px;">
                <input type="submit" value="Ritaglia" class="btn btn_d" id="cropformSubmit">
            </div>
            <div>Selezionare la porzione di immagine da ritagliare.</div>
            <div>È <strong>consigliabile ritagliare l'immagine</strong> per accertarsi che sia delle proporzioni corrette.</div>
            <div>

                <?php global $checked; ?>
                <input type="radio" name="ratio" value="f" id="ratiof" checked="true" /> Libera
                <input type="radio" name="ratio" value="h" id="ratioh" /> Orizzontale
                <input type="radio" name="ratio" value="v" id="ratiov" /> Verticale
            </div>
            <div id="output">&nbsp;</div>
        </form>
        <div class="cf sepH_b"></div>

        <div id="working-area">
            <div id="preview-pane">
                <div class="preview-container">
                    <img src="<?= getOriginalImageUrl($html_safe['img']) ?>" class="jcrop-preview" alt="Anteprima" />
                </div>
            </div>

            <div id="crop-area" style="width: <?= UX_IMGC_W ?>px; height: <?= UX_IMGC_H ?>px;">
                <img src="<?= getOriginalImageUrl($html_safe['img']) ?>" id="cropbox" style="max-width:100%; max-height:100%;" >
            </div>
        </div>
    </body>
    </html>
<?php
    }
?>
