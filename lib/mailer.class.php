<?php

/**
 * Mail Class
 * Gestore delle mail con PHPMailer
 *
 * @version Revisione 2018-09-*
 *
 * @author Facchin Stefano
 */
if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Mailer
{

    private $mail;
    private $subject;
    private $address = array();
    private $cc = array();

    /**
     * Create il costruttore
     * 
     * @param debug: seleziona il debug
     */
    function __construct($debug = false)
    {
        require_once('phpmailer/class.phpmailer.php');
        $this->mail = new PHPMailer();
        $this->body = '';
        $this->subject = '';
        if ($debug)
            $this->mail->SMTPDebug = 4;
        $this->setFrom();
        $this->mail->isSMTP();
        $this->mail->SMTPKeepAlive = true;
        $this->mail->WordWrap = 50;
        $this->mail->CharSet = 'UTF-8';
    }

    function setIcal($ical)
    {
        $this->mail->Ical = $ical;
    }

    function setFrom($email = false, $name = '')
    {
        global $core;
        if (!$email)
            $this->mail->SetFrom($core->site_email, $name);
        else
            $this->mail->SetFrom($email, $name);
    }

    /** 
     * Setta i dati del server 
     */
    public function setServer()
    {
        global $core;

        if (!empty($core->smtp_server)) {
            $this->mail->Host = $core->smtp_host;
            if (!empty($core->smtp_auth))
                $this->mail->SMTPAuth = true;
            $this->mail->Username = $core->smtp_username;
            $this->mail->Password = $core->smtp_password;

            switch ($core->smtp_secure_protocol) {
                case 1:
                    $this->mail->SMTPSecure = 'ssl';
                    break;
                case 2:
                    $this->mail->SMTPSecure = 'tsl';
                    break;
            }
            $this->mail->Port = $core->smtp_port;
        }
    }

    /** 
     * Setta un parametro selezionato dall'utente 
     */
    public function setServerSetting($param, $value)
    {
        $this->mail->{$param} = $value;
    }

    /** 
     * Setta l'oggetto della mail
     */
    public function setSubject($value)
    {
        $this->subject = $value;
    }

    /**
     * ritorna l'html di un file che ha caricato
     * 
     * @param path: percorso del file da caricare
     */
    public function loadHTML($path)
    {

        $doc = new DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTMLFile(APP . "uploads/$path");
        return $doc->saveHTML();
    }

    /**
     * Inserisce i dati nei placeholder ma senza toccare il vero body
     * 
     * @param body: corpo di testo da cambiare
     * @param placeholder: elemento da sostituire
     * @param sobstitute: dato da inserire al posto del placeholder
     */
    public function setPlaceholder($body, $placeholder, $sobstitute)
    {
        return str_replace($placeholder, $sobstitute, $body);
    }

    /**
     * Aggiunge una mail alla lista dei destinatari
     * 
     * @param mail: mail della persona a cui inviare la mail
     * @param name: name della persona a cui inviare la mail
     */
    public function addAddress($email, $name = '')
    {
        $this->address[] = array('email' => $email, 'name' => $name);
    }

    /**
     * Aggiunge una mail alla lista dei cc
     * 
     * @param mail: mail della persona da aggiungere in cc
     * @param name: name della persona da aggiungere in cc
     */
    public function addCC($email)
    {
        $this->cc[] = array('email' => $email);
    }

    /**
     * Cancella tuti i cc e i destinatari
     */
    public function clearRecipients()
    {

        $this->cc = array();
        $this->address = array();
        $this->mail->ClearAddresses();
        $this->mail->ClearCCs();
    }

    /**
     * Chiude la connessione smtp della mail
     */
    public function close()
    {
        $this->mail->SmtpClose();
    }

    /**
     * Invia la mail a tutti gli indirizzi inseriti e a tutti i cc inseriti tramite le credenziali volute
     * 
     * @return 2: nessun utente a cui inviare, 1 corretto, 0 errore
     */
    public function sendMail($body)
    {
        global $appsec;

        if (!empty($this->address) && !empty($body) && !empty($this->subject)) {

            foreach ($this->address as $a) {
                $this->mail->addAddress($a['email'], $a['name']);
            }

            if (!empty($this->cc)) {
                foreach ($this->cc as $cc) {
                    $this->mail->addCC($a['email']);
                }
            }

            $this->mail->Subject = $this->subject;
            $this->mail->MsgHTML($body);
            $result = (int) $this->mail->Send();

            if ($result)
                foreach ($this->address as $a)
                    $appsec->writeLog("mail to [{$a['email']}]: SUCCESS", "mailer");
            else
                foreach ($this->address as $a)
                    $appsec->writeLog("mail to [{$a['email']}]: ERROR", "mailer");
            $this->clearRecipients();

            return $result;
        } else
            return 2;
    }

    /**
     * Invia la mail a tutti gli indirizzi inseriti tramite le credenziali volute
     * 
     * @param recipients: array('name' => nome OPZIONALE , 'email' => email)
     * @param subject: oggetto del messaggio 
     * @param body: corpo del messaggio da inviare 
     * @param server: true setta il server predefinito oppure no
     */
    public function quickMail($recipients, $subject, $body, $server = false)
    {
        if ($server)
            $this->setServer();

        $this->setSubject($subject);

        foreach ($recipients as $r) {
            $this->addAddress($r['email'], $r['name']);
        }

        $send = $this->sendMail($body);

        return $send;
    }

    /**
     * Invia una mail multipla a più persone
     * 
     * @param body: corpo email da inviare
     * @param recipients: array('name' => nome OPZIONALE , 'email' => email)
     * @param subject: oggetto della mail
     * @param placeholder: array con le stringhe da sostiture, una per utente, la chiave dev'essere la mail dell'utente
     *        :array(email1-> array( placeholder -> dato da sostituire))
     * @param server: true setta il server predefinito oppure no
     */
    public function quickMultiple($body, $recipients, $subject, $placeholder = array(), $server = false)
    {
        global $appsec;

        $out = true;
        if ($server)
            $this->setServer();

        foreach ($recipients as $r) {

            if (!empty($r['name']))
                $sendbody = $this->setPlaceholder($body, '[NAME]', $r['name']);
            $sendbody = $this->setPlaceholder(isset($sendbody) ? $sendbody : $body, '[EMAIL]', $r['email']);

            if (isset($placeholder[$r['email']]))
                foreach ($placeholder[$r['email']] as $place => $sob)
                    $sendbody = $this->setPlaceholder($sendbody, $place, $sob);
            $return = $this->quickMail(array(array('name' => isset($r['name']) ? $r['name'] : '', 'email' => $r['email'])), $subject, $sendbody);
            $out = !$return ? $return : $out;
        }
        return $out;
    }
}
