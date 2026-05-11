<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $langs, $core, $frontend;

require_once(APP . 'lib/autologin.class.php');
require_once(THEMEDIR . 'page/functions/functions.class.php');

$autologin = new Autologin();

if ($autologin->getStatus() == 1) {
    if ($_POST['redirect'] !== 'login')
        redirect_to($langs->frontend_url . "{$_POST['redirect']}");
    else
        redirect_to(getPageUrl(18));
}
?>
<script src="https://www.google.com/recaptcha/api.js"></script>
<div class="container row mb-3">
    <div class="col-md-5 border rounded pt-3">
        <div>
            <h3 class="mb-1">Login</h3>
        </div>
        <hr>
        <form action="login" method="post">
            <?php
            if (empty($access_error) && $autologin->getStatus() != 0) {
                switch ($autologin->getStatus()) {
                    case -1:
                        $level = 'danger';
                        $message = getLabel('_LOGIN_ERROR_DATA_FE');
                        break;

                    case -2:
                        $level = 'danger';
                        $message = str_replace('COMPANY', $core->company, getLabel('_LOGIN_DISABLED_FE'));
                        break;

                    default:
                        $level = 'info';
                        $message = "No message to show";
                }
            }

            if (!empty($level) && !empty($message)) { ?>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="alert alert-<?= $level ?>"><?= $message ?></div>
                    </div>
                </div>
            <?php } ?>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="username"><?= getLabel('_USERNAME') ?></label>
                    <input type="text" name="username" id="username" value="" class="form-control form-control-lg" tabindex="1">
                </div>
            </div>
            <input type="hidden" name="redirect" id="redirect" value="<?= $frontend->slug ?>" class="form-control">

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for='password'><?= getLabel('_PASSWORD') ?></label>
                    <a href="<?= $langs->frontend_url ?>Recupera-password.html"><?= getLabel('_LOGIN_FORGOT') ?></a>
                    <input type="password" id="password" name="password" value="" class="form-control form-control-lg" tabindex="2">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-8">
                    <label><input type="checkbox" name="forever" value="andever" tabindex="3"> <?= getLabel('_REMEMBER_ME') ?></label>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="submit" value="Login" id="login" class="button button-3d m-0 text-white m-0" tabindex="4">
                </div>
            </div>
        </form>
    </div>
    <div class="col-sm-1 border-end my-4 mx-0"></div>
    <div class="col-sm-1"></div>
    <div class="col-md-5 border rounded pt-3">
        <div>
            <h3 class="mb-1"><?= getLabel('_REGISTER') ?></h3>
        </div>
        <div id='reg_response'></div>
        <hr>
        <form action="#" method="post" id='reg_form'>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fname"><?= getLabel('_NAME') ?></label>
                    <input type="text" name="fname" id="fname" value="" class="form-control form-control-lg" tabindex="5">
                </div>
                <div class="col-md-6">
                    <label for="lname"><?= getLabel('_SURNAME') ?></label>
                    <input type="text" name="lname" id="lname" value="" class="form-control form-control-lg" tabindex="6">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="email"><?= getLabel('_EMAIL') ?></label>
                    <input type="text" name="email" id="email" value="" class="form-control form-control-lg" tabindex="7">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="password"><?= getLabel('_PASSWORD') ?></label>
                    <input type="password" name="newpsw" id="newpsw" value="" class="form-control" tabindex="8">
                    <?php passwordValidate('newpsw'); ?>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label><input type="checkbox" name="privacy" value="accettata"> <?= str_replace("[PRIVACY]", getLabel("_PRIVACY_POLICY"), getLabel("_FORM_PRIVACY_POLICY")) ?></label>
                    <label id="priv_error"></label>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="g-recaptcha" data-sitekey="<?= $core->recaptcha_public ?>"></div>
                    <label id="captcha_error"></label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <input tabindex="9" type="submit" value="<?= getLabel('_REGISTER') ?>" class="button button-3d m-0 text-white m-0">
                </div>
            </div>
        </form>
    </div>
</div>
<script type="text/javascript">
    var form_data = new FormData();
    form_data.append('action', 'add');

    $("#reg_form").submit(function(e) {
        e.preventDefault();

        var valid = true;

        $('input').css("border-color", "");
        $('#ev_msg').css("color", "");
        $('input[type="submit"]').prop('disabled', true);

        var lname = $('input[name="lname"]').val();
        if (lname == '') {
            $('input[name="lname"]').css("border-color", "#FF0000");
            valid = false;
        }
        var fname = $('input[name="fname"]').val();
        if (fname == '') {
            $('input[name="fname"]').css("border-color", "#FF0000");
            valid = false;
        }
        var email = $('input[name="email"]').val();
        var filter = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if (email == '' || !filter.test(email)) {
            $('input[name="email"]').css("border-color", "#FF0000");
            valid = false;
        }
        var password = $('input[name="newpsw"]').val();
        if (password == '') {
            $('input[name="newpsw"]').css("border-color", "#FF0000");
            valid = false;
        }
        var privacy = $('input[name="privacy"]:checked').val();
        if (privacy === undefined) {
            $('#priv_error').html("<p class='color_red'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
            valid = false;
        } else
            $('#priv_error').html("");

        var response = $('#g-recaptcha-response').val();
        if (response === '') {
            $('#captcha_error').html("<p class='color_red'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
            valid = false;
        } else {
            $('#captcha_error').html("");
            $.ajax({
                type: 'post',
                url: "https://www.google.com/recaptcha/api/siteverify?secret=<?= $core->recaptcha_secret ?>&response=" + response + "&remoteip={<?= $_SERVER['REMOTE_ADDR'] ?>}",
                dataType: 'json',
                success: function(data) {
                    if (data.success != 'true') {
                        $('#captcha_error').html("<p class='color_red'><strong>" + "<?= getLabel('_FAILED_VERIFY') ?>" + "</strong></p>");
                        valid = false;
                    }
                }

            });

        }
        if (valid) {
            form_data.append('lname', lname);
            form_data.append('fname', fname);
            form_data.append('email', email);
            form_data.append('password', password);
            form_data.append('req', 'feusers');
            form_data.append('action', 'add');
            form_data.append('args[]', [true]);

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
        } else
            $('input[type="submit"]').prop('disabled', false);
    });
</script>