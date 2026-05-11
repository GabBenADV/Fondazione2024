<?php

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $admincp, $core;
//Richiamo la classe
require(LIB . 'forms.class.php');
$form = new Forms();
$formUsers = $form->getAll($fk_table_id, $fk_record_id);
?>

<table class="table table-hover table-sm table-bordered" id="table">
    <thead class="thead-dark">
        <tr>
            <th><?= getLabel('_NAME') ?></th>
            <th><?= getLabel('_EMAIL') ?></th>
            <th><?= getLabel('_BUSINESS') ?></th>
            <th><?= getLabel('_ROLE') ?></th>
            <th><?= getLabel('_TELEPHONE') ?></th>
            <th class="text-center"><?= getLabel('_DATE_SUBS') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if(is_array($formUsers)){
            foreach($formUsers as $l){ ?>
                <tr id="row-<?= $l['id'] ?>">
                    <td><?= "{$l['fname']} {$l['lname']}" ?></td>
                    <td><?= $l['email'] ?></td>
                    <td><?= $l['company'] ?></td>
                    <td><?= $l['role'] ?></td>
                    <td><?= $l['telephone'] ?></td>
                    <td class="text-center" data-sort='<?= $l['created'] ?>' ><?= convertDate($l['created'], true, 'd/m/Y H:i') ?></td>
                </tr>
            <?php
            }
        }
        ?>
    </tbody>
</table>

<?php getDataTableScript('table', '0:desc'); ?>