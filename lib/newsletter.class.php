<?php

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class Newsletter
{
    private $id;
    private $eTable = 'email_templates';
    private $rTable = 'recipients_nl';

    /**
     * Newsletter::__construct()
     *
     * @return
     */
    function __construct()
    {
        global $core;
    }

    public function send()
    {
        global $core, $appsec;
        if(empty($_POST['subject_it']))
            $core->msgs['subject_id'] = _ET_SUBJECT_T;

        if(empty($core->msgs)){

            require_once(APP.'lib/phpmailer/class.phpmailer.php');

            $doc = new DOMDocument();
            libxml_use_internal_errors(true);
  
            $doc->loadHTMLFile(APP.'uploads/newsletter/template/demvet_lug.html');
            
            $nomemittente="Newsletter";
            $mittente="noreply@adverteaser.com";
            $subject= $_POST['subject_it'];
            //$ServerSMTP= "pro.eu.turbo-smtp.com";
            //Carico l'HTML nel body
            $body = $doc->saveHTML();
			//var_dump($body);
            foreach(getValues("*", $this->rTable, "active=1") as $recipients){
            $mail = new PHPMailer();
                $mail->CharSet = 'UTF-8';
                $mail->IsSMTP(); // Utilizzo della classe SMTP al posto del comando php mail()
                /*$mail->SMTPAuth = true; // Autenticazione SMTP
                $mail->SMTPKeepAlive = "true";
                $mail->Host = $ServerSMTP;
                //$mail->Username = "webmaster@adverteaser.com"; //Username SMTP SVILUPPO
                //$mail->Password = "gPyWO1OG"; //Psw SMTP SVILUPPO
                $mail->Username = "marino.clemente@adverteaser.com"; // Nome utente SMTP autenticato
	    	    $mail->Password = "D7F9N34N"; // Password account email con SMTP autenticato */
                $mail->SetFrom($mittente, $nomemittente);
                $mail->Subject = $subject;
				$mail->SMTPDebug=4;
                $result= true;
                $body_elab= $body;
                /* $body_elab = !empty($recipients["fname"]) ? str_replace('[FNAME]', $recipients["fname"], $body_elab) : str_replace('[FNAME]', '', $body_elab);
                $body_elab = !empty($recipients["lname"]) ? str_replace('[LNAME]', $recipients["lname"], $body_elab) : str_replace('[LNAME]', '', $body_elab);
                $body_elab = !empty($recipients["company"]) ? str_replace('[COMPANY]', $recipients["company"], $body_elab) : str_replace('[COMPANY]', '', $body_elab);
                $body_elab = !empty($recipients["code"]) ? str_replace('CODE', $recipients["code"], $body_elab) : str_replace('CODE', '', $body_elab); */
                $email= $recipients["email"];
                //$email= "facste95@gmail.com";
                $dest= !empty($recipients["fname"]) && !empty($recipients["lname"])? $recipients["fname"] ." ". $recipients["lname"]: "";
                $mail->MsgHTML($body_elab);
                $mail->AddAddress($email, $dest);
                $invio= $mail->Send(); 
                $result = ($result && $invio) ? true : false;
                if(!$invio)
                    $appsec->writeLog("Email errata a " .$email, "newsletter");
                else  
                $appsec->writeLog("Email inviata correttamente a " .$email, "newsletter");
                $mail->SmtpClose();
                //echo $body_elab;
            }
            //($result)? $appsec->writeLog(_NL_SENT_OK, "newsletter") . $core->msgOk(_NL_SENT_OK, false, false, "index.php?do=newsletter"): $core->msgError(_NL_SENT_ERR, false, false, "index.php?do=newsletter") ;
		}else
			print $core->msgStatus();
    }

    public function getEmailTemplates()
    {
        global $db, $core;
        $sql = "SELECT * FROM " . $this->eTable . " ORDER BY id ASC";
        $row = $db->fetch_all($sql);

        return ($row) ? $row : 0;
    }

   
}
