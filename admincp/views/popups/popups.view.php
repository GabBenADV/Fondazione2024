<?php
/**
 * AdminCP Popups View
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printEdit()
{
	global $admincp;

	$data = $admincp->controller->getData($_GET['id']);

	printForm(true, $data);
	formController('popups', 'update');
}

function printAdd()
{
	printForm(false, null);
    formController('popups', 'add');
}

function printForm($isUpdate, $data)
{
	global $admincp, $langs;
	?>

	<form method="post" id="admin_form" enctype="multipart/form-data" novalidate>

	<?php 
	if($isUpdate) { 
	?>
        <input type="hidden" name="id" value="<?= $data['id'] ?>" />
    <?php 
	} 
	?>
	<?php
	createInput('text', 'title', getLabel('_TITLE'), true, $data['title']);

	$langList= getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
	createSelect(false, 'lang', getLabel('_LANGS'), true, $langList, isset($data['lang']) ? $data['lang']: $langs->frontend_lang);
	
	createSwitch("active", getLabel('_ACTIVE'), 1, $data['active']);
	
	$date_published = $isUpdate ? (is_null($data['date_published']) ? '' : convertDate($data['date_published'])) : date('d/m/Y');
	createInput('text', 'date_published', getLabel('_DATE_PUBLISH'), false, $date_published, 'datepicker');

	$date_expire = $isUpdate ? (is_null($data['date_expire']) ? '' : convertDate($data['date_expire'])) : '';
	createInput('text', 'date_expire', getLabel('_DATE_EXPIRE'), false, $date_expire, 'datepicker');

	createInput('text', 'link', 'Link', false, $data['link']);

	$typesList= $admincp->controller->getTypes();
	createSelect(false, 'fk_type_id', getLabel('_TYPE'), true, $typesList, isset($data['fk_type_id']) ? $data['fk_type_id']: '1');

	createTextarea('body', getLabel('_TEXT'), false, $data['body']); 

	createCropImage('image', getLabel('_FORM_IMG'), 500, 500, 'popups', $data['image']);
	?>
	</form>

	<script>
		function changeType() {
			var val= $('#fk_type_id').val();
			
			switch(val){
				case '1':
					$("#div-body").removeClass('hidden');
					$("#div-image").addClass('hidden');
					break;
				case '2':
					$("#div-body").addClass('hidden');
					$("#div-image").removeClass('hidden');
					break;
			}
		}

        $("#fk_type_id").on('change',function(){
            changeType()
        });

		$(function(){
			changeType();
		});
    </script>
	<?php
}

function printList()
{
	global $admincp, $langs, $frontend;
	$lang= isset($_GET['filter']) ? $_GET['filter'] : $admincp->admincp_language;
	$list = $admincp->controller->getAll($lang);

	createSelect(false, "orders-filter", "Filtra per", false, getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it'), $lang, false);
	?>

	<table class="table table-hover table-sm table-bordered" id="table">
		<thead class="thead-dark">
			<tr>
				<th><?= getLabel('_TITLE') ?></th>
				<th><?= getLabel('_LANG') ?></th>
				<th><?= getLabel('_TYPE') ?></th>
				<th><?= getLabel('_VIEWS') ?></th>
				<th><?= getLabel('_POP_LINK') ?></th>
				<th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if(is_array($list)) {
				foreach($list as $l) {
            ?>
					<tr id="row-<?= $l['id'] ?>">
						<td><?= $l['title']?></td>
						<td><?= $l['lang']?></td>
						<td><?= getLabel($l['type']) ?></td>
						<td><?= $l['visualization'] ?></td>
						<td>
							<?php
								$link= getIndexedArray($admincp->controller->getLinks($l['id']), null, 'title');
								echo implode(', ', $link);
							?>
						</td>
						<td class="text-center" >
							<?php
							createAction('internal', 'edit', $l['id'], 'edit', getLabel('_ACTION_EDIT'));
							createAction('internal', 'link', $l['id'], 'link', getLabel('_POP_LINK_ACTION'));
							createAction('js', 'delete', $l['id'], 'trash', getLabel('_ACTION_DELETE'));
							?>
						</td>
					</tr>
				<?php 
				} 
				unset($l);
			}
			?>
		</tbody>
	</table>

	<?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

	<script>
		$("#orders-filter").on('change', function() {
			var sel = $(this).val();
			location.replace('index.php?do=<?= $admincp->do ?>&filter='+sel);
		});

		$(document).ready(function() {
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
		});
	</script>

	<?php getDataTableScript('table', '0:desc', array(6));
}

function printLink()
{
	global $admincp;
	?>

	<div class="popup_link" >
		<h6><?= getLabel('_POP_LINK') ?></h6>
		<ul style="list-style-type: none;">
		<?php 
		$links = $admincp->controller->getLinks($_GET['id']);
		if(is_array($links)) {
			foreach($links as $l) {
			?>
				<li id="list-<?= $l['id'] ?>" class='row mb-3 p-3 bg-light rounded shadow'>
					<div class="col-md-1 mb-3 text-center my-auto">
						<?php createAction('js', 'delete', $l['id'], 'delete'); ?>
					</div>
					<div class="col-md-3 text-center my-auto"> 
						<p class='my-auto'><?= $l['title']?></p>
					</div>
				</li>
			<?php 
			} 
		}
		?>
		</ul>
	</div>
	<?php 
	createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE')));

	$pages = $admincp->controller->getPages($_GET['id']);
	$body = '<div class="form-group md-4"><label for="page_id" class="col-form-label ml-3">' . getLabel('_PAGE') .'</label><select class="form-control ml-3" name="page_id" id="page_id">';
	foreach($pages as $value => $text) 
		$body.= "<option value='$value'>$text</option>";
	$body.="</select></div>";

	createDialog('add-link', getLabel('_POP_LINK_ACTION'), $body, array('action' => 'link', 'label' => getLabel('_ADD'))); 
	?>

	<script type="text/javascript">
		$(function() {
			$('a.delete').on('click', function() {
				$('#delete-button').attr('data-id', $(this).attr('data-id'));
				$('#delete-dialog').modal('toggle');
			});

			$('a.add-link').on('click', function() {
				$('#add-link').modal('toggle');
			});

			$('#delete-button').on('click', function() {
				var id = $(this).attr('data-id');
				ajaxCall('<?= $admincp->do ?>', 'deleteLink', null, [id], showResponse);
			});

			$('#link-button').on('click', function() {
				var id= '<?= $_GET['id']?>';
				var page= $('#page_id').val();
				ajaxCall('<?= $admincp->do ?>', 'addLink', null, [id, page], showResponse);
			});
		});
	</script>
<?php 
}
?>
