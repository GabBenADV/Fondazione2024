<?php
/**
 * AdminCP Front-end Users View
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printEdit()
{
	global $admincp;
	$data = $admincp->controller->getUserInfo($_GET['id'], 'id');

	printForm(true, $data);
	formController('feusers', 'update');
}

function printAdd()
{
	printForm(false, null);
	formController('feusers', 'add');
}

function printForm($isUpdate, $row)
{
	global $db, $admincp, $langs;
	?>

	<form id="admin_form" enctype="multipart/form-data" novalidate>
		<?php
		createInput('text', 'username', getLabel('_USERNAME'), true, $row['username']);
		// createInput('password', 'password', getLabel('_PASSWORD'), !$isUpdate, null, null, $isUpdate ? "Lasciare vuoto per non modificare la password." : false);
		createPswField('password', getLabel('_PASSWORD'), !$isUpdate, null, null, $isUpdate ? "Lasciare vuoto per non modificare la password." : false);
		createInput('email', 'email', getLabel('_EMAIL'), true, $row['email']);
		createInput('text', 'fname', getLabel('_NAME'), true, $row['fname']);
		createInput('text', 'lname', getLabel('_SURNAME'), true, $row['lname']);
		createSwitch('active', getLabel('_STATUS'), 1,  $isUpdate ? $row['active'] : true);
		createSelect(false, 'lang', getLabel('_LANG'), false, getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it'), $isUpdate ? $row['lang'] : "");
		
		if ($isUpdate) {
			createInput('text', 'created', getLabel('_DATE_REGISTER'), false, $row['created']);
			createInput('text', 'lastlogin', getLabel('_LAST_LOGIN'), false, $row['lastlogin']);
			createInput('text', 'lastip', getLabel('_LAST_IP'), false, $row['lastip']);
			?>
			<input name="user_id" type="hidden" value="<?php echo $row['id'] ?>" />
		<?php 
		} 
		?>
	</form>

	<script>
		$(document).ready(function() {
			$('#created').prop('disabled', true);
			$('#lastlogin').prop('disabled', true);
			$('#lastip').prop('disabled', true);
		});
	</script>
<?php
}

function printList()
{
	global $admincp;

	$list = $admincp->controller->getAll();

	// require(APP . "lib/mailer.class.php");
	// $mailer= new Mailer();
	// $mailer->quickMail(array(array('email' => "stefano.facchin@adverteaser.com")), "AO", "AO");
	// $mailer->quickMail(array(array('email' => "stefano.facchin@adverteaser.com")), "AO1", "AO1");
	// $mailer->quickMail(array(array('email' => "stefano.facchin@adverteaser.com")), "AO2", "AO2");
	?>

	<table class="table table-hover table-sm table-bordered" id="table">
		<thead class="thead-dark">
			<tr>
				<th>#</th>
				<th><?= getLabel('_USERNAME') ?></th>
				<th><?= getLabel('_NAME') ?></th>
				<th><?= getLabel('_STATUS') ?></th>
				<th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php
			if (!empty($list)) {
				foreach ($list as $l) { 
				?>
					<tr id="row-<?= $l['id'] ?>">
						<td><?= $l['id'] ?></td>
						<td><?= $l['username'] ?></td>
						<td><?= $l['fname'] . " " . $l['lname'] ?></td>
						<td data-sort="<?= $l['active'] ?>"><?= '<img class="icon-img" src="' . ADMINURL . '/images/icons/' . ($l['active'] ? 'check' : 'remove') . '.png" alt="' . getLabel('_REQUIRED_FIELD') . '" data-toggle="tooltip" title="' . getLabel('_REQUIRED_FIELD') . '" />' ?></td>
						<td class="text-center">
							<?php
							createAction('internal', 'edit', $l['id'], 'edit', getLabel('_ACTION_EDIT'));
							createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE'));
							?>
						</td>
					</tr>
				<?php
				}
			}
			?>
		</tbody>
	</table>

	<?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => 'Elimina')); ?>
	
	<script>
		$('a.delete').on('click', function() {
			$('#delete-button').attr('data-id', $(this).attr('data-id'));
			$('#delete-dialog').modal('toggle');
		});

		$('#delete-button').on('click',function() {
			var id = $(this).attr('data-id');

			var deleteFunc = function(data) {
				if (data.msg.search("error") === -1)
					deleteRow('table', '#row-' + id);
				showResponse(data);
				$("#delete-dialog").modal('toggle');
			}

			ajaxCall('<?= $admincp->do ?>', 'delete', null, [id], deleteFunc);
		});
	</script>

	<?php
	getDataTableScript('table', '0:asc', array(4));
}
?>
