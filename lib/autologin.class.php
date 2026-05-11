<?php

/**
 * Autologin
 * Gestisce l'autenticazione automatica
 * Versione originale: CW
 * Assogas - 2015-01-20
 */

class Autologin
{
    protected $cookie_name = 'auth';
    protected $status = null;

    private $session = null;

    public function __construct($external = false)
    {
        /* Per evitare conflitti con la gestione utenti dell'AdminCP,
         * gestiamo tutto in un sottoinsieme della sessione. Per evitare
         * casini, facciamo un puntatore e bon, così è più flessibile! */
        if (!$external) {
            if (!isset($_SESSION['member']))
                $_SESSION['member'] = array();

            $this->session = &$_SESSION['member'];

            $this->status = $this->authenticationCheck();
        }
        
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function authenticationCheck()
    {

        // Effettua la pulitura dei token
        $this->cleanTokens();

        // Esegue la logica di autenticazione
        $status = $this->newAuthenticationLogic();

        // Se sono autenticato e ho il cookie vedo di estenderne la validità
        if ($status > 0 && isset($this->session['forever']) && $this->session['forever'] === 'andever' && !empty($_COOKIE[$this->cookie_name])) {
            $this->setLoginCookie($_COOKIE[$this->cookie_name]);
        }

        return $status;
    }

    public function logout()
    {
        $this->unsetLoginCookie();
        $this->unsetSession();
    }

    /**
     * Nuovo sistema di autenticazione tramite token via GET, token in cookie o accesso normale
     * Implementato 2014-04-22
     * 2014-04-29: modificato logica ora non più esclusiva
     * @return integer: 0: non autenticato, 1: autenticato, -1: nome utente o password errati; -2: utente disattivato
     */
    private function newAuthenticationLogic()
    {
        global $core, $db;

        $status = 0;

        // CASO A: sessione già attiva
        if ($status === 0 && !empty($this->session['uid']) && !isset($_POST['redirect'])) {
            $status = 1;
        }

        // CASO B: ingresso da dispositivo registrato
        if ($status === 0 && !empty($_COOKIE[$this->cookie_name])) {
            $status = $this->authByToken($_COOKIE[$this->cookie_name]);
        }

        // CASO C: ingresso dal form di login
        if ($status === 0 && !empty($_POST['username']) && !empty($_POST['password'])) {
            $remember_device = (isset($_POST['forever']) && $_POST['forever'] == 'andever') ? true : false;
            $status = $this->authByLogin($_POST['username'], $_POST['password'], $remember_device);

            if ($status > 0 && !empty($_POST['redirect'])) {
                header("location: " . $core->siteurl . $_POST['redirect']);
            }
        }

        // CASO 3: ingresso con token (LazyLogin)
        if ($status === 0 && !empty($_GET['token'])) {
            $status = $this->authByToken($_GET['token'], true);
        }

        return $status;
    }

    /**
     * Esegue il controllo di autenticazione dal token
     * @param string $token
     * @param boolean $lazy: se true il token non è valido per l'accesso all'admincp
     * @return integer: 0 non autenticato, 1 autenticato
     */
    private function authByToken($token, $lazy = false)
    {
        global $core, $db, $appsec;

        $mysql_safe['token'] = $db->escape($token);

        $sql = "SELECT fk_utente_id, token FROM autologin WHERE token='$mysql_safe[token]' AND (scadenza IS NULL OR scadenza >= NOW()) LIMIT 1";
        $session = $db->query($sql);

        if (count($session) != 1) {
            return 0;
        }

        $session = $session[0];

        $this->updateToken($session['fk_utente_id'], $session['token']);

        // Segno nei log che un utente è entrato tramite token
        $session_lazy_message = ($lazy ? 'con sessione lazy' : '');
        //$appsec->writeLog("[Token: $token, uid: $session[fk_utente_id]] Autenticato con successo $session_lazy_message.", 'autologin');

        return $this->authenticate($session['fk_utente_id'], false, $lazy);
    }

    /**
     * Esegue il controllo di autenticazione attraverso le credenziali
     * @param string $username
     * @param string $password
     * @param boolean $remember_device: ricorda il dispositivo
     * @return integer: 0 non autenticato, 1 autenticato
     */
    private function authByLogin($username, $password, $remember_device)
    {
        global $core, $db;

        $username = $db->escape($username);
        $password = $db->escape($password);

        $sql = "SELECT ID as id, active FROM {$core->t_fe_users} WHERE username='$username' AND password=SHA1('$password') LIMIT 1";
        $utente = $db->query($sql);

        if (count($utente) != 1) {
            return -1;
        }

        $utente = $utente[0];

        if (!$utente['active']) {
            return -2;
        }

        return $this->authenticate($utente['id'], $remember_device);
    }

    /**
     * Autentica (per davvero)
     * @param integer $uid: id utente;
     * @param boolean $remember_device: se vero registra il token e crea il cookie sul dispositivo
     * @throws Exception
     * @return boolean
     */
    private function authenticate($uid, $remember_device = false)
    {
        global $core, $db;

        $sql = "SELECT * FROM {$core->t_fe_users} WHERE id=$uid LIMIT 1";
        $userdata = $db->query($sql);

        if (count($userdata) != 1) {
            throw new Exception("Utente '$uid' non trovato.");
            return 0;
        }

        $userdata = $userdata[0];

        $data = array('lastip' => $_SERVER['REMOTE_ADDR'], 'lastlogin' => date('Y-m-d H:i:s'));

        $db->update($core->t_fe_users, $data, "id=$uid");

        $this->setLoginSession($userdata);

        if ($remember_device) {
            $this->setLoginCookie();
        }

        // Loggo l'accesso
        //$core->logAccessi($uid);

        return 1;
    }

    /**
     * Questa funzione permette di autenticare l'utente passando direttamente l'ID
     * ATTENZIONE: questa funzione deve essere usata solo per usi interni di debug!
     * @param integer $uid: user id
     */
    public function impersonateById($uid)
    {
        global $core, $db;

        $sql = "SELECT * FROM {$core->t_fe_users} WHERE id=$uid LIMIT 1";
        $row = $db->query($sql);

        $this->unsetSession();
        $this->setLoginSession($row);
    }


    /**
     * Imposta l'accesso in sessione
     * @param recordset $row: dati dalla tabella utenti
     * @param boolean $lazy: se vero richiede la password per accedere all'admincp
     */
    private function setLoginSession($row)
    {
        global $langs, $db;

        $this->session['uid'] = $row['id'];
        $this->session['data'] = $row;

        if ((isset($_POST['forever']) && $_POST['forever'] === 'andever') || (isset($_COOKIE[$this->cookie_name]))) {
            $this->session['forever'] = 'andever';
        }

        //$this->session['lazy'] = $lazy;
        $this->session['change_password'] = is_null($row['password']);

        // Carico i dati dell'utente
        $langs->frontend_lang = $row['lang'];
        setcookie('SITE_LANG', $langs->frontend_lang);
    }

    /**
     * Se il token non è specificato lo genera, lo registra sul db e crea il cookie corrispondente,
     * altrimenti aggiorna il cookie e aggiorna i dati utente sul db
     * @param string $token
     * @return boolean
     */
    private function setLoginCookie($token = null)
    {
        global $debug;

        try {
            $expire = time() + 60 * 60 * 24 * 30; //un mese

            if (is_null($token)) {
                $token = $this->createToken($this->session['uid'], 'session');
            } else {
                $this->updateToken($this->session['uid'], $token);
            }

            //ATTENZIONE: bisognerebbe settare anche il dominio ma su explorer il cookie non viene salvato con il dominio specificato quindi non lo metto
            if (!setcookie($this->cookie_name, $token, $expire)) {
                throw new Exception("Errore del cookie");
            }
        } catch (Exception $e) {
            if ($debug->DEBUG)
                print $e->getMessage();
            else
                return false;
        }
    }

    /**
     * Chiudo la sessione per l'utente corrente.
     */
    private function unsetSession()
    {
        $this->session = array();
        session_destroy();
    }

    /**
     * Imposta il cookie affinché il browser lo possa eliminare con garbage collector.
     * Attenzione che la pagina di logout deve attendere qualche secondo affinché il browser possa avviare il GC
     * e distruggere il cookie in tranquillità.
     */
    private function unsetLoginCookie()
    {
        global $core, $db;

        /* if(!empty($_COOKIE[$this->cookie_name])){
            $token = $db->escape($_COOKIE[$this->cookie_name]);

            //$db->delete(autologin, "fk_utente_id=$this->session[uid] AND token='$token'");
            $this->revokeToken($this->session['uid'], $token);
        } */
        $this->revokeToken($this->session['uid']);
        // Il cookie viene settato nel passato per cancellarlo immediatamente o alla chiusura del browser
        setcookie($this->cookie_name, "", time() - 3600);
    }

    /**
     * Prepara l'accesso per un nuovo utente
     * @param integer $uid: user id
     * @return string: token generato
     */
    public function addNewUser($uid)
    {
        global $core, $db, $appsec;

        $scadenza = date("Y-m-d H:i:s", time() + 604800); // 7 giorni

        $token = $this->createToken($uid, 'recovery', $scadenza);

        $db->update($core->utentiTable, array('password' => 'null'), "id=$uid");

        return $token;
    }

    /**
     * Restituisce un token valido per la lettura delle newsletter per l'utente specificato.
     * Se non esiste lo crea.
     * @param interger $user_id: user id
     * @return string: token
     */
    public function getNewsletterUserToken($user_id)
    {
        global $core, $db, $appsec;

        // Guardo se esiste un token dell'utente per le newsletter che non sia scaduto
        $sql = "SELECT token FROM autologin WHERE fk_utente_id=$user_id AND tipo='newsletter' AND (scadenza IS NULL OR scadenza >= NOW()) LIMIT 1";
        $token = $db->query($sql);

        if (is_array($token) && count($token) === 1) {
            return $token[0]['token'];
        }

        // Non l'ho trovato quindi lo creo
        return $this->createToken($user_id, 'newsletter');
    }

    /**
     * Crea il token
     * @param integer $user_id: id utente
     * @param enum $tipo: session, newsletter, recovery
     * @param string $scadenza: opzionale, data nel formato "Y-m-d H:i:s"
     * @return string: token generato
     */
    public function createToken($user_id, $tipo, $scadenza = null)
    {
        global $db, $appsec;

        do {
            // Genero il token (32 caratteri)
            $token = sha1(uniqid(rand(), true));

            // Controllo che il token sia unico prima di procedere
            $token_unico = $db->select('autologin', 'A', "token='$token'", 'token');
            if ($token_unico == 0) {
                break;
            }
        } while (0);

        $data = array(
            'fk_utente_id' => $user_id,
            'token' => $token,
            'tipo' => $tipo,
            'data' => 'now()',
            'ip' => $_SERVER['REMOTE_ADDR'],
            'browser' => $_SERVER['HTTP_USER_AGENT'],
            'scadenza' => !is_null($scadenza) ? $scadenza : 'null'
        );

        $db->insert('autologin', $data);

        //$appsec->writeLog("[Token: $token, uid: $user_id ] Nuovo token di '$tipo' generato.", 'autologin');

        return $token;
    }

    /**
     * Aggiorna il token con i dati di navigazione
     * @param integer $user_id: id utente
     * @param string $token: token da aggiornare
     */
    private function updateToken($user_id, $token)
    {
        global $core, $db;

        $data = array(
            'ip' => $_SERVER['REMOTE_ADDR'],
            'browser' => $_SERVER['HTTP_USER_AGENT'],
            'attivo' => "now()"
        );

        $db->update('autologin', $data, "fk_utente_id=$user_id AND token='$token'");
    }

    /**
     * Revoca ed elimina i token indicati
     * @param integer $user_id: lo user id è sempre richiesto
     * @param string $token: opzionale, token da rimuovere
     * @param enum $tipo: opzionale: session, newsletter, recovery
     * @return integer: numero di token revocati
     */
    public function revokeToken($user_id, $token = null, $tipo = null)
    {
        global $core, $db, $appsec;

        $filter = "fk_utente_id=$user_id";

        if (!is_null($token)) {
            $filter .= " AND token='$token'";
        }

        if (!is_null($tipo)) {
            $filter .= " AND tipo='$tipo'";
        }

        // Lo so che è più facile fare una delete e via, ma voglio segnarmi tutti i token revocati. Massima sicurezza :)
        $sql = "SELECT fk_utente_id, token FROM autologin WHERE $filter";
        $tokens = $db->query($sql);

        if (is_array($tokens)) {
            foreach ($tokens as $token) {
                $db->delete('autologin', "token='$token[token]'");
            }

            return count($tokens);
        }

        return 0;
    }

    /**
     * Pulisce i token scaduti
     */
    private function cleanTokens()
    {

        global $db;

        $sql = "SELECT fk_utente_id, token, scadenza FROM autologin WHERE scadenza < NOW()";
        $tokens = $db->query($sql);

        if (is_array($tokens)) {
            foreach ($tokens as $token) {
                $db->delete('autologin', "token='$token[token]' AND fk_utente_id=$token[fk_utente_id]");
            }
        }
    }
}
