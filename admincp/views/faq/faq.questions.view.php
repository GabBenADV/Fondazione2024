<?php
/**
 * AdminCP FAQ Questions View
 */

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printEdit()
{
	global $admincp;
	$data= $admincp->controller->getQuestionData($_GET['id']);
	printForm(true, $data);
	formController('faq', 'updateQuestion');
}
	
function printAdd()
{
	printForm(false, null);
	formController('faq', 'addQuestion');
}

function printForm($isUpdate=false, $data=null)
{
	global $admincp, $langs;
	?>

	<form id="admin_form" enctype="multipart/form-data" novalidate>
		<?php 
		if($isUpdate) {
		?>
			<input type="hidden" name='fk_question_id' value='<?= $data['id']?>' />
		<?php
		}
		$pros= ($isUpdate) ? getIndexedArray($admincp->controller->getDataQuestion($data['id'], 'PRO'), null, 'fk_faq_data_id') : null ;
		createSelect(true, 'profile', getLabel('_FAQ_PRO'), true, getIndexedArray($admincp->controller->getAll('PRO'), 'id', 'data_container'), $pros);

		$cats= ($isUpdate) ? getIndexedArray($admincp->controller->getDataQuestion($data['id'], 'CAT'), null, 'fk_faq_data_id') : null ;
		createSelect(true, 'category', getLabel('_FAQ_CAT'), true, getIndexedArray($admincp->controller->getAll('CAT'), 'id', 'data_container'), $cats);

		createInput('text', 'question_container', getLabel('_FORM_CONTAINER_QUESTION'), true, $data['question_container']);
		?>
		<hr>
        <h5><?= getLabel('_TRANS') ?></h5>
        <?php

		// traduzioni
		$langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
		createSelect(false, 'lang', getLabel('_LANGS'), true, $langList, $admincp->admincp_language);

		foreach($langList as $lang => $name) {
			$hidden = $lang!=$admincp->admincp_language ? 'hidden' : '';
			?>
			<div id="translation-container-<?= $lang ?>" class="translation-container <?= $hidden ?>">
				<?php
				createSwitch("translations[{$lang}][active]", getLabel('_TRANS') . strtoupper($lang), 1, isset($data['translations'][$lang]) ? $data['translations'][$lang]['active'] : "");
				createInput('text', "translations[{$lang}][question_translation]", getLabel('_QUESTION') . ' ' .strtoupper($lang), false, isset($data['translations'][$lang]) ? $data['translations'][$lang]['question_translation'] : "");
				createTinyMCE("translations[{$lang}][answer_translation]", getLabel('_ANSWER') . ' ' . strtoupper($lang), isset($data['translations'][$lang]) ? $data['translations'][$lang]['answer_translation'] : "");
				?>
			</div>
		<?php 
		}
		?>
    </form>

    <script>
        $("#lang").on('change',function(){
            $('.translation-container').addClass('hidden');
            $('#translation-container-'+$(this).val()).removeClass('hidden');
        });
    </script>
<?php
}

function printList()
{
	global $admincp;

	$list = $admincp->controller->getAllQuestion();
	?>

	<table class="table table-hover table-sm table-bordered" id="table">
		<thead class="thead-dark">
			<tr>
				<th><div>#</div></th>
				<th><div><?= getLabel('_PROFILE') ?></div></th>
				<th><div><?= getLabel('_CATEGORY') ?></div></th>
				<th><div><?= getLabel('_QUESTION') ?></div></th>
				<th><div><?= getLabel('_VIEWS') ?></div></th>
				<th><div><?= getLabel('_RATING') ?></div></th>
				<th class="text-center"><div><?= getLabel('_TABLE_ACTIONS') ?></div></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if(is_array($list)) {
				foreach ($list as $l) {
				?>
					<tr id="row-<?= $l['id'] ?>">
						<td><?= $l['id'] ?></td>
						<td><?= $l['pros'] ?></td>
						<td><?= $l['cats'] ?></td>
						<td><?= $l['question_container'] ?></td>
						<td><?= $l['visualization'] ?></td>
						<td><?= $admincp->controller->getQuestionRating($l['id']) ?>/10</td>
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

	<?php createDialog('delete-dialog',  getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

	<script>
		$(document).ready(function() {
			$('a.delete').on('click', function() {
				$('#delete-button').attr('data-id', $(this).attr('data-id'));
				$('#delete-dialog').modal('toggle');
			});
			
			$('#delete-button').on('click', function() {
				var id = $(this).attr('data-id');
				var deleteFunc = function(data) {
					if(data.msg.search("error") === -1)
						deleteRow('table', '#row-'+id);
					showResponse(data);
					$("#delete-dialog").modal('toggle');
				}

				ajaxCall('faq', 'deleteQuestion', null, [id], deleteFunc);
			});
		});
	</script>
	<?php
    getDataTableScript('table', '0:desc', array(6));
}
?>
