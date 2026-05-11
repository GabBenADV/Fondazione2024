<?php
if (!defined('_VALID_PHP')) {
    die('Direct access not allowed.');
}

class Template
{
    private $templates = 'cnt_pages_templates';
    private $id = null;
    public $structure = null;

    /**
     * Inizializzo il template nel caso ci sia un singolo template da utilizzare
     */

    public function __construct($id = null)
    {
        global $core, $db;

        if ($id != null) {
            //Carico il template
            $this->id = $id;
            $this->loadTemplate();
        }
    }

    public function getTemplates()
    {
        global $core, $db;

        return getIndexedArray($db->select($this->templates, 'A'), 'id', 'name');
    }

    /**
     * Recupera le informazioni per compilare il template
     * @param $id        l'id del template
     * @param $index     l'indice della sezione
     * @param $lang      la lingua in cui il template viene utilizzato
     * @param $mode      html = serve per ricavare il template in formato HTML, data = restituisce il template in una struttura a DB
     * @param $print     true = stampa il formato HTML, false = lo restituisce in una variabile
     * @param $data      i dati per precompilare il template
     */

    public function getTemplate($id, $index, $lang = null, $mode = 'html', $print = true, $data = null)
    {
        global $core, $db;

        if (is_null($this->id)) {
            $this->id = $id;
            $this->loadTemplate();
        }

        $folder = getValue('folder', $this->templates, "id={$id}");

        //Richiamo la struttura
        if (!is_null($this->structure)) {


            switch ($mode) {
                case 'html':
                    ob_start();
                    require_once(ADMINVIEWSPATH . 'admincp/forms.view.php');

                    //require_once(APP.'templates/slot.php');
                    if (is_array($this->structure['main']) && !empty($this->structure['main'])) {
                        foreach ($this->structure['main'] as $control) {

                            //$index = $index;

                            $name = 'blocks[' . $lang . '][' . $index . '][main][' . $control['name'] . ']';
                            $value = isset($data['main'][$control['name']]) ? $data['main'][$control['name']] : null;

                            $this->createControl($control['type'], $name, $control['label'], $control['params'], $value);
                        }
                    }

                    $i = 0;
                    foreach ($this->structure['slots'] as $slotName => $slot) {

                        printSlotHeader($slotName, $index, $i);
                        if (is_array($slot['controls']) && !empty($slot['controls'])) {

                            foreach ($slot['controls'] as $control) {

                                $name = 'blocks[' . $lang . '][' . $index . '][slots][' . $i . '][' . $control['name'] . ']';

                                switch ($control['type']) {
                                    case 'options':
                                        $optValue = $data['slots'][$i][$control['name']];
                                        printControlGroupHeader($control['label'], $name, $control['options'], $optValue);
                                        foreach ($control['options'] as $option) {
                                            //$oname = 'blocks['.$lang.']['.$index.'][slots]['.$i.']['.$option['name'].']';
                                            $active = is_null($optValue) ? $option == reset($control['options']) : paranoia($option['name']) == $optValue;
                                            printOptionHeader($name, $option['name'], $active);
                                            $value = $data['slots'][$i][$option['name']];
                                            foreach ($option['controls'] as $oc) {
                                                $ocname = 'blocks[' . $lang . '][' . $index . '][slots][' . $i . '][' . $oc['name'] . ']';
                                                $value = $data['slots'][$i][$oc['name']];

                                                $this->createControl($oc['type'], $ocname, $oc['label'], $oc['params'], $value);
                                            }
                                            printOptionFooter();
                                        }
                                        printControlGroupFooter($name);
                                        break;
                                    default:
                                        $name = 'blocks[' . $lang . '][' . $index . '][slots][' . $i . '][' . $control['name'] . ']';

                                        $value = $data['slots'][$i][$control['name']];

                                        $this->createControl($control['type'], $name, $control['label'], $control['params'], $value);
                                }
                            }
                        }

                        printSlotFooter($slotName, $slot['fixedcontent']);
                        $i++;
                    }

                    $out = ob_get_contents();
                    ob_end_clean();

                    //$out = str_replace("\r\n", '', $out);
                    if ($print) {

                        echo $out;
                    } else {

                        return $out;
                    }

                    break;
                case 'data':
                    return $this->structure;
                    break;
            }
        }
    }

    /**
     * Legge l'XML del template e lo riporta all'interno della struttura interna
     */

    private function loadTemplate()
    {

        $folder = getValue('folder', $this->templates, "id={$this->id}");
        if (file_exists(APP . 'templates/' . $folder . '/template.xml')) {
            $template = simplexml_load_file(APP . 'templates/' . $folder . '/template.xml');

            $backend = $template->backend[0];
            //var_dump($backend);
            $slots = $backend->slots[0];

            //Ricostruisco il template nella struttura dati
            foreach ($backend->control as $control) {
                $controlData = array('type' => (string)$control['type'], 'name' => (string)$control['name'], 'label' => (string)$control['label']);
                $paramList = array();
                if (isset($control->param) && !empty($control->param)) {
                    foreach ($control->param as $param) {

                        $paramList[(string)$param['name']] = (string)$param;
                    }
                }
                $controlData['params'] = $paramList;

                $this->structure['main'][$controlData['name']] = $controlData;
            }
            //ricavo informazioni dello slot
            $i = 0;
            foreach ($slots as $slot) {
                //var_dump($slot);
                $this->structure['slots'][(string)$slot['name']] = array('fixedcontent' => (bool)$slot['fixedcontent'], 'controls' => array());

                if (!empty($slot->controls[0])) {

                    foreach ($slot->controls[0] as $control) {
                        $controlData = array('type' => (string)$control['type'], 'name' => (string)$control['name'], 'label' => (string)$control['label']);

                        switch ($control['type']) {
                            case 'options':
                                //Gruppo di controlli, da gestire all'interno dello slot
                                if (!empty($control->option)) {
                                    foreach ($control->option as $option) {
                                        $optionData = array('type' => (string)$option['type'], 'name' => (string)$option['name'], 'label' => (string)$option['label']);

                                        $paramList = array();
                                        if (isset($option->param) && !empty($option->param)) {
                                            foreach ($option->param as $param) {
                                                $paramList[(string)$param['name']] = (string)$param;
                                            }
                                        }
                                        $optionData['params'] = $paramList;

                                        foreach ($option->control as $oControl) {
                                            $ocData = array('type' => (string)$oControl['type'], 'name' => (string)$oControl['name'], 'label' => (string)$oControl['label']);

                                            $paramList = array();
                                            if (isset($oControl->param) && !empty($oControl->param)) {
                                                foreach ($oControl->param as $param) {
                                                    $paramList[(string)$param['name']] = (string)$param;
                                                }
                                            }
                                            $ocData['params'] = $paramList;
                                            $optionData['controls'][$ocData['name']] = $ocData;
                                        }

                                        $controlData['options'][$optionData['name']] = $optionData;
                                    }
                                }
                                break;
                            default:

                                $paramList = array();
                                if (isset($control->param) && !empty($control->param)) {
                                    foreach ($control->param as $param) {
                                        $paramList[(string)$param['name']] = (string)$param;
                                    }
                                }
                                $controlData['params'] = $paramList;
                        }

                        $this->structure['slots'][(string)$slot['name']]['controls'][$controlData['name']] = $controlData;
                    }
                }
            }

            //Frontend
            if (!class_exists($folder)) {
                require_once(APP . 'templates/' . $folder . '/frontend.php');
            }
            $this->structure['frontend'] = new $folder();

            //Tolgo i "CDATA" per il template
            //$replacements = array('<![CDATA[', ']]');
            //$this->structure['frontend'] = str_replace($replacements, '', (string)$template->frontend[0]->htmlSource[0]);


        }
    }

    /**
     * Crea un controllo per il backend
     */

    private function createControl($type, $name, $label, $params, $value = null)
    {

        global $db;
        if (!function_exists('required')) {
            require_once(ADMINVIEWSPATH . 'admincp/functions.view.php');
        }

        switch ($type) {
            case 'text':
                createInput($type, $name, $label, false, $value);
                break;
            case 'color':
                createJSColor($name, $label, false, $value); ?>
                <script>
                     jscolor.install(document)
                </script>
                <?php break;
            case 'tinymce':
                createTinyMCE($name, $label, $value, false, 10, false);
                break;
            case 'ckeditor':
                createCKEditor($name, $label, $value);
                break;
            case 'select':
                $value = $value;
                if ($multiple = boolval($params['multiple'])) {
                    if(!empty($value)){
                        $value= explode("|", $value);
                    }
                }
                $where = !empty($params['where']) ? $params['where'] : "1=1";
                $select = !empty($params['select']) ? $params['select'] : "*";
                $dS = getIndexedArray($db->select($params['from'], 'A', $where, $select), $params['key'], $params['val']);
                createSelect($multiple, $name, $label, false, $dS, $value);

                break;
            case 'image':
                createCropImage($name, $label, $params['width'], $params['height'], 'gallery/cnt_pages/', $value, 100000000, false, 'jpeg', 1);
?>
                <script>
                    $('.slot').on('shown.bs.collapse', function() {
                        $("#upload-view-<?= paranoia($name) ?>").croppie("refresh");
                    });
                </script>
<?php
                break;
            case 'iframe':
                createInput('text', $name, $label, false, $value);
                break;
        }
    }

    public function compileFrontend($title, $data)
    {

        //Inserisco il titolo del blocco, se necessario
        //$toreplace = array('[BLOCKTITLEID]', '[BLOCKTITLE]');   
        //$replacements = array(paranoia($title), $title);
        //$this->structure['frontend'] = str_replace($toreplace, $replacements, $this->structure['frontend']);

        $parameters = array(
            'blocktitleid' => paranoia($title),
            'blocktitle' => $title
        );

        foreach ($this->structure['main'] as $control) {

            $value = isset($data['main'][$control['name']]) ? $data['main'][$control['name']] : null;

            //$this->structure['frontend'] = str_replace('['.$control['name'].']', $value, $this->structure['frontend']);
            //$parameters['']
            //var_dump($control['name']);
            //var_dump($value);
            $parameters[$control['name']] = $value;
        }
        $i = 0;
        foreach ($this->structure['slots'] as $name => $controls) {

            foreach ($controls['controls'] as $control) {
                //var_dump($control);
                $value = $data['slots'][$i][$control['name']];


                switch ($control['type']) {

                    case 'options':

                        $parameters[$control['name']] = $value;
                        if (!empty($parameters[$control['name']]))
                            foreach ($control['options'][$value]['controls'] as $oname => $oc) {

                                $ovalue = isset($data['slots'][$i][$oname]) ? $data['slots'][$i][$oname] : null;

                                $parameters[$oname] = $this->handleValue($oc['type'], $ovalue);
                            }

                        break;
                    default:
                        $parameters[$control['name']] = $this->handleValue($control['type'], $value);
                        break;
                }

                //$this->structure['frontend'] = str_replace('['.$control['name'].']', $value, $this->structure['frontend']);
            }

            $i++;
        }

        //return $this->structure['frontend'];

        return $this->structure['frontend']->printFrontend($parameters);
    }

    private function handleValue($type, $value)
    {

        switch ($type) {
            case 'image':
                if (!is_null($value)) {
                    return UPLOADURL . 'gallery/cnt_pages/' . $value;
                }
                return $value;
                break;
            default:
                return $value;
        }
    }
}

?>