<?php
    if(!defined('_VALID_PHP')){
        die('ZOOKA!');
    }

    function printList(){
        global $user;
            include(ADMINVIEWSPATH.'admincp/tables.view.php');
        ?>
        <table class="table table-hover table-sm table-bordered" id="table">
            <thead class="thead-dark">
                <tr>
                    <th>Colonna 1</th>
                    <th>Colonna 2</th>
                    <th>Colonna 3</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Dato 1</td>
                    <td>Dato 2</td>
                    <td>Dato 3</td>
                    <td><?php createAction('internal', 'edit', '1', 'edit', 'Modifica') ?></td>
                </tr>
                <tr>
                    <td>Dato 4</td>
                    <td>Dato 5</td>
                    <td>Dato 6</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Dato 7</td>
                    <td>Dato 8</td>
                    <td>Dato 9</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        
        <?php

        getDataTableScript('table');
    }

    function printEdit(){
        $data = array(
            'testtext' => 'Mario Penati',
            'testemail' => 'mario.penati@adverteaser.com',
            'testpassword' => 'testpassword'
        );

        printForm(true, $data);
    }

    function printAdd(){
        printForm(false, null);
    }

    function printForm($isUpdate, $data){

        include(ADMINVIEWSPATH.'admincp/forms.view.php');
        
        ?>
        <form id="admin_form" enctype="multipart/form-data" novalidate>
            <?php 
                createInput('text', 'test', 'Input di test', true, $data['testtext'], null,"tooltip d'esempio"); 
                createInput('email', 'test-email', 'E-mail di test', true, $data['testemail']);
                createInput('password', 'test-password', 'Password di test', true, $data['testpassword']);
                createTextarea('prova_textarea', 'prova_textarea', false, null, null, 'prova tooltip');

                $dataSet = array(
                    '0' => 'puppa',
                    '1' => 'ruolo'
                );

                $valueSet = array(0);

                createSelect(false, 'test-select', 'Selettore test', false, $dataSet, null, 'prova tooltip');
                
                createSwitch('test-switch', 'Switch di test', 1, true, 'prova tooltip');

                $radioSet = array(
                    '0' => 'Valore 0',
                    '1' => 'Valore 1',
                    '2' => 'Valore 2'
                );

                createRadioButtons('test-radios', 'RadioButton di test', $radioSet, null, 'prova tootltip');

                createTinyMCE('testmce', 'TinyMCE di test', null, 'prova tooltip');

                $values = array(
                    15 => 'Token di test 1', 
                    18 => 'Token di test 2'
                );

                createTokenInput('testtoken', 'TokenInput di test', 'ajax/test/test.php?action=testToken', 'Test', 'Test', $values, 5, 'ptova tooltip');

            createFileInput('provafile', null, true, 100000000000, null, 'prova tooltip');
            createCropImage('prova', 'prova', 520, 321/*, 'featured', '5bb375b744816.jpeg'*/ ,'','', 'prova tooltip');

            ?>
            <button type="submit" class="btn btn-outline-primary">Submitta </button>
        </form>

        <?php
            formController('test', 'test', false, array(), 'admin_form', true);
    }


?>