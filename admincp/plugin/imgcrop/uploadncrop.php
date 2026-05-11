<?php
//error_reporting(-1);
define('_VALID_PHP', true);
require_once('../../../includes/init.inc.php');

if (!$user->is_Admin())
    redirect_to('login.php');

global $db;

// Carico una nuova immagine
if(isset($_POST['mode']))
{
    //var_dump($_POST);

    if($_POST['mode']=="newimage")
    {
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '')
        {
        	$info = getimagesize($_FILES['image']['tmp_name']);
        	$w = $info[0];
        	//$h = $info[1];
        	//if($w>$h) $w = 250;
        	//else $h = 250;
            $h = 250;
            $upload = $core->uploadFile('featured', 'image', true, $w, $h);
            echo "featured/{$upload['fakeName']}";
            exit();
        }
    }

    if($_POST['mode']=='delete' && !empty($_POST['img']))
    {


        // Elimino i files fisici
        $basepath = UPLOADPATH . dirname($_POST['img']) .'/'. basename($_POST['img']);
        $suffixes = array('.jpg', '-bak.jpg', '.txt');
        foreach($suffixes as $suffix)
        {
            if(file_exists($basepath . $suffix))
            {
                unlink($basepath . $suffix);
            }
        }

        // Se passo anche l'ID, ripulisco la tabella
        if(!empty($_POST['id']))
        {
            $id = intval($_POST['id']);
            $db->update('news', array('image' => ''), "id={$id}");
        }
    }

    echo "0";
    die();
}

$res = array();
if(empty($_GET['res']) || ($res = unserialize(base64_decode($_GET['res']))) === FALSE)
{
    die("res: parameter missing");
}




/*
 *
 * Carichiamo la UI per il crop.
 *
 */
?>
<form id="newimageForm" enctype="multipart/form-data" action="<?= $_SERVER['PHP_SELF'] ?>">
    <input type="hidden" name="mode" value="newimage">
    <input type="hidden" name="res" value="<?= base64_encode(serialize($res)) ?>">

    <label>Carica una nuova immagine: </label>
    <input type="file" name="image" id="file_data" capture="camera" accept="image/*">
    <button type="submit" class="btn btn_d">Carica</button>
	<label id="alert_error"></label>

</form>
<script>
$(function() {
    $('#newimageForm').on('submit', (function(e) {
        e.preventDefault();
		
		var filename = $("#file_data").val();
        var extension = filename.replace(/^.*\./, '');
        extension=  (extension == filename) ? '' : extension = extension.toLowerCase();
        if(extension!="jpg" && extension!="jpeg"){
            $("#alert_error").html("<p style='color: #FF0000; margin-bottom: 0px'><b>Inserire solo jpg</b></p>");
            return false;
        }else
        $("#alert_error").html("");
        var formData = new FormData(this);

        $('#imgcropdiv').text('');
        $('#imgcroploading').show();

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
            	$('#imgcroploading').hide();
                loadImgcropdiv(data);
            },
            error: function(data) {
                console.log("error: "+ data);
            }
        });
    }));

    function loadImgcropdiv(imgurl)
    {
        $.ajax({
            url: "plugin/imgcrop/imgcrop.php",
            data: {
                img: imgurl,
                res: "<?= base64_encode(serialize($res)) ?>"
            }
        }).done(function(html) {
            $('#imgcropdiv').html(html);
            $('#image').val(imgurl);
            $('#preview-msg').hide();
            $('#preview').show();
            d = new Date();
            $('#preview').attr('src', '<?= UPLOADURL ?>' + $('#image').val() + "?"+ d.getTime());
            $('#crop').text('Modifica immagine');
            $('#imagedel').show();
        });
    }

    <?php
    if(!empty($_GET['img']) && preg_match("/([a-z]|[0-9]|\\/)+.jpg/is", $_GET['img']) && file_exists(UPLOADPATH . $_GET['img']))
    {
        ?>
        loadImgcropdiv("<?= $_GET['img'] ?>");
        <?php
    }
    ?>

});
</script>
<hr>
<div id="imgcroploading" style="display: none; text-align: center">
    <img style="margin-top: 74px;" src="<?= ADMINURL ?>images/loader2.gif">
    <p style="font-style: italic; font-size: 25px; color: #C3C3C3; margin-top: 40px;">Attendere prego...</p>
</div>
<div id="imgcropdiv"></div>
