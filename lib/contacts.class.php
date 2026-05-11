<?php

	if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

	class Contacts{		

		function sendMessage(){

			global $db, $core;

			$rg_email_rfc5322 = '/^(?!(?:(?:\x22?\x5C[\x00-\x7E]\x22?)|(?:\x22?[^\x5C\x22]\x22?)){255,})(?!(?:(?:\x22?\x5C[\x00-\x7E]\x22?)|(?:\x22?[^\x5C\x22]\x22?)){65,}@)(?:(?:[\x21\x23-\x27\x2A\x2B\x2D\x2F-\x39\x3D\x3F\x5E-\x7E]+)|(?:\x22(?:[\x01-\x08\x0B\x0C\x0E-\x1F\x21\x23-\x5B\x5D-\x7F]|(?:\x5C[\x00-\x7F]))*\x22))(?:\.(?:(?:[\x21\x23-\x27\x2A\x2B\x2D\x2F-\x39\x3D\x3F\x5E-\x7E]+)|(?:\x22(?:[\x01-\x08\x0B\x0C\x0E-\x1F\x21\x23-\x5B\x5D-\x7F]|(?:\x5C[\x00-\x7F]))*\x22)))*@(?:(?:(?!.*[^.]{64,})(?:(?:(?:xn--)?[a-z0-9]+(?:-[a-z0-9]+)*\.){1,126}){1,}(?:(?:[a-z][a-z0-9]*)|(?:(?:xn--)[a-z0-9]+))(?:-[a-z0-9]+)*)|(?:\[(?:(?:IPv6:(?:(?:[a-f0-9]{1,4}(?::[a-f0-9]{1,4}){7})|(?:(?!(?:.*[a-f0-9][:\]]){7,})(?:[a-f0-9]{1,4}(?::[a-f0-9]{1,4}){0,5})?::(?:[a-f0-9]{1,4}(?::[a-f0-9]{1,4}){0,5})?)))|(?:(?:IPv6:(?:(?:[a-f0-9]{1,4}(?::[a-f0-9]{1,4}){5}:)|(?:(?!(?:.*[a-f0-9]:){5,})(?:[a-f0-9]{1,4}(?::[a-f0-9]{1,4}){0,3})?::(?:[a-f0-9]{1,4}(?::[a-f0-9]{1,4}){0,3}:)?)))?(?:(?:25[0-5])|(?:2[0-4][0-9])|(?:1[0-9]{2})|(?:[1-9]?[0-9]))(?:\.(?:(?:25[0-5])|(?:2[0-4][0-9])|(?:1[0-9]{2})|(?:[1-9]?[0-9]))){3}))\]))$/iD';

			$campi = array('fname', 'lname', 'telephone', 'city', 'prov', 'cap', 'address', 'email', 'message');

			/*$errors = array();

			foreach($campi as $campo)
			{
				if(empty($_POST[$campo]))
				{
					$errors[$campo] = "<strong>Il campo è obbligatorio</strong>";
				}
			}

			if(empty($_FILES)){
				$errors['allegato'] = "<strong>Il campo è obbligatorio</strong>";
			}

			$ext = pathinfo($_FILES['allegato']['name'], PATHINFO_EXTENSION);
			if(!in_array($ext, $files_type)){
				$errors['allegato'] = "<strong>Il formato del file non &egrave; ammesso.</strong>";
			}


			//controllo se l'email inserita è valida
			if(!empty($_POST['email']) && !preg_match($rg_email_rfc5322, $_POST['email'])) {
				$errors['email'] = 'Indirizzo e-mail non valido';
			}

			//recaptcha
			if(empty($_POST['g-recaptcha-response']))
			{
				$errors['g-recaptcha-response'] = "Deve compilare il test cliccando su <strong>Non sono un robot</strong> nel riquadro sottostante";
				//return $errors;
			}

			$jsonurl = "https://www.google.com/recaptcha/api/siteverify?secret=". RECAPTCHA_KEY ."&response={$_POST['g-recaptcha-response']}&remoteip={$_SERVER['REMOTE_ADDR']}";
			$esito = json_decode(file_get_contents($jsonurl));

			if($esito->success != 'true')
			{
				$errors['g-recaptcha-response'] = "La richiesta non ha superato il test <strong>Non sono un robot</strong>";
				//return $errors;
			}

			//echo "<pre>". print_r($errors, true) ."</pre>" ;

			if(!empty($errors))
			{
				//se ho errori li setto in sessione e ricarico la pagina
				$_SESSION['errors'] = $errors;

				//

				//setto anche i valori selezionati
				foreach($campi as $nome)
				{
					$_SESSION[$nome] = !empty($_POST[$nome]) ? $_POST[$nome] : '';
				}

				return false;
			}*/


			$data = array(

					'fname' => $_POST['fname'],
					'lname' => $_POST['lname'],
					'address' => $_POST['address'],
					'prov' => $_POST['prov'],
					'city' => $_POST['city'],
					'cap' => $_POST['cap'],
					'email' => $_POST['email'],
					'telephone' => $_POST['telephone'],
					'message' => $_POST['message'],
					'created' => 'NOW()',
					'last_ip' => $_SERVER['REMOTE_ADDR']

			);

			$id = $db->insert($core->t_contacts, $data);

			$eol = "\n";
			$separator = md5(time());

			$email_safe = array();
			foreach($campi as $campo)
			{
				$email_safe[$campo] = str_ireplace(array("\r", "\n", '%0A', '%0D'), "\n", $_POST[$campo]);
				$email_safe[$campo] = html_entity_decode(iconv("UTF-8", "ISO-8859-1//TRANSLIT", $email_safe[$campo]), ENT_QUOTES, "ISO-8859-1");
			}

			//invio email
			$headers = "From: Messaggio da sito web nuovassistenza.it <web@adverteaser.com>" . $eol;
			$headers .= "MIME-Version: 1.0" . $eol;
			$headers .= "Content-Type: multipart/mixed; boundary=\"" . $separator . "\"" . $eol;
			$headers .= "Content-Transfer-Encoding: 7bit" . $eol;
			$headers .= "This is a MIME encoded message." . $eol;

			// message
			$headers .= "--" . $separator . $eol;
			$headers .= "Content-Type: text/plain; charset=\"iso-8859-1\"" . $eol;
			$headers .= "Content-Transfer-Encoding: 8bit" . $eol;
			$headers .= "E' stata generata una richiesta dalla form 'Contatti' del sito web AdminCP in data: ". date("d/m/Y H:i:s") .", dall'ip: ". $_SERVER['REMOTE_ADDR'] ."\n\n";
			foreach($email_safe as $nome => $valore)
			{
				$headers .= ucfirst($nome) .":\n$valore\n-----------------------------\n\n";
			}

			$headers .= "Questo messaggio e' stato generato automaticamente, non rispondere a questo messaggio.\n\n";

			/*$headers .= "--" . $separator . $eol;
			$headers .= "Content-Type: application/octet-stream; name=\"" . $_FILES['allegato']['name'] . "\"" . $eol;
			$headers .= "Content-Disposition: attachment" . $eol;
			$headers .= "Content-Transfer-Encoding: base64" . $eol.$eol;

			$headers .= $content . $eol;*/
			$headers .= "--" . $separator . "--";


			$oggetto = "Messaggio da form contatti dal sito web AdminCP";

			//mail("marino.clemente@adverteaser.com", $oggetto, $testo, $headers);
			//mail("web@adverteaser.com", $oggetto, "", $headers);
			//mail("nicolo.angellaro@adverteaser.com", $oggetto, "", $headers);
			//mail("infojob@nuovassistenza.it", $oggetto, "", $headers);


		return array('type'=> 'success', 'rtype' => 'message', 'data' => "<div class='alert alert-success'>" . getLabel("_THANKS_FORM") . "</div>");
	}

		function p($campo)
		{
			return (!empty($_POST[$campo]) ? $_POST[$campo] : '');
		}

	}
