<?php

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printRegisterForm($record_id)
{

	global $frontend, $db, $langs, $core;
	require_once(APP . 'lib/subscribers.class.php');

	$subs = new Subscribers();
	$datesList = $subs->getDatesList($record_id, true, true);

	if (!empty($datesList)) { ?>
		<hr class="tall">
		<script src="https://www.google.com/recaptcha/api.js"></script>
		<div id="event_form">
			<form id="reg_form" method="post" action="#">

				<div class="row">
					<div class="col-md-12">
						<h5><?= getLabel('_EVENTS_REGISTER') ?></h5>
						<h1 class="text-shadow"><?= $frontend->type->events_data['title'] ?></h1>
					</div>
				</div>

				<div class="row push-top">
					<div class="col-md-12">
						<h6 id="ev_msg"><?= "*" . getLabel('_DATES_SELECT_ONE') ?></h6>
					</div>
				</div>
				<?php foreach ($datesList as $date => $dates) { ?>
					<div class="row">
						<div class="col-md-12">
							<blockquote class="with-borders">
								<h5><strong><?= convertDate($date) ?></strong></h5>
								<?php foreach ($dates as $id => $info) { ?>
									<input type="checkbox" name="dates[]" <?= $info['available'] == 0 ? 'disabled readonly ' : '' ?> value="<?= $id ?>" /> <?= $info['time'] ?>
									- <strong> <?php echo $info['description'] . ($info['available'] == 0 ? " <span style='color:red;'>" . getLabel('_FORM_NO_PLACES') . "</span>" : "") ?></strong>
									<br>
								<?php } ?>
							</blockquote>
						</div>
					</div>
				<?php } ?>
				<label id="err_date"></label>

				<div class="form-row">
					<div class="form-group col-md-4">
						<label for="fname"><?= getLabel("_NAME") ?> *</label>
						<input type="text" name="fname" id="fname" class="form-control form-control-lg" />
					</div>
					<div class="form-group col-md-4">
						<label for="lname"><?= getLabel("_SURNAME") ?> *</label>
						<input id="lname" type="text" name="lname" id="lname" class="form-control form-control-lg" />
					</div>
					<div class="form-group col-md-4">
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
				</div>
				<div class="form-group">
					<label for="email"><?= getLabel("_EMAIL") ?> *</label>
					<input type="email" name="email" id='name' class="form-control form-control-lg" />
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label for="business"><?= getLabel("_BUSINESS") ?> *</label>
						<input type="business" name="business" id='business' class="form-control form-control-lg" />
					</div>
					<div class="form-group col-md-6">
						<label for="role"><?= getLabel("_ROLE") ?> *</label>
						<input type="role" name="role" id='role' class="form-control form-control-lg" />
					</div>
				</div>
				<div class="form-group">
					<label style="font-size: 11px;"><input type="checkbox" name="privacy" value="accettata"> <?= str_replace("[PRIVACY]", getLabel("_PRIVACY_POLICY"), getLabel("_FORM_PRIVACY_POLICY")) ?></label>
					<label id="priv_error"></label>
				</div>
				<div class="form-group">
					<div class="g-recaptcha" data-sitekey="<?= $core->recaptcha_public ?>"></div>
					<label id="captcha_error"></label>
				</div>
				<div class="form-group">
					<input type="submit" value="Partecipa" class="button text-white m-0">
					<input type="hidden" name="fk_event_id" value="<?= $record_id ?>" />
				</div>
			</form>
		</div>

		<script type="text/javascript">
			var form_data = new FormData();
			form_data.append('req', 'subscribers');
			form_data.append('action', 'add');
			form_data.append('args[]', true);

			$("#reg_form").submit(function(e) {
				e.preventDefault();

				var valid = true;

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

				var dates = new Array();
				$("input[name='dates[]']:checked").each(function() {
					dates.push(parseInt($(this).val()));
				});

				if (dates.length === 0) {
					$("#err_date").html("<p style='color: red'><strong><?= getLabel('_REQUIRED_FIELD') ?></strong></p>");
					valid = false;
				} else
					$('#err_date').html("");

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
								$('#captcha_error').html("<p style='color: #FF0000'><strong><?= getLabel('_FAILED_VERIFY') ?></strong></p>");
								valid = false;
							}
						}

					});

				}
				if (valid) {
					form_data.append('fk_event_id', event_id)
					form_data.append('lname', lname);
					form_data.append('fname', fname);
					form_data.append('email', email);
					form_data.append('business', business);
					form_data.append('role', role);
					form_data.append('telephone', telephone);
					form_data.append('dates', JSON.stringify(dates));

					$.ajax({
						type: 'post',
						url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
						data: form_data,
						processData: false,
						contentType: false,
						success: function(data) {
							$("#reg_form").fadeOut(2000);
							$("#event_form").html(data).fadeIn(2000);
						}
					});
				}
			});
		</script>

<?php
	}
}



?>