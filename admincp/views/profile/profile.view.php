<?php
/**
 * Users
 */
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printEdit(){

	global $admincp, $user;
	$data = $admincp->controller->getUserInfo($user->uid, 'id');

	printForm(true, $data);
	formController('users', 'updateProfile');
}

function printForm($isUpdate,$row){
	global $admincp, $db;
?>

	<form id="admin_form" enctype="multipart/form-data" novalidate>

		<?php
			createInput('text', 'username', getLabel('_USERNAME'), true, $row['username']);
			createInput('password', 'password', getLabel('_PASSWORD'), !$isUpdate, null, null, $isUpdate ? getLabel('_PASSWORD_CLEAN') : false);
			createInput('email', 'email', getLabel('_EMAIL'), true, $row['email']);
			createInput('text', 'fname', getLabel('_NAME'), true, $row['fname']);
			createInput('text', 'lname', getLabel('_SURNAME'), true, $row['lname']);
			
		?>

	</form>

<?php
}


?> 
