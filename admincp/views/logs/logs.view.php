<?php
/**
 * AdminCP Logs View
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');
 
function printList()
{
	global $admincp;
	$list = $admincp->controller->getAll();
	?>

	<table class="table table-hover table-sm table-bordered" id="table">
		<thead class="thead-dark">
			<tr>
				<th><?= getLabel('_DATA') ?></th>
				<th><?= getLabel('_USER') ?></th>
				<th class="text-center">IP</th>
				<th><?= getLabel('_TYPE') ?></th>
				<th><?= getLabel('_MESSAGE') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if(is_array($list)) {
				foreach($list as $l) {
				?>
					<tr id="row-<?= $l['id'] ?>">
						<td><?= $l['created'] ?></td>
						<td><?= $l['user_id'] ?></td>
						<td class="text-center"><?= $l['ip'] ?></td>
						<td><?= $l['type'] ?></td>
						<td><?= $l['message'] ?></td>
					</tr>
				<?php
				}
			}
			?>
		</tbody>
	</table>

	<script>
		$(document).ready(function() {
			$(".empty_table").on('click', function(e) {
				e.preventDefault();
				ajaxCall('security', 'delete', null, [], showResponse);
			});
		});
	</script>
	<?php
	getDataTableScript('table', '0:desc');
}
?>