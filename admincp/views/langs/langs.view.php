<?php
	/**
	 * Languages
	 */
	if (!defined('_VALID_PHP'))
		die('Direct access to this location is not allowed.');

	function printList(){

		global $admincp;

		$list = $admincp->controller->getAll();
		$admincpLang= $admincp->controller->getAdminCPLanguages();
		$admincpLang= getIndexedArray($admincpLang, null, 'symbol');
		$siteLang= $admincp->controller->getSiteLanguages();
		$siteLang= getIndexedArray($siteLang, null, 'symbol');
		?>
		<table class="table table-hover table-sm table-bordered" id="table">
            <thead class="thead-dark">
                <tr>
                    <th><?= getLabel('_LANG') ?></th>
                    <th class="text-center">Frontend</th>
					<th class="text-center">Backend</th>
					<th class="text-center"><?= getLabel('_VISIBLE') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if(!is_null($list)){
                        foreach($list as $l){ 
							$active_site= in_array($l['symbol'], $siteLang);
							$active_admincp= in_array($l['symbol'], $admincpLang);
                            ?>
                            <tr id="row-<?= $l['id'] ?>">
								<td><?= $l['language_it'] ?></td>
								<td class="text-center" data-sort="<?= $active_site ?>">
									<?php createAction('js', 'toggle-frontend', $l['id'], ($active_site ? 'check' : 'delete'), ( $active_site ? getLabel('_ACTION_DEACTIVE') : getLabel('_ACTION_ACTIVE')). " in Frontend");?>
								</td>
								<td class="text-center" data-sort="<?= $active_admincp ?>" >
									<?php createAction('js', 'toggle-backend', $l['id'], ($active_admincp ? 'check' : 'delete'), ( $active_admincp ? getLabel('_ACTION_DEACTIVE') : getLabel('_ACTION_ACTIVE')). " in Backend"); ?>
								</td>
								<td class="text-center" data-sort="<?= $l['visible'] ?>">									
									<?php createAction('js', 'toggle-visible', $l['id'], ($l['visible'] ? 'visible_on' : 'visible_off'), ( $l['visible'] ? getLabel('_ACTION_INVISIBLE') : getLabel('_ACTION_VISIBLE'))); ?>
                                </td>
                            </tr>
                            <?php 
                        }
                    } 
                ?>
            </tbody>
		</table>
		<script>
			$(document).ready(function(){
				$('a.toggle-frontend').on('click',function(){
					var id = $(this).attr('data-id');
					var button = $(this);
					var frontend = function(data){
						if(data.ret=='F' || data.ret=='A'){
							button.attr('data-original-title', '<?= getLabel('_ACTION_DEACTIVE') ?> in Frontend');
							button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/check.png" />');
						}else{
							button.attr('data-original-title', '<?= getLabel('_ACTION_ACTIVE') ?> in Frontend');
							button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/delete.png" />');
						}
						showResponse(data);
					};

					ajaxCall('langs', 'toggleFrontend', {'id': id} , null, frontend);
        		});

				$('a.toggle-backend').on('click',function(){
					var id = $(this).attr('data-id');
					var button = $(this);
					var backend = function(data){
						if(data.ret=='B' || data.ret=='A'){
							button.attr('data-original-title', '<?= getLabel('_ACTION_DEACTIVE') ?> in Backend');
							button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/check.png" />');
						}else{
							button.attr('data-original-title', '<?= getLabel('_ACTION_ACTIVE') ?> in Backend');
							button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/delete.png" />');
						}
						showResponse(data);
					};

					ajaxCall('langs', 'toggleBackend', {'id': id} , null, backend);
        		});

				$('a.toggle-visible').on('click',function(){
					var id = $(this).attr('data-id');
					var button = $(this);
					var visible = function(data){
						if(data.ret=='1'){
							button.attr('data-original-title', '<?= getLabel('_ACTION_INVISIBLE') ?>');
							button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/visible_on.png" />');
						}else{
							button.attr('data-original-title', '<?= getLabel('_ACTION_VISIBLE') ?>');
							button.html('<img class="table-icon" src="<?= ADMINURL ?>images/icons/actions/visible_off.png" />');
						}
						showResponse(data);
					};

					ajaxCall('langs', 'toggleVisible', {'id': id} , null, visible);
        		});
			});
		</script>
		<?php 
		getDataTableScript('table', '2:desc,1:desc,0:asc');
	} 
?>
