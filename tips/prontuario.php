<?php
	/**
	 * ADMINCP3
	 * PRONTUARIO PER FUNZIONI E LORO SPIEGAZIONE NEL DETTAGLIO
	 */

	  interface Forms{

		  /**
		   * createInput - Crea un input di testo
		   * @param  string  $type           il tipo di input (text, email, password, number...)
		   * @param  string  $name           il nome dell'input
		   * @param  string  $label          l'etichetta che si vuole attribuire all'input
		   * @param  boolean $required       true = obbligatorio, false = facoltativo
		   * @param  mixed   $value          il valore che si vuole assegnare di default
		   * @param  string  $furtherClasses altre classi da attribuire all'input
		   * @param  mixed   $tooltip        se compilato, genera un tooltip
		   * @param  integer $dimension      dimensione in colonne
		   */

		  function createInput($type, $name, $label, $required = false, $value = null, $furtherClasses = null, $tooltip=false, $dimension = 4);

		  /**
		   * createSelect - Crea un selettore
		   * @param  boolean $multiple      true = è un selettore multiplo, false = selettore singolo
		   * @param  string  $name          il nome del selettore
		   * @param  string  $label         l'etichetta che si vuole attribuire al selettore
		   * @param  boolean $required      true = obbligatorio, false = facoltativo
		   * @param  array   $dataSet       l'array associativo valore - etichetta per creare il selettore
		   * @param  mixed   $selectedValue il valore di default
		   * @param  mixed   $tooltip       se compilato, genera un tooltip
		   * @param  integer $dimension     dimensione in colonne
		   */

		  function createSelect($multiple = false, $name, $label = null, $required = false, $dataSet, $selectedValue = null, $tooltip = false, $dimension = 4);

		  /**
		   * createSwitch - Crea una checkbox singola (sotto forma di switch)
		   * @param  string  $name      il nome della checkbox
		   * @param  string  $label    	l'etichetta che si vuole attribuire alla checkbox
		   * @param  mixed   $value     il valore della checkbox
		   * @param  boolean $checked   true = spuntato, false = altrimenti
		   * @param  mixed   $tooltip   se compilato, genera un tooltip
		   * @param  integer $dimension dimensione in colonne
		   */

		  function createSwitch($name, $label, $value = 1, $checked = false, $tooltip=false, $dimension = 2);

		  /**
		   * createRadioButtons - Crea un set di radio buttons
		   * @param  string  $name      	il nome della checkbox
		   * @param  string  $label    		l'etichetta che si vuole attribuire alla checkbox
		   * @param  array   $dataSet       l'array associativo valore - etichetta per creare il set di radio buttons
		   * @param  mixed   $selectedValue il valore selezionato
		   * @param  mixed   $tooltip       se compilato, genera un tooltip
		   * @param  integer $dimension     dimensione in colonne
		   */

		  function createRadioButtons($name, $label, $dataSet = null, $selectedValue = null, $tooltip=false, $dimension = 10);

		  /**
		   * createCheckboxSet - crea un set di checkbox
		   * @param  string  $name      	 il nome del set
		   * @param  string  $label    		 l'etichetta che si vuole attribuire alla checkbox
		   * @param  array   $dataSet        l'array associativo valore - etichetta per creare il set di checkbox
		   * @param  array   $selectedValues l'array di valori selezionati
		   * @param  mixed   $tooltip        se compilato, genera un tooltip
		   * @param  integer $dimension      dimensione in colonne
		   */

		  function createCheckboxSet($name, $label, $dataSet = null, $selectedValues = null, $tooltip=false, $dimension = 10);

		  /**
		   * createTinyMCE - crea un editor di testo
		   * @param  string  $name      il nome dell'editor
		   * @param  string  $label     l'etichetta che si vuole attribuire all'editor
		   * @param  string  $body      il corpo del testo (in HTML)
		   * @param  mixed   $tooltip   se compilato, genera un tooltip
		   * @param  integer $dimension dimensione in colonne
		   */

		  function createTinyMCE($name, $label, $body = null, $tooltip=false, $dimension = 10);

		  /**
		   * createTokenInput - crea un input con autocompletamento
		   * @param  string  $name           il nome dell'input
		   * @param  string  $label          l'etichetta che si vuole attribuire all'input
		   * @param  string  $url            l'URL che soddisfa la query
		   * @param  string  $placeholder    il placeholder dell'input
		   * @param  string  $hint           il suggerimento da visualizzare
		   * @param  array   $selectedValues l'array di valori selezionati
		   * @param  integer $maxEntries     il numero massimo di valori selezionabili
		   * @param  mixed   $tooltip   	 se compilato, genera un tooltip
		   * @param  integer $dimension      dimensione in colonne
		   * @return [type]                  [description]
		   */

		  function createTokenInput($name, $label, $url = null, $placeholder = null, $hint = null, $selectedValues = null, $maxEntries = 1, $tooltip = false, $dimension = 4);

		  /**
	       * createFileInput - creare un input di inserimento file
		   * @param  string  $name 			il nome dell'input
	       * @param  string  $label			l'etichetta che si vuole attribuire all'input
	       * @param  integer $max_size 		dimensione massima file, attualmente è bloccata a 10MB
	       * @param  string  $accept        null-> tutti i tipi di file, 'image' -> tutti i file immagine, 'audio' -> Tutti gli audio, 'video' -> Solo video
		   * @param  mixed   $tooltip   	se compilato, genera un tooltip
	       * @param  integer $img_w			larghezza massima immagine
		   * @param  integer $img_h 		altezza massima immagine
	       */
	      function createFileInput($name, $label=null, $required = true, $max_size=10000000, $accept=null, $tooltip=false, $dimension = 6, $img_w = null, $img_h = null);

		  /**
	       * createCropImage - crea un contenitore per immagini croppate
		   * @param  string  $name 			il nome dell'input
	       * @param  string  $label			l'etichetta che si vuole attribuire all'input
	       * @param  integer $width_crop    lunghezza da ritagliare
	       * @param  integer $height_crop   altezza da ritagliare
	       * @param  integer $img_size      peso massimo foto, attualmente impostato su 10MB
	       * @param  string  $folder        cartella immagine da caricare
	       * @param  mixed   $tooltip		se compilato, genera un tooltip
	       * @param  string  $selected_img  URL immagine selezionata precedentemente
	       */
	      function createCropImage($name, $label, $width_crop = 200, $height_crop = 200, $folder = '', $selected_img = '', $tooltip = false, $img_size = 10000000, $alt = false);

		  /**
		   * createPhotogallery - crea una photogallery per la tabella richiesta
		   * @param  string  $section    la tabella per cui si vuole inserire la photogallery
		   * @param  integer $id         l'id del record della tabella da richiamare
		   * @param  integer $max_size   peso massimo delle immagini
		   * @param  integer $max_width  larghezza massima per le immagini
		   * @param  integer $max_height altezza massima per le immagini
		   */

		  function createPhotogallery($section, $id, $max_size=10000000, $max_width=null, $max_height=null);

		  /**
		   * createAttachments - crea una sezione per gli allegati
		   * @param  string  $fk_table_id  tabella per il link degli allegati
		   * @param  string  $column       colonna utilizzata
		   * @param  mixed   $fk_record_id id del record
		   * @param  integer $max_size     peso massimo delle immagini
		   * @param  mixed   $cats         stringa per le categorie di allegato
		   */

		  function createAttachments($fk_table_id, $column, $fk_record_id, $max_size=10000000, $cats=false);

		  /**
	  	   * formController - richiama il controller per l'elaborazione del form
	  	   * @param  string  $classname  nome del controller
	  	   * @param  string  $action     azione da selezionare per l'elaborazione del form
	  	   * @param  string  $validate   specifica se il form è da validare con la funzione validate() presente nella form
	  	   * @param  array   $args		 parametri opzionali
	  	   * @param  string  $form_id    nome del form
	  	   * @param  boolean $progress   definisce se utilizzare o no una progressbar
	  	   */

		  function formController($classname, $action, $validate = true, $args = array(), $form_id = "admin_form", $progress=false);

	  }

	  interface Tables{

		  /**
	       * getDataTableScript - crea lo script per le datatables
	       * @param  string  $table 		tabella da ordinare
	       * @param  string  $sorting		riga da ordinare sempre
	       * @param  array   $disableord 	array di indici di colonne non ordinabili
	       * @param  integer $perpage 		seleziona uno specifico numero di occorrenze per pagina
	       */

		  function getDataTableScript($table, $sorting = '0:asc', $disableord= null, $perpage=null);

		  /**
		   * createAction - crea un'azione per la riga della tabella
		   * @param  string $type           internal - azione all'interno della view
		   * 								external - azione in un'altra view
		   * 								link - URL esterno ad AdminCP
		   * 								js - azione javaScript
		   * 								modal - apre un modal
		   * @param  string $action         azione evocata dal pulsante
		   * @param  mixed  $params         se stringa, indica l'id del record su cui intervenire, altrimenti array chiave/valore per i parametri del link
		   * @param  string $icon           l'icona da impiegare per l'azione
		   * @param  mixed  $tooltip        se compilata, genera un tooltip
		   * @param  string $furtherClasses una stringa di classi aggiuntive per l'azione
		   * @param  string $do             la view di AdminCP per il link esterno
		   */

		  function createAction($type = 'internal', $action = null, $params = null, $icon = null, $tooltip = null, $furtherClasses = null, $do=null);

		  /**
		   * getCheckIcon - utility per colonne sì/no
		   * @param  boolean $flag   valore del 
		   * @param  boolean $alsoNo [description]
		   */

		  function getCheckIcon($flag, $alsoNo=false);
	  }

	  interface Mailer{
		  /**
		   * Classe presente nella lib per permettere l'invio delle mail in modo rapido e veloce
		   * Nel costruttore si puo selezionare il fatto che sia necessario un debug SMTP per vedere gli errori
		   * Questa classe contiene metodi sigoli per creare delle mail personalizzate in tutto oppure delle funzioni autocostruite 
		  */

		  /**
		   * setFrom - settare il mittente del messaggio
		   * @param  string $email  email del mittente del messaggio, in caso non ci sia, viene messo quello di default
		   * @param  string $name nome del mittente, se esiste
		   */
		  function setFrom($email=false, $name = '');

		  /**
		   * setServer - setta la mail come server smtp prendendo i dati dalla core
		   */
		  function setServer();

		  /**
		   * setSubject - setta l'oggetto della mail da inviare
		   * @param  string $value mettere il valore come oggetto della mail
		   */
		  function setSubject($value);

		  /**
		   * loadHTML - ritorna html di un file, pensando a mail con pagina html può risultare utile 
		   * @param  string $path percorso del file nella cartella uploads
		   */
		  function loadHTML($path);

		  /**
		   * setPlaceholder - metodo molto poco utile per sostituire in determinato testo, delle stringhe al posto di altro 
		   * @param  string $body testo in cui modificare delle parti
		   * @param  string $placeholder elementi,stringhe da sostituire
		   * @param  string $sobstitute dato da sostituire al posto del sostituto
		   */
		  function setPlaceholder($body, $placeholder, $sobstitute);

		  /**
		   * addAddress -  metodo che permette l'aggiunta manuale di un destinatario
		   * @param  string $email email della persona a cui inviare il messaggio
		   * @param  string $name nome dell'utente a cui inviare i dati
		   */
		  function addAddress($email, $name = '');

		  /**
		   * addCC -  metodo che permette laggiunta manuale di un cc
		   * @param  string $email email della persona a cui inviare il messaggio in cc
		   */
		  function addCC($email);

		  /**
		   * clearRecipients,close - funzioni di utiità per svuotare la lista delle persone e la chiusura della connessione  
		   */
		  function clearRecipients();
		  function close();

		  /**
		   * sendMail - permettere l'invio di una mail alle persone selezionate 
		   * @param string $body corpo della mail da inviare
		   */
		  function sendMail($body);

		  /**
		   * quickMail - permettere l'invio rapido della mail alle persone specificate
		   * @param string $recipients array('name' => nome OPZIONALE , 'email' => email) delle persone a cui inviare la mail
		   * @param string $subject oggetto del messaggio da inviare
		   * @param string $body corpo della mail da inviare a tutti
		   * @param string $server se selezionato richiama la funzione per settare il server di posta 
		   * NB. (CONSIGLIO DI COMMENTARE l'if del server NEL CASO DI SITO DOVE NON SERVA IL SERVER) 
		   */
		  function quickMail($recipients, $subject, $body, $server=false);
	  }
?>
