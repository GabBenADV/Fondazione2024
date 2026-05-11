<?php
/**
 * AdminCP Class
 * 
 * Questa classe viene utilizzata per gestire le funzioni di base di AdminCP
 * 
 * @author Angellaro Nicolò
 * @author Facchin Stefano
 * @author Spadafora Simone
 * 
 * @version 0.01 
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class AdminCP
{
    public $do = null;      // categoria attiva
    public $module = null;  // modulo attivo
    public $action = null;  //L'azione richiamata (vuoto se l'azione è quella di default)

    public $title = null;   // titolo della view
    public $controller = null; // controller della view

    public $admincp_language;

    private $sections = array();

    public $msgs = array(); // array che contiene messaggi

    public function __construct($scriptOnly = false)
    {
        global $langs;

        $this->admincp_language = $langs->admincp_lang;

        $this->getDo();
        $this->getAction();

        if (!is_null($this->do) && !$scriptOnly) {
            $this->loadManifest();
        }
    }

    /**
     * AdminCP::getDo()
     */
    private function getDo()
    {
        // da view AdminCP
        if (isset($_GET['do'])) {
            $do = ((string) $_GET['do']) ? (string) $_GET['do'] : false;
            $this->do = sanitize($do);
            if (isset($_GET['module'])) {
                $this->module = sanitize($_GET['module']);
            }
        }

        // da chiamata AJAX
        elseif (isset($_POST['realcontroller'])) {
            $do = ((string) $_POST['realcontroller']) ? (string) $_POST['realcontroller'] : false;
            $this->do = sanitize($do);

            if (isset($_POST['module']))
                $this->module = sanitize($_POST['module']);
        }
    }

    /**
     * AdminCP::getAction()
     */
    private function getAction()
    {
        if (isset($_GET['action'])) {
            $action = ((string) $_GET['action']) ? (string) $_GET['action'] : false;
            $this->action = sanitize($action);
        }
    }

    /**
     * AdminCP::loadManifest()
     * 
     * Legge il manifest del modulo e ne carica componenti
     */
    private function loadManifest()
    {
        global $db, $core, $cache;
        require_once("cache.class.php");
        
        if ($core->use_cache) {
            $data = $cache->getCache("{$this->do}-xml");

            if ($data !== false)
                $modules = simplexml_load_string($data);
            else 
            {
                if (file_exists(ADMINVIEWSPATH . $this->do . '/manifest.xml')) {
                    $modules = simplexml_load_file(ADMINVIEWSPATH . $this->do . '/manifest.xml');
                    $cache->setCache("{$this->do}-xml", $modules->asXML());
                } 
                else
                    throw new Exception('File manifest.xml non trovato.');
            }
        } 
        else {
            if (file_exists(ADMINVIEWSPATH . $this->do . '/manifest.xml'))
                $modules = simplexml_load_file(ADMINVIEWSPATH . $this->do . '/manifest.xml');
            else
                throw new Exception('File manifest.xml non trovato.');
        }

        // recupero il modulo da caricare
        if (!is_null($this->module))
            $module = $modules->xpath('*[@name="' . $this->module . '"]');
        else
            $module = $modules->xpath('*[@name="default"]');

        $module = $module[0];

        // leggo in sequenza le informazioni
        $this->title = (string) $module->title[0]['texttype'] === 'label' ? getLabel((string) $module->title[0], true) : (string) $module->title[0];

        // carico il controller
        $controller_file = (string) $module->controller[0]['file'];
        $controller_name = (string) $module->controller[0];
        if (file_exists(LIB . $controller_file)) {
            require_once(LIB . $controller_file);
            $this->controller = new $controller_name();
        }

        // carico la view
        $view_file = (string) $module->view[0]['file'];
        if (file_exists(ADMINVIEWSPATH . $this->do . '/' . $view_file))
            include(ADMINVIEWSPATH . $this->do . '/' . $view_file);

        // per ogni sezione carico le informazioni
        foreach ($module->sections[0] as $section) {
            // nome sezione e inizializzazione array
            $name = (string) $section['name'];
            $this->sections[$name] = array();

            // inserisco lock nella pagina, se selezionato la tabella solo sulla tabella altrimenti anche il parametro in get con nome id
            $this->sections[$name]['locks'] = array(
                'table' => isset($section['table']) ? (string) $section['table'] : null,
                'id' => isset($section['id']) ? (string) $section['id'] : null
            );

            // informazione
            $this->sections[$name]['info'] = array(
                'text' => (string) $section->info[0]['texttype'] === 'label' ? getLabel((string) $section->info[0], true) : (string) $section->info[0],
                'required' => (string) $section->info[0]['required']
            );

            // sottotitolo
            $this->sections[$name]['subtitle'] = (string) $section->subtitle[0]['texttype'] === 'label' ? getLabel((string) $section->subtitle[0], true) : (string) $section->subtitle[0];

            // pulsanti
            $this->sections[$name]['buttons'] = array();
            if (!empty($section->buttons[0]))
                foreach ($section->buttons[0] as $button) {
                    $buttonData = array(
                        'label' => (string) $button['texttype'] === 'label' ? getLabel((string) $button, true) : (string) $button,
                        'type' => (string) $button['buttontype'],
                        'class' => (string) $button['class'],
                        'params' => isset($button['params']) ? (string) $button['params'] : null,
                        'link' => isset($button['link']) ? (string) $button['link'] : null
                    );
                    
                    if (isset($button['action']))
                        $buttonData['action'] = (string) $button['action'];
                    if (isset($button['classname']))
                        $buttonData['classname'] = (string) $button['classname'];

                    $this->sections[$name]['buttons'][] = $buttonData;
                }

            // componenti aggiuntivi da richiamare nella sezione
            $this->sections[$name]['components'] = array();
            if (isset($section->components))
                foreach ($section->components[0] as $component)
                    $this->sections[$name]['components'][] = (string) $component;

            // funzione da richiamare
            $this->sections[$name]['function'] = (string) $section->function[0];
        }
    }

    /**
     * AdminCP::dispatch()
     * 
     * DISPATCHER
     * Idea di base:
     * - La variabile viewSettings è globale perché arriva direttamente dalla view
     * - In testa alla view viene inserito un array con tutte le caratteristiche necessarie a generare la view (bottoni, sottotitoli ecc.)
     * - La dispatcher verifica la action, se presente, e lancia le funzioni necessarie a generare la view
     * - Deve esserci una predisposizione per leggere anche le includes
     */
    public function dispatch()
    {
        global $locks;

        if (!is_null($this->action) && is_null($this->do))
            die('Manca la DO!');
        else {
            // verifico se è presente la action; se non lo è, seleziono l'azione di default
            $action = !is_null($this->action) ? $this->action : 'default';

            if (!isset($this->sections[$action]))
                die('L\'azione non è prevista!');

            $data = $this->sections[$action];

            // aggiungo il controllo di lock della tabella e ipotetico record
            if (!empty($data['locks']['table'])) {
                $return = $locks->lockRecord($data['locks']['table'], (!empty($data['locks']['id']) ? $_GET[$data['locks']['id']] : null));
                if (!$return['allow']) {
                    print $this->response('process',  str_replace('NOME', $return['name'], getLabel('_LO_LOCKED', true)), null, null, true);
                    return;
                }
            }

            // sottotitolo e bottoni
            if (isset($data['subtitle']) || isset($data['buttons']))
                showSubtitle($data['subtitle'], $data['buttons']);

            // alert informativo
            if (isset($data['info']))
                showInfo($data['info']['text'], $data['info']['required']);

            // componenti
            if (isset($data['components']))
                foreach ($data['components'] as $c)
                    include(ADMINVIEWSPATH . 'admincp/' . $c . '.view.php');

            // richiamo la funzione
            if (is_callable($data['function']))
                $data['function']();
        }
    }

    # GESTIONE MESSAGGI

    /**
     * AdminCP::msgStatus()
     */
    public function msgStatus()
    {
        if (!empty($this->msgs)) {
            echo json_encode(array('result' => false, 'msg' => $this->msgs));
            $this->msgs = array();
        } 
        else
            echo json_encode(array('result' => true, 'msg' => ''));
    }

    /**
     * AdminCP::response()
     * 
     * Create and return JSON message after process data
     *
     * @param type: type of message: success|error|process
     * @param msg: text of message
     * @param url: (OPTIONAL) url you need to open and where you wanna show message
     * @param ret: (OPTIONAL) optional data you want to send
     * @param self: (OPTIONAL) indicate a self date output
     */
    function response($type, $msg, $url = null, $ret = null, $self = false)
    {
        switch ($type) {
            case 'success':
                $type = 'alert-success';
                break;
            case 'error':
                $type = 'alert-danger';
                break;
            case 'process':
                $type = 'alert-warning';
                break;
        }
        if (!is_null($url)) {
            $_SESSION['msg'] = json_encode(array('type' => $type, 'msg' => html_entity_decode($msg, ENT_QUOTES)));
            $type = 'redirect';
            $msg = $url;
        } 
        else
            $msg = html_entity_decode($msg, ENT_QUOTES);

        $return_data = json_encode(array('type' => $type, 'msg' => $msg, 'ret' => $ret));
        if ($self) { 
        ?>
            <script>
                showResponse(<?= $return_data ?>);
            </script>
        <?php 
        } 
        else
            echo $return_data;
    }

    #END GESTIONE MESSAGGI

    /**
     * AdminCP::checkPostData()
     * 
     * Controlla i dati in post secondo l'array che viene passato
     *
     * @param df: un array con: campo e tipologia di controllo suddiviso con |
     * 
     * Tipologie Controllo required, email, number, file
     */
    function checkPostdata($df)
    {
        foreach ($df as $field => $checks) {
            $pfield = paranoia($field);
            $checks = explode("|", $checks);
            foreach ($checks as $c) {
                switch ($c) {
                    case "required":
                        if (empty($_POST[$field])) {
                            $this->msgs[$pfield] = getLabel('_REQUIRED_FIELD');
                            break 2;
                        }
                        break;

                    case "email":
                        if (!empty($_POST[$field]))
                            if (!filter_var($_POST[$field], FILTER_VALIDATE_EMAIL)) {
                                $this->msgs[$pfield] = getLabel('_INVALID_FIELD');
                                break 2;
                            }
                        break;

                    case "link":
                        if (!empty($_POST[$field]))
                            if (!filter_var($_POST[$field], FILTER_VALIDATE_URL)) {
                                $this->msgs[$field] = getLabel('_INVALID_FIELD');
                                break 2;
                            }
                        break;

                    case "file":
                        if (empty($_FILES[$field]) || empty($_FILES[$field]['name'])) {
                            $this->msgs[$pfield] = getLabel('_REQUIRED_FIELD');
                            break 2;
                        }
                        break;

                    case "number":
                        if (!empty($_POST[$field]))
                            if (!is_numeric($_POST[$field])) {
                                $this->msgs[$pfield] = getLabel('_INVALID_FIELD');
                                break 2;
                            }
                        break;
                }
            }
        }
    }
}
