<?php
/**
 * AdminCP Locks View
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printList()
{
	global $admincp, $user;
	$list = $admincp->controller->getAll();
	?>

	<table class="table table-hover table-sm table-bordered" id="table">
		<thead class="thead-dark">
			<tr>
				<th>Tabella</th>
				<th>Record</th>
				<th>Utente</th>
				<th>Azioni</th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if(is_array($list)) {
				foreach($list as $l) {
					?>
					<tr id="row-<?= $l['id'] ?>">
						<td><?= $l['fk_table_id']?></td>
						<td><?= $l['fk_record_id'] ?></td>
						<td>
							<?php 
							$user_info= $user->getUserInfo($l['fk_user_id'], 'id');
							echo $user_info['fname']. " " .  $user_info['lname']
							?>
						</td>
						<td>                        
							<?php createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE')); ?>
						</td>
					</tr>
				<?php
				}
			}
			?>
		</tbody>
	</table>

	<?php createDialog('delete-dialog', 'Elimina Blocco', 'Sei sicuro di voler eliminare il blocco?', array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

	<script>
		$(document).ready(function(){
			$('a.delete').on('click', function() {
				$('#delete-button').attr('data-id', $(this).attr('data-id'));
				$('#delete-dialog').modal('toggle');
			});
        
			$('#delete-button').on('click', function() {
				var id = $(this).attr('data-id');
				var deleteFunc = function(data){
					deleteRow('table', '#row-'+id);
					showResponse(data);
					$("#delete-dialog").modal('toggle');
				}

				ajaxCall('<?= $admincp->do ?>', 'delete', null, [id], deleteFunc);
			});
		});
	</script>

	<?php
	getDataTableScript('table', '0:desc', array(3)); 
}
?>
