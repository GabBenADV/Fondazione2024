<?php
    define("_VALID_PHP", true);
    define('_FRONTEND', true);

    require_once('../includes/init.inc.php');

    require_once(LIB . "phpmailer/class.phpmailer.php");
    $mail = new PHPMailer();
    
    $mail->IsSMTP();
    $mail->CharSet = 'UTF-8';

    $subject = "Oggetto di esempio!";
    $body = "Corpo di esempio";

    $mail->Subject = $subject;
    $mail->MsgHTML($body);

    $mail->SetFrom('support@adverteaser.com', 'Adverteaser');
    $mail->AddAddress("matteo.pallanza@adverteaser.com", "Matteo Pallanza");

    $mail->Send();
    $mail->SmtpClose();