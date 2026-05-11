<?php

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');
global $core;
?>
<script src="https://www.google.com/recaptcha/api.js"></script>
<hr>
<form id="eventReg">
    <input type="hidden" name="fk_record_id" value="<?= $fk_record_id ?>">
    <input type="hidden" name="fk_table_id" value="<?= $fk_table_id ?>">
    <div class="row mb-3">
        <div class="col-md-4">
            <label for="fname"><?= getLabel("_NAME") ?> *</label>
            <input type="text" name="fname" id="fname" class="form-control form-control-lg" />
        </div>
        <div class="col-md-4">
            <label for="lname"><?= getLabel("_SURNAME") ?> *</label>
            <input id="lname" type="text" name="lname" id="lname" class="form-control form-control-lg" />
        </div>
        <div class="col-md-4">
            <label for="telephone"><?= getLabel("_TELEPHONE") ?> *</label>
            <!--<input type="text" name="telephone" id="telephone" class="sm-form-control" /> -->
            <div class="input-group input-group-lg">
                <select class="form-select required" name="landing-enquiry-idd" id="landing-enquiry-idd" style="max-width: 100px;">
                    <option value="+1">+1</option>
					<option value="+39">+39</option>
					<option value="+44">+44</option>
					<option value="+66">+66</option>
					<option value="+62">+62</option>
					<option value="+61">+61</option>
					<option value="+65">+65</option>
					<option value="+33">+33</option>
					<option value="+49">+49</option>
                </select>
                <input type="text" name="telephone" id="telephone" class="form-control form-control-lg">
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-4">
            <label for="email"><?= getLabel("_EMAIL") ?> *</label>
            <input type="email" name="email" id='name' class="form-control form-control-lg" />
        </div>
        <div class="col-md-4">
            <label for="business"><?= getLabel("_BUSINESS") ?> *</label>
            <input type="business" name="business" id='business' class="form-control form-control-lg" />
        </div>
        <div class="col-md-4">
            <label for="role"><?= getLabel("_ROLE") ?> *</label>
            <input type="role" name="role" id='role' class="form-control form-control-lg" />
        </div>
    </div>
    <div class="row mb-3">

        <div class="col">
            <label><input type="checkbox" name="privacy" value="accettata"> <?= str_replace("[PRIVACY]", getLabel("_PRIVACY_POLICY"), getLabel("_FORM_PRIVACY_POLICY")) ?></label>
            <label id="priv_error"></label>
        </div>
    </div>
    <div class="row mb-3">

        <div class="col">
            <div class="g-recaptcha" data-sitekey="<?= $core->recaptcha_public ?>"></div>
            <label id="captcha_error"></label>
        </div>
    </div>
    <div class="row">

        <div class="col">
            <a id="submit_form" class="button button-3d m-0 text-white m-0"><?= getLabel("_SUBSCRIBEME") ?> <i class="icon-line-send"></i></a>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(document).on("click", "#submit_form", function(e) {
        e.preventDefault();
        var form_data = new FormData($("#eventReg")[0]);
        form_data.append('req', 'forms');
        form_data.append('action', 'add');
        form_data.append('args[]', true);

        var valid = true;
        $("#submit_form").prop("disabled", true);

        $('input').css("border-color", "");
        $('#ev_msg').css("color", "");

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
        if (email == '') {
            $('input[name="email"]').css("border-color", "#FF0000");
            valid = false;
        }
        var business = $('input[name="business"]').val();
        if (business == '') {
            $('input[name="business"]').css("border-color", "#FF0000");
            valid = false;
        }
        var role = $('input[name="role"]').val();
        if (role == '') {
            $('input[name="role"]').css("border-color", "#FF0000");
            valid = false;
        }
        var telephone = $('input[name="telephone"]').val();
        if (telephone == '') {
            $('input[name="telephone"]').css("border-color", "#FF0000");
            valid = false;
        }
        var event_id = $('input[name="fk_event_id"]').val();


        var privacy = $('input[name="privacy"]:checked').val();

        if (privacy === undefined) {
            $('#priv_error').html("<p style='color: #FF0000'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
            valid = false;
        } else
            $('#priv_error').html("");

        var response = $('#g-recaptcha-response').val();
        if (response === '') {
            $('#captcha_error').html("<p style='color: #FF0000'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
            valid = false;
        } else {
            $('#captcha_error').html("");
            $.ajax({
                type: 'post',
                url: "https://www.google.com/recaptcha/api/siteverify?secret=<?= $core->recaptcha_secret ?>&response=" + response + "&remoteip={<?= $_SERVER['REMOTE_ADDR'] ?>}",
                dataType: 'json',
                success: function(data) {
                    if (data.success != 'true') {
                        $('#captcha_error').html("<p style='color: #FF0000'><b><?= getLabel('_FAILED_VERIFY') ?></b></p>");
                        valid = false;
                    }
                }

            });

        }
        if (valid) {

            $.ajax({
                type: 'post',
                url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                data: form_data,
                processData: false,
                contentType: false,
                success: function(data) {
                    $("#eventReg").html(data).fadeIn(2000);
                }
            });
        } else {
            $("#submit_form").prop("disabled", false);

        }
    });
</script>