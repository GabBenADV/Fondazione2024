<?php
/**
 * AdminCP (Back-end) Users View
 */
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printEdit()
{
	global $admincp;
	$data = $admincp->controller->getUserInfo($_GET['id'], 'id');
	printForm(true, $data);
	formController('users', 'update');
}

function printAdd()
{
	printForm(false, null);
	formController('users', 'add');
}

function printForm($isUpdate,$row){
	global $db, $admincp, $user;
	?>
	<form id="admin_form" enctype="multipart/form-data" novalidate>

		<?php
		createInput('text', 'username', getLabel('_USERNAME'), true, $row['username']);
		createInput('password', 'password', getLabel('_PASSWORD'), !$isUpdate, null, null, $isUpdate ? "Lasciare vuoto per non modificare la password." : false);
		createInput('email', 'email', getLabel('_EMAIL'), true, $row['email']);
		createInput('text', 'fname', getLabel('_NAME'), true, $row['fname']);
		createInput('text', 'lname', getLabel('_SURNAME'), true, $row['lname']);
		createSwitch('active', getLabel('_STATUS'), 1,  $isUpdate ? $row['active'] : true );
		createSelect(false, 'userlevel', getLabel('_ROLE'), true, $admincp->controller->getUserLevel(true), $row['userlevel']);
		$accesses= $admincp->controller->getPermissionValues();
		$user_accesses= ($isUpdate) ? array_keys($admincp->controller->getPermissions($row['id'])) : null;
		?>
		<div class="form-group row" id="permission">
            <label for="access" class="col-md-2 col-form-label"><?= getLabel('_PERMISSION') . " " . required() ?></label>
			<div class="col-md-4">
				<select class="form-control" name="access[]" id="access" multiple="multiple" style="resize: vertical"?>
					<?php 
					foreach($accesses as $macro=>$subs) {
					?> 
						<optgroup class="tp-1" style="font-weight:bold; font-style:italic;" label="<?=$macro?>"></optgroup>
						<?php
						foreach($subs as $id=>$trans) {
						?> 
							<option style="padding-left:15px;" value="<?= $id ?>" <?= $isUpdate ?(in_array_r($id, $user_accesses) ? 'selected="selected"' :  ''): ''?>> <?= $trans ?></option> 
						<?php
						}
					}
					?>
				</select>
				<div id="access-json-alert" class="json-tooltip-container"></div>  
			</div>
		</div>
		<?php
		if($isUpdate) {
			createInput('text', 'created', getLabel('_DATE_REGISTER'), false, $row['created']);
			createInput('text', 'lastlogin', getLabel('_LAST_LOGIN'), false, $row['lastlogin']);
			createInput('text', 'lastip', getLabel('_LAST_IP'), false, $row['lastip']);
			?>
			<input name="user_id" type="hidden" value="<?php echo $row['id']?>" />
		<?php
		}
		?>
	</form>

	<script>
		$(document).ready(function() {
			var userlevel = <?= (isset($row['userlevel'])) ? $row['userlevel'] : '10' ?>;
			(userlevel < 10) ? $('#permission').show() : $('#permission').hide();

			$('#userlevel').on('change', function() {
				var res = $("#userlevel option:selected").val();
				(res < 10) ? $('#permission').show() : $('#permission').hide();
			});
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
	?>

	<table class="table table-hover table-sm table-bordered" id="table">
		<thead class="thead-dark">
			<tr>
				<th>#</th>
				<th><?= getLabel('_USERNAME') ?></th>
				<th><?= getLabel('_NAME') ?></th>
				<th><?= getLabel('_STATUS') ?></th>
				<th><?= getLabel('_ROLE') ?></th>
				<th  class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if(!empty($list)) {
				foreach($list as $l) {
				?>
					<tr id="row-<?= $l['id'] ?>">
						<td><?= $l['id'] ?></td>
						<td><?= $l['username'] ?></td>
						<td><?= $l['fname'] . " " . $l['lname'] ?></td>
						<td data-sort="<?= $l['active'] ?>" ><?= '<img class="icon-img" src="' . ADMINURL . '/images/icons/' . ($l['active']? 'check' : 'remove') . '.png" alt="' . getLabel('_REQUIRED_FIELD') . '" data-toggle="tooltip" title="' . getLabel('_REQUIRED_FIELD') . '" />' ?></td>
						<td data-sort="<?= $l['userlevel'] ?>">
							<?php 
							switch($l['userlevel']){
								case 10: //Utente Dio
									$img= 'god';
									$tooltip=getLabel('_GOD');
									break;
								case 9: //Amministratore
									$img= 'admin';
									$tooltip=getLabel('_ADMIN');
									break;
								case 8: //Superutente
									$img= 'superuser';
									$tooltip=getLabel('_SUPERUSER');
									break;
								case 7: //Utente
									$img= 'user';
									$tooltip=getLabel('_USER');
									break;
								case 'default': //Utente
									$img= 'user';
									$tooltip=getLabel('_USER');
									break;
							}
							?>
							<img class="icon-img" src=" <?= ADMINURL ?>/images/icons/user/<?= $img ?>.png" data-toggle='tooltip' title="<?= $tooltip ?>"/>
						</td >
						<td class="text-center">
							<?php
							if($l['id'] != 1 && intval($l['userlevel']) <= $_SESSION['userlevel']) { 
								createAction('internal', 'edit', $l['id'], 'edit', getLabel('_ACTION_EDIT'));
								createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE')); 
							} 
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
        
        $('#delete-button').on('click', function() {
			var id = $(this).attr('data-id');
			var deleteFunc = function(data) {
				deleteRow('table', '#row-'+id);
				showResponse(data);
				$("#delete-dialog").modal('toggle');
			}

			ajaxCall('<?= $admincp->do ?>', 'delete', null, [id], deleteFunc);
		});
	</script>
	<?php
	getDataTableScript('table', '0:asc',array(5));
}
?> 
