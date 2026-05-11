<?php
/**
 * File Manager
 */
define('_VALID_PHP', true);

require_once('../includes/init.inc.php');

if (!$user->is_Admin())
	redirect_to('login.php');

if(!$user->getAcl('fm')): print $core->msgAlert(_CG_ONLYADMIN, false); return; endif;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">

<title><?php echo $core->site_name; ?> - Filemanager</title>

<!-- CSS: implied media=all -->
<link rel="stylesheet" href="css/all.css" type="text/css" />
<!--[if IE 7]><link rel="stylesheet" type="text/css" href="css/ie.css" media="screen" /><![endif]-->
<!-- end CSS-->

<!--<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.0/jquery.min.js"></script>-->
<!--<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/jquery-ui.min.js"></script>-->
<script type="text/javascript" src="js/jquery-1.7.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.8.9.min.js"></script>
<script type="text/javascript" src="js/elfinder/js/elfinder.min.js"></script>
<script type="text/javascript" src="js/tinymce/tiny_mce_popup.js"></script>
</head>
<body class="nobg">
	<div id="finder"></div>
   	<script type="text/javascript">
		$(document).ready(function() {
			$('#finder').elfinder({
				url : 'controller/fmcontroller.php',
				lang : '<?php echo $core->language; ?>',
				places: '<?php echo _FM_FAVORITES; ?>',
				toolbar : [
					['back', 'reload'],
					['open', 'mkdir', 'upload'],
					['copy', 'paste', 'rename', 'rm'],
					['info', 'quicklook', 'resize'],
					['list','icons']
				],
				editorCallback : function(url) {
					var win = tinyMCEPopup.getWindowArg("window");
				    win.document.getElementById(tinyMCEPopup.getWindowArg("input")).value = url;

				 	// are we an image browser?

					if (typeof (win.ImageDialog) != 'undefined') {
						// update image dimensions
						if (win.ImageDialog.getImageData) {
							win.ImageDialog.getImageData();
						}
						// update preview if necessary
						if (win.ImageDialog.showPreviewImage) {
							win.ImageDialog.showPreviewImage(URL);
						}
					}

					tinyMCEPopup.close();
				}
			});
		});
	</script>
</body>
</html>