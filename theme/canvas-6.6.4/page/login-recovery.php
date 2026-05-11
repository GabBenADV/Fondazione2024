<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $langs, $core, $frontend;
require_once(APP.'lib/feusers.class.php');

$feuser = new Feusers();

if(!$feuser->checkToken($_GET["recover"])){ ?>

<div class="container row mx-auto ">
    <div class="col-md-5 border rounded mx-auto pt-3">
        <div>
            <h3 class="mb-1"><?= getLabel('_RECOVER_PSW') ?></h3>
        </div>
        <hr>
        <div id='reg_response'></div>
        <form action="#" method="post" id='reg_form'>
            <div class="form-row">
                <div class="form-group col-md-12">  
                    <label for="email"><?= getLabel('_EMAIL') ?>*</label>
                    <input type="email" name="email" id="email" value="" class="form-control" tabindex="1">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <input type="submit" value="<?= getLabel('_SEND') ?>" class="btn btn-primary">
                </div>
            </div>
        </form>
    </div>
</div>
<?php }else{ ?>
    <div class="container row mx-auto ">
    <div class="col-md-5 border rounded mx-auto pt-3">
        <div>
            <h3 class="mb-1"><?= getLabel('_RECOVER_PSW') ?></h3>
        </div>
        <hr>
        <div id='reg_response'></div>
        <form action="#" method="post" id='new_psw'>
            <div class="form-row">
                <div class="form-group col-md-12">  
                    <label for="new_psw"><?= getLabel('_PASSWORD_NEW') ?>*</label>
                    <input type="password" name="new_psw" value="" class="form-control" tabindex="1">
                    <input type="hidden" name="token" value="<?= $_GET["recover"] ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <input type="submit" value="<?= getLabel('_SEND') ?>" class="btn btn-primary">
                </div>
            </div>
        </form>
    </div>
</div>
<?php } ?>
<script type="text/javascript">

    $("#new_psw").submit(function(e){
        e.preventDefault();
			$('input[type="submit"]').prop('disabled', true);

        var form_data = new FormData();
        form_data.append('req', 'feusers');
        form_data.append('action', 'retrivePassword');
        var valid = true;

        $('input').css("border-color", "");

        var psw = $('input[name="new_psw"]').val();
        if(psw==''){
            $('input[name="psw"]').css("border-color","#FF0000");
            valid = false;
        }
        if(valid){
            form_data.append('password',psw);
            form_data.append('token',$('input[name="token"]').val());

            $.ajax({
                type: 'post',
                url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                data: form_data,
                processData: false,
                contentType: false,
                success: function(data) {
                    $("#new_psw").fadeOut(2000);
                    $("#reg_response").html(data).fadeIn(2000);
                }
            });
        }else
			$('input[type="submit"]').prop('disabled', false);
    });

    $("#reg_form").submit(function(e){
        e.preventDefault();
			$('input[type="submit"]').prop('disabled', true);

        var form_data = new FormData();
        form_data.append('req', 'feusers');
        form_data.append('action', 'resetPassword');
        var valid = true;

        $('input').css("border-color", "");

        var email = $('input[name="email"]').val();
        var filter = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if(email=='' || !filter.test(email)){
            $('input[name="email"]').css("border-color","#FF0000");
            valid = false;
        }
        if(valid){
            form_data.append('args[]',email);

            $.ajax({
                type: 'post',
                url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                data: form_data,
                processData: false,
                contentType: false,
                success: function(data) {
                    $("#reg_form").fadeOut(2000);
                    $("#reg_response").html(data).fadeIn(2000);
                }
            });
        }else
			$('input[type="submit"]').prop('disabled', false);
    });

</script>