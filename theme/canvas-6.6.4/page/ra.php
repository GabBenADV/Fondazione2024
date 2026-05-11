<?php 
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

    global $frontend, $core;
?>

<div class="container clearfix topmargin-sm">
    <div class='row justify-content-between'>
        <div class="col-4 align-self-end">
            <h4 class='mb-2 '><?= getLabel('_WELCOME_RA') ?> <?= $_SESSION['member']['data']['fname'] . " " . $_SESSION['member']['data']['lname'] ?></h4>
        </div> 
    </div>
    <hr>
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><?= getLabel('_PROFILE') ?></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="edit-tab" data-toggle="tab" href="#edit" role="tab" aria-controls="edit" aria-selected="true"><?= getLabel('_EDIT_DATA') ?></a>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras rhoncus fermentum semper. Etiam sapien dui, tincidunt sit amet tempor eu, semper vitae velit. Pellentesque venenatis enim sit amet condimentum faucibus. Cras quis cursus mi. Mauris laoreet ligula eget tempor aliquam. Nullam porttitor dignissim diam vitae commodo. Nam aliquet, turpis ut tristique dictum, urna dui luctus odio, eu aliquet diam est in augue. In sollicitudin arcu sodales, mollis mauris vel, bibendum nisi. Donec feugiat nisi vitae dui laoreet mattis. Pellentesque at pulvinar dolor. Donec et lobortis leo. Vestibulum non tortor eu magna eleifend mollis vel et nulla. Sed sit amet finibus orci. Nulla euismod est et ipsum dictum, et rhoncus mauris fermentum. Donec eu est quis urna suscipit maximus nec in quam.</div>
        <div class="tab-pane fade" id="edit" role="tabpanel" aria-labelledby="edit-tab">
        <div class="container row">
            <div class="col-md-5 pt-3 mt-3">
                <div>
                    <h3 class="mb-1"><?= getLabel('_EDIT_MAIL') ?></h3>
                    <p class="mb-1"><?= getLabel('_EDIT_MAIL_SUB') ?></p>
                </div>
                <div id='change_mail_response'></div>
                <hr>
                <form action="#" method="post" id='change_mail'>
                    <div class="row mb-3">
                        <div class="col-md-12">  
                            <label for="email"><?= getLabel('_EMAIL_NEW') ?></label>
                            <input type="email" name="email" id="email" value="" class="form-control" tabindex="1">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="submit" value="<?= getLabel('_SEND') ?>" id='submit-mail' class="btn btn-primary">
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-1 border-right my-4 mx-0"></div>
            <div class="col-sm-1"></div>
            <div class="col-md-5 pt-3 mt-3">
                <div>
                    <h3 class="mb-1"><?= getLabel('_EDIT_PSW') ?></h3>
                    <p class="mb-1"><?= getLabel('_EDIT_PSW_SUB') ?></p>
                </div>
                <div id='change_psw_response'></div>
                <hr>
                <form action="#" method="post" id='change_psw'>
                    <div class="row mb-3">
                        <div class="col-md-12">  
                            <label for="old_psw"><?= getLabel('_OLD_PASSWORD') ?></label>
                            <input type="password" name="old_psw" id="old_psw" value="" class="form-control" tabindex="1">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">  
                            <label for="new_psw"><?= getLabel('_PASSWORD_NEW') ?></label>
                            <input type="password" name="new_psw" id="new_psw" value="" class="form-control" tabindex="1">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">  
                            <label for="repeat_psw"><?= getLabel('_REPEAT_PSW') ?></label>
                            <input type="password" name="repeat_psw" id="repeat_psw" value="" class="form-control" tabindex="1">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <input type="submit" value="<?= getLabel('_SEND') ?>" id='submit-psw' class="btn btn-primary">
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <script type="text/javascript">

			$("#change_mail").submit(function(e){

				e.preventDefault();
                var form_data = new FormData();
                form_data.append('req', 'feusers');
                form_data.append('action', 'changeMail');

				var valid = true;
                
                $('#submit-mail').prop('disabled', true);
				$('input').css("border-color", "");
                $("#change_mail_response").html("");
				var email = $('input[name="email"]').val();
                var filter = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
				if(email=='' || !filter.test(email)){
					$('input[name="email"]').css("border-color","#FF0000");
					valid = false;
				}
				
				if(valid){
					form_data.append('email',email);

					$.ajax({
                        type: 'post',
                        url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                        data: form_data,
						processData: false,
    					contentType: false,
						success: function(data) {
                            $("#change_mail_response").html(data).fadeIn(2000);
                            if(data.search('success') != -1){
                                $("#change_mail").fadeOut(2000);
                                setTimeout(function(){ window.location = '<?= $core->site_url ?>logout-user.php'; }, 5000);
                            }else
                                $('#submit-mail').prop('disabled', false);

						}
                    });
            	}else
                    $('#submit-mail').prop('disabled', false);

			});
			$("#change_psw").submit(function(e){

				e.preventDefault();
                var form_data = new FormData();
                form_data.append('req', 'feusers');
                form_data.append('action', 'changePassword');

				var valid = true;
                
                $('#submit-psw').prop('disabled', true);
				$('input').css("border-color", "");
                $("#change_psw_response").html("");
				var old_psw = $('input[name="old_psw"]').val();
				if(old_psw==''){
					$('input[name="old_psw"]').css("border-color","#FF0000");
					valid = false;
				}
				var new_psw = $('input[name="new_psw"]').val();
				if(new_psw==''){
					$('input[name="new_psw"]').css("border-color","#FF0000");
					valid = false;
				}
				var repeat_psw = $('input[name="repeat_psw"]').val();
				if(repeat_psw==''){
					$('input[name="repeat_psw"]').css("border-color","#FF0000");
					valid = false;
				}
				
				if(valid){
					form_data.append('new_psw',new_psw);
					form_data.append('old_psw',old_psw);
					form_data.append('repeat_psw',repeat_psw);

					$.ajax({
                        type: 'post',
                        url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                        data: form_data,
						processData: false,
    					contentType: false,
						success: function(data) {
                            $("#change_psw_response").html(data).fadeIn(2000);
                            if(data.search('success') != -1){
                                $("#change_psw").fadeOut(2000);
                                setTimeout(function(){ window.location = '<?= $core->site_url ?>logout-user.php'; }, 5000);
                            }else
                                $('#submit-psw').prop('disabled', false);

						}
                    });
            	}else
                    $('#submit-psw').prop('disabled', false);

			});

		    </script>
        </div>
    </div>
</div>