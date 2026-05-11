<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

//require_once('lib/contacts.class.php');
global $core, $db;
?>
<script src="https://www.google.com/recaptcha/api.js"></script>

<div class="row">
    <div class="col-lg-8">
        <h3 class="mb-2 color">Contattaci</h3>
        <br>
        <form action="" method="post" id="contatti" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fname"><?= getLabel("_NAME") ?> *</label>
                    <input type="text" name="fname" id="fname" class="form-control form-control-lg" />
                </div>
                <div class="col-md-6">
                    <label for="lname"><?= getLabel("_SURNAME") ?> *</label>
                    <input id="lname" type="text" name="lname" id="lname" class="form-control form-control-lg" />
                </div>
                
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="city"><?= getLabel("_FORM_CITY") ?> *</label>
                    <input type="text" name="city" id="city" class="form-control form-control-lg">
                </div>
                <div class="col-md-6">
                    <label for="address"><?= getLabel("_FORM_ADDRESS") ?> *</label>
                    <input type="text" name="address" id='address' class="form-control form-control-lg" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="prov"><?= getLabel("_FORM_PROV") ?> *</label>

                    <select name="prov" id='prov' class="form-control form-control-lg">
                        <?php
                        $province = $db->select('province', 'A', '1=1 ORDER BY nome ASC');
                        foreach ($province as $provincia) { ?>
                            <option value="<?= $provincia['sigla'] ?>"><?= $provincia['nome'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="cap"><?= getLabel("_FORM_CAP") ?> *</label>
                    <input type="text" name="cap" id="cap" class="form-control form-control-lg">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="telephone"><?= getLabel("_TELEPHONE") ?> *</label>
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
                        <input type="text" name="telephone" id="telephone" class="form-control form-control-lg" />
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="email"><?= getLabel("_EMAIL") ?> *</label>
                    <input type="email" name="email" id='name' class="form-control form-control-lg" />
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label for="message"><?= getLabel("_MESSAGE") ?> *</label>
                    <textarea name="message" rows="4" maxlength="5000" id="message" class="form-control form-control-lg"></textarea>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label><input type="checkbox" name="privacy" value="accettata"> <?= str_replace("[PRIVACY]", getLabel("_PRIVACY_POLICY"), getLabel("_FORM_PRIVACY_POLICY")) ?></label>
                    <label id="priv_error"></label>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="g-recaptcha" data-sitekey="<?= $core->recaptcha_public ?>"></div>
                    <label id="captcha_error"></label>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <input type="hidden" name="request" value="1">
                    <input type="submit" name="submit" value="Invia" class="button button-3d m-0">
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-4">

        <div class="sidebar-widgets-wrap">
            <br>
            <br>
            <br>
            <br>
            <h3 class="mb-2">Sede legale ed operativa  <i class="icon-home"></i></h3>
            <address>
                <strong><i class="icon-map"></i>   Indirizzo:</strong>
                Via Ettore Ara, 6<br>
                &#160;&#160;&#160;&#160;&#160;&#160;&#160;13100, Vercelli (VC)
            </address>
            <abbr title="Telefono"><strong><i class="icon-call"></i> Telefono:</strong></abbr>&#160;0161/294255<br>
            <abbr title="Email" ><strong><i class="icon-mail"></i> Email:</abbr><a href="#">&#160;info@adverteaser.com </a></strong><br>
            <!--<p>Via ettore Ara, 6<br /> 13100, Vercelli<br /> tel. 0161/294255</p>-->
            <div class="line line-sm"></div>
            <h3 class="mb-2">Orari  <i class="icon-clock"></i></h3>
            <abbr title="Lunedì"><strong>Luned&igrave;:</strong></abbr>&#160;8:30 - 12:30, 14:00 - 18:00<br>
            <abbr title="Martedì"><strong>Marted&igrave;:</strong></abbr>&#160;8:30 - 12:30, 14:00 - 17:30<br>
            <abbr title="Mercoledì"><strong>Mercoled&igrave;:</strong></abbr>&#160;8:30 - 12:30, 14:00 - 17:30<br>
            <abbr title="Giovedì"><strong>Gioved&igrave;:</strong></abbr>&#160;8:30 - 12:30, 14:00 - 17:30<br>
            <abbr title="Venerdì"><strong>Venerd&igrave;:</strong></abbr>&#160;8:30 - 12:30, 14:00 - 17:30<br>
            <abbr title="Sabato"><strong>Sabato:</strong></abbr>&#160;CHIUSO <br>
            <abbr title="Domenica"><strong>Domenica:</strong></abbr>&#160;CHIUSO <br>
            <!--<p>Il luned&igrave;<br /> 8:30 - 12:30<br />14:00 - 18:00</p>-->
            <!--<p>Dal marted&igrave; al venerd&igrave;<br /> 8:30 - 12:30<br />14:00 - 17:30</p>-->
            <div class="line line-sm"></div>
            <div class="mt-0 clearfix">
                <a href="#" class="social-icon si-small si-dark si-facebook">
                    <i class="icon-facebook"></i>
                    <i class="icon-facebook"></i>
                </a>
                <a href="#" class="social-icon si-small si-dark si-instagram">
                    <i class="icon-instagram"></i>
                    <i class="icon-instagram"></i>
                </a>
                <a href="#" class="social-icon si-small si-dark si-twitter">
                    <i class="icon-twitter"></i>
                    <i class="icon-twitter"></i>
                </a>
                <a href="#" class="social-icon si-small si-dark si-dribbble">
                    <i class="icon-dribbble"></i>
                    <i class="icon-dribbble"></i>
                </a>
                <a href="#" class="social-icon si-small si-dark si-pinterest">
                    <i class="icon-pinterest"></i>
                    <i class="icon-pinterest"></i>
                </a>
                <a href="#" class="social-icon si-small si-dark si-gplus">
                    <i class="icon-gplus"></i>
                    <i class="icon-gplus"></i>
                </a>
                <a href="#" class="social-icon si-small si-dark si-forrst">
                    <i class="icon-forrst"></i>
                    <i class="icon-forrst"></i>
                </a>
            </div>
        </div>
    </div>

</div>
<script type="text/javascript">
    var form_data = new FormData();
    form_data.append('req', 'contacts');
    form_data.append('action', 'sendMessage');

    $("#contatti").submit(function(e) {
        e.preventDefault();

        var valid = true;

        $('input').css("border-color", "");
        $("#priv_error").html("");
        $("#captcha-error").html("");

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

        var address = $('input[name="address"]').val();
        if (address == '') {
            $('input[name="address"]').css("border-color", "#FF0000");
            valid = false;
        }

        var city = $('input[name="city"]').val();
        if (city == '') {
            $('input[name="city"]').css("border-color", "#FF0000");
            valid = false;
        }
        var cap = $('input[name="cap"]').val();
        if (cap == '') {
            $('input[name="cap"]').css("border-color", "#FF0000");
            valid = false;
        }

        var email = $('input[name="email"]').val();
        if (email == '') {
            $('input[name="email"]').css("border-color", "#FF0000");
            valid = false;
        }

        var telephone = $('input[name="telephone"]').val();
        if (telephone == '') {
            $('input[name="telephone"]').css("border-color", "#FF0000");
            valid = false;
        }

        var privacy = $('input[name="privacy"]:checked').val();

        if (privacy === undefined) {

            $('#priv_error').html("<p class='color_red'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
            valid = false;
        }

        var prov = $('select[name="prov"]').val();

        var message = $('textarea[name="message"]').val();
        if (message == '') {
            $('textarea[name="message"]').css("border-color", "#FF0000");
            valid = false;
        }

        var response = $('#g-recaptcha-response').val();
        if (response == '') {
            $('#captcha_error').html("<p class='color_red'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
            valid = false;

        } else {
            $.ajax({
                type: 'post',
                url: "https://www.google.com/recaptcha/api/siteverify?secret=<?= $core->recaptcha_secret ?>&response=" + response + "&remoteip={<?= $_SERVER['REMOTE_ADDR'] ?>}",
                dataType: 'json',
                success: function(data) {
                    if (data.success != 'true') {
                        $('#captcha_error').html("<p class='color_red'><strong><?= getLabel('_FAILED_VERIFY') ?></strong></p>");
                        valid = false;
                    }
                }

            });

        }
        if (valid) {

            form_data.append('lname', lname);
            form_data.append('fname', fname);
            form_data.append('address', address);
            form_data.append('city', city);
            form_data.append('prov', prov);
            form_data.append('cap', cap);
            form_data.append('email', email);
            form_data.append('telephone', telephone);
            form_data.append('message', message);

            $.ajax({
                type: 'post',
                url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                data: form_data,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('input[type="submit"]').attr('disabled', true);
                    //$('input[type="submit"]').val("Invio in corso...");
                },
                success: function(data) {
                    $("#contatti").hide();
                    $("#contatti").html(data).fadeIn(2000);
                }
            });
        }


    });
</script>