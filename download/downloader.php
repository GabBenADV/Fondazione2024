<?php
define("_VALID_PHP", true);
require_once('../includes/init.inc.php');
require_once(APP.'lib/docs.class.php');

global $appsec;
if(!empty($_GET['id'])){
	$doc = new Docs(intval($_GET['id']));

	$version = isset($_GET['version']) ? intval($_GET['version']) : false;
	$doc->download($version);
	$appsec->writeFrontend('download', 'docs', intval($_GET['id']));
}

if(isset($_GET['qr'])){

	$file_path = UPLOADPATH .'qr/qr.png';

	echo $file_path;

	if(file_exists($file_path))
	{
		header("Pragma: public");
		header("Expires: 0");
		header("Pragma: no-cache");
		header("Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0");

		if(!isset($_GET['notdispose']))
		{
			header("Content-disposition: attachment; filename=\"qr.png\"");		// Forza il download del file specificando un nome
		}

		header("Content-Type: $file[type]");
		header("Content-Transfer-Encoding: binary");
		header('Content-Length: '. filesize($file_path));
		ob_clean();
		flush();
		ob_end_flush();
		@readfile($file_path);


	} else {
		redirect_to(getPageUrl(2));
	}

}

exit(0);

?>