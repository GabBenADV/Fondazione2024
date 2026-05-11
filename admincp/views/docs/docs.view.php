<?php
    if(!defined('_VALID_PHP')){
        die('ZOOKA!');
    }

    function printList(){
        global $admincp;

		$docsList = $admincp->controller->getList();

        ?>
        <table class="table table-hover table-sm table-bordered" id="table">
            <thead class="thead-dark">
                <tr>
                    <th><?= getLabel('_TITLE') ?></th>
					<th><?= getLabel('_LANG') ?></th>
                    <th><?= getLabel('_NAME') ?></th>
                    <th><?= getLabel('_DATE') ?></th>
                    <th><?= getLabel('_ATTACHMENTS') ?></th>
                    <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
                </tr>
            </thead>
            <tbody>
				<?php
					if(is_array($docsList)){
						foreach($docsList as $d){ ?>
							<tr id="row-<?= $d['id'] ?>">
								<td><?= $d['title'] ?></td>
								<td><?= $d['lang'] ?></td>
								<td><?= $d['orig_name'] ?></td>
								<td><?= convertDate($d['created']) ?></td>
								<td>
									<?php
										if(is_array($d['pages'])){
											?>
											<strong><?= getLabel('_PAGES') ?></strong><br>
											<?php
												foreach($d['pages'] as $p){
													echo $p['title'].'<br>';
												}
										}
										if(is_array($d['news'])){
											?>
											<strong><?= getLabel('_NEWS') ?></strong><br>
											<?php
												foreach($d['news'] as $n){
													echo $n['title'].'<br>';
												}
										}
										if(is_array($d['events'])){
											?>
											<strong><?= getLabel('_EVENTS') ?></strong><br>
											<?php
												foreach($d['events'] as $e){
													echo $e['title'].'<br>';
												}
										}
									?>

								</td>
								<td class="text-center">
									<?php
										createAction('internal', 'edit', $d['id'], 'edit', getLabel('_ACTION_EDIT'));
										createAction('js', 'delete', $d['id'], 'trash', getLabel('_ACTION_DELETE'));
									?>
								</td>
							</tr>
						<?php
						}
					}
				?>
            </tbody>
        </table>
		<?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>
		<script>
			$('a.delete').on('click',function(){
				$('#delete-button').attr('data-id', $(this).attr('data-id'));
				$('#delete-dialog').modal('toggle');
			});

			$('#delete-button').on('click',function(){

				var id = $(this).attr('data-id');

				var delElement = function(data){
					if(data.ret !== false)
						deleteRow('table', '#row-'+id);
					showResponse(data);
					$("#delete-dialog").modal('toggle');
				};
				ajaxCall('<?= $admincp->do ?>', 'delete', {'id': id} , null, delElement);

			});
		</script>

		<?php

        getDataTableScript('table');
    }

    function printEdit(){
        global $admincp;

        $data = $admincp->controller->getDocData($_GET['id']);

        printForm(true, $data);
		formController('docs', 'update', true, array(), 'admin_form', true);
    }

    function printAdd(){
        printForm(false, null);
		formController('docs', 'add', true, array(), 'admin_form', true);
    }

    function printForm($isUpdate, $data){
        global $admincp, $core, $langs;
        ?>

        <form method="post" id="admin_form" enctype="multipart/form-data" novalidate>
            <?php
				if($isUpdate){
					?>
					<input type="hidden" name="id" value="<?= $data['id'] ?>" />
					<?php
				}

				$langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');
				createSelect(false, 'lang', 'Lingua', true, $langList, $data['lang']);

				createInput('text', 'title', getLabel('_TITLE'), true, $data['title']);

				createFileInput('file', 'Nuova versione del file', !$isUpdate, 10000000000);

				if($isUpdate){
					?>
					<hr>
					<table class="table table-hover table-sm table-bordered" id="versions_table">
			            <thead class="thead-dark">
			                <tr>
			                    <th><?= getLabel('_TITLE') ?></th>
			                    <th><?= getLabel('_DATE') ?></th>
			             		<th class="text-center"><?= getLabel('_ACTIVE') ?></th>
			                    <th class="text-center"><?= getLabel('_TABLE_ACTIONS') ?></th>
			                </tr>
			            </thead>
			            <tbody>
							<?php foreach($data['versions'] as $v){ ?>
								<tr id="row-<?= $v['id'] ?>">
									<td><?= $v['orig_name'] ?></td>
									<td><?= convertDate($v['created']) ?></td>
									<td class="text-center">
										<?php getCheckIcon($v['active']) ?>
									</td>
									<td class="text-center">
										<?php

											$show = $v['active'] ? 'hidden' : '';
											createAction('js', "setActive {$show}", $v['id'], 'check', getLabel('_ACTION_ACTIVE'));
											createAction('js', "deleteVersion {$show}", $v['id'], 'trash', getLabel('_ACTION_DELETE'));

											createAction('link', $core->site_url."download/downloader.php?id={$data['id']}&version={$v['id']}", $v['id'], 'download', getLabel('_ACTION_DOWNLOAD') )
										?>
									</td>
								</tr>
							<?php } ?>
			            </tbody>
			        </table>
					<?php

					getDataTableScript('versions_table');

				}

            ?>
        </form>
		<?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'deleteVersion', 'label' => getLabel('_ACTION_DELETE'))); ?>
		<script>
			$(document).ready(function(){

				$('a.setActive').on('click',function(){

					var id = $(this).attr('data-id');

					 ajaxCall('<?= $admincp->do ?>', 'toggleActive', {'id': id} , null, showResponse);
				});

				function toggleActive(data){

					$('a.setActive').removeClass('hidden');
					$('a.deleteVersion').removeClass('hidden');

					$('a.setActive[data-id="'+data.ret+'"]').addClass('hidden');
					$('a.deleteVersion[data-id="'+data.ret+'"]').addClass('hidden');
					showResponse(data);
				}

				$('a.deleteVersion').on('click',function(){
	                $('#deleteVersion-button').attr('data-id', $(this).attr('data-id'));
	                $('#delete-dialog').modal('toggle');
	            });

				$('#deleteVersion-button').on('click',function(){

	                var id = $(this).attr('data-id');

	                var delElement = function(data){
						deleteRow('versions_table', '#row-'+id);
	                    showResponse(data);
						$("#delete-dialog").modal('toggle');
	                };
	                ajaxCall('<?= $admincp->do ?>', 'deleteVersion', {'id': id} , null, delElement);

	            });
			});

		</script>

        <?php
    }


?>
