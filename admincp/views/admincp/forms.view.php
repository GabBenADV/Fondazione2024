<!-- Includo Timepicker-->
<link rel="stylesheet" href="<?= ADMINURL ?>js/datepicker/jquery-ui-timepicker-addon.css">
<script type="text/javascript" src="<?= ADMINURL ?>js/datepicker/jquery-ui-timepicker-addon.js"></script>
<script type="text/javascript" src="<?= ADMINURL ?>js/datepicker/jquery.ui.datepicker-it.js"></script>

<!-- Includo JS COLOR-->
<script type="text/javascript" src="<?= ADMINURL ?>js/jscolor-2.4.8/jscolor.min.js"></script>

<script>
// let's set default options for all color pickers
jscolor.presets.default = {
    format:'hex',
    palette: '#fff #000 #4D4D4D #DADADA #790020',
};
</script>


<!-- <script type="text/javascript" src="plugin/tinymce/tinymce.min.js"></script> -->


<!-- Includo TokenInput-->
<script type="text/javascript" src="<?= ADMINURL ?>js/tokeninput/jquery.tokeninput.js"></script>
<link rel="stylesheet" href="<?= ADMINURL ?>js/tokeninput/token-input.css" />

<!-- Includo Croppie-->
<link rel="stylesheet" href="<?= ADMINURL ?>js/croppie/croppie.css">
<script type="text/javascript" src="<?= ADMINURL ?>js/croppie/croppie.js"></script>



<!-- Inializzo i datepicker e tooltip-->
<script>
    $(document).ready(function() {
        //inizializzo datepicker solo data
        $('.datepicker').datepicker().attr('readonly', 'readonly');

        //inizializzo datepicker solo orario
        $('.timepicker').timepicker().attr('readonly', 'readonly');

        //inizializzo datepicker data+orario
        $('.datetimepicker').datetimepicker().attr('readonly', 'readonly');

        $('.datepicker,.timepicker,.datetimepicker').keyup(function(e) {
            if (e.keyCode == 8 || e.keyCode == 46) {
                $.datepicker._clearDate(this);
            }
        });
    });
</script>
<?php
/**
 * Call controller.php with new data info of form
 *
 * @param classname: name of class to call
 * @param action: action to select
 * @param validate: true/false if you want falidator or not (OPTIONAL)
 * @param args: argument to insert (parameter of method to launch) (OPTIONAL)
 * @param form_id: identificator of form (OPTIONAL)
 * @param progress: definisce se utilizzare o no una progressbar (OPTIONAL)
 */
function formController($classname, $action, $validate = true, $args = array(), $form_id = "admin_form", $progress = false, $filename = null)
{
    ?>

    <script type="text/javascript">
        var formData;
        $(document).ready(function() {

            //Pulsante "submit" nell'header
            $(document).on("click", ".form-submit", function() {
                $('#<?= $form_id ?>').submit();
            });

            //Funzione principale, intercetta il click del submit
            $(document).on("submit", "#<?= $form_id ?>", function(e) {
                e.preventDefault();
                $(".invalid-tooltip").remove();
                $('select,textarea,input').removeClass('is-invalid');
                formData = new FormData($("#<?= $form_id ?>")[0]);

                <?php if ($validate) { ?>
                    ajaxCall('<?= $classname ?>', 'validate', formData, '<?= $action ?>', checkResult<?= $form_id ?>); //valido backend
                <?php } else { ?>
                    <?= !$progress ? 'showLoader();' : '' ?>
                    ajaxCall('<?= $classname ?>', '<?= $action ?>', formData, <?= json_encode($args) ?>, showResponse, <?= $progress ? 'progressResponse' : false ?>);
                <?php } ?>
            });

        });

        //controlla i risultati della validazione backend e avvia nel caso la chiamata del metodo voluto
        var checkResult<?= $form_id ?> = function(data) {
            if (!data.result) {
                $.each(data.msg, function(id, text) {
                    id = id.replace(/[!"#$%&'()*+,./:;<=>?@\[\]^`{|}~]/g, "\\$&");
                    $('#' + id).addClass('is-invalid');
                    $('#' + id + '-json-alert').html("<div class='invalid-tooltip invalid-tooltip-json'>" + text + "</div>");
                });
                scrollToTop();
            } else {
                <?= !$progress ? 'showLoader();' : '' ?>
                ajaxCall('<?= $classname ?>', '<?= $action ?>', formData, <?= json_encode($args) ?>, showResponse, <?= $progress ? 'progressResponse' : false ?>);
            }
        };
    </script>
<?php }

/**
 * Richiama la creazione di un input.
 */

function createInput($type, $name, $label, $required = false, $value = null, $furtherClasses = null, $tooltip = false, $dimension = 4)
{
    $id = paranoia($name);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?> <?= $required ? required() : '' ?></label>
        </div>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <input class="form-control d-inline-block <?= !is_null($furtherClasses) ? $furtherClasses : '' ?>" type="<?= $type ?>" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>" <?= $required ? 'required' : '' ?> /> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
    <div class="clearfix mb-3 d-sm-block d-md-none"></div>
<?php
}

/**
 * Crea un input nascosto.
 */

function createHiddenInput($name, $value){
    $id = paranoia($name);
    ?>
    <input type="hidden" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>" />
    <?php
}

/**
 * Richiama la creazione di un colorpicker.
 */

function createJSColor($name, $label, $required = false, $value = '#000000', $furtherClasses = null, $tooltip = false, $dimension = 4)
{
    $id = paranoia($value);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?> <?= $required ? required() : '' ?></label>
        </div>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <input data-jscolor="" style="height:50px;" class="form-control d-inline-block <?= !is_null($furtherClasses) ? $furtherClasses : '' ?>" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>" <?= $required ? 'required' : '' ?> /> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
    <div class="clearfix mb-3 d-sm-block d-md-none"></div>
<?php
}

/**
 * Richiama la creazione di un colorpicker.
 */

function createColor($name, $label, $required = false, $value = '#000000', $furtherClasses = null, $tooltip = false, $dimension = 4)
{
    $id = paranoia($name);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?> <?= $required ? required() : '' ?></label>
        </div>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <input list="presetColors_<?= $id ?>" style="height:50px;" class="form-control d-inline-block <?= !is_null($furtherClasses) ? $furtherClasses : '' ?>" type="color" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>" <?= $required ? 'required' : '' ?> /> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <datalist id="presetColors_<?= $id ?>">
                <option>#ff0000</option>
                <option>#00ff00</option>
                <option>#0000ff</option>
                <option>#ff00ff</option>
            </datalist>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
    <div class="clearfix mb-3 d-sm-block d-md-none"></div>
<?php
}

/**
 * Richiama la creazione di una textarea.
 */

function createTextarea($name, $label, $required = false, $value = null, $furtherClasses = null, $tooltip = false, $dimension = 4, $rows = 10)
{
    $id = paranoia($name);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?> <?= $required ? required() : '' ?></label>
        </div>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <textarea rows="<?= $rows ?>" class="form-control d-inline-block <?= !is_null($furtherClasses) ? $furtherClasses : '' ?>" name="<?= $name ?>" id="<?= $id ?>" <?= $required ? 'required' : '' ?>><?= $value ?></textarea> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
    <div class="clearfix mb-3 d-block d-sm-none"></div>
<?php
}

/**
 * Creazione di una select
 * Per la multiple select devo ancora vedere un paio di cose
 */

function createSelect($multiple = false, $name, $label = null, $required = false, $dataSet, $selectedValue = null, $tooltip = false, $dimension = 4, $custom = false)
{
    $id = paranoia($name);
    
    if($multiple==true && $tooltip==false){
        $tooltip = 'Tenere premuto Ctrl per selezionare più elementi.';
    }
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <?php if (!is_null($label)) { ?>
            <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <label for="<?= $id ?>" class="col-form-label"><?= $label ?> <?= $required ? required() : '' ?></label>
            </div>
        <?php } ?>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <select class="form-control d-inline-block" name="<?= $name ?><?= $multiple ? '[]' : '' ?>" id="<?= $id ?>" <?= $multiple ? 'multiple' : '' ?>>
                <?php if (!$multiple) { ?><option disabled <?= is_null($selectedValue) ? 'selected' : '' ?>><?= getLabel('_SELECT') ?></option><?php } ?>

                <?php
                foreach ($dataSet as $value => $text) {
                    if ($multiple) {
                        $selected = !is_null($selectedValue) && in_array($value, $selectedValue) ? 'selected' : '';
                    } else {
                        $selected = !is_null($selectedValue) && $value == $selectedValue ? 'selected' : '';
                    }
                ?>
                    <option value="<?= $value ?>" <?= $selected ?>><?= $text ?></option>
                <?php
                }
                ?>
            </select>
            <?php if ($multiple && !$custom) { ?>
                <script>
                    $(document).on("mousedown", "#<?= $id ?>", function(e) {
                        e.preventDefault();

                        var select = this;
                        var scroll = select.scrollTop;

                        e.target.selected = !e.target.selected;

                        setTimeout(function() {
                            select.scrollTop = scroll;
                        }, 0);

                        $(select).focus();
                    }).on("mousemove", "#<?= $id ?>", function(e) {
                        e.preventDefault()
                    });
                </script>
            <?php } ?>
            <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
<?php
}

/**
 * Creazione di una checkbox
 */

function createSwitch($name, $label, $value = 1, $checked = false, $tooltip = false, $dimension = 2)
{
    $id = paranoia($name);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $name ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <label class="switch d-inline-block">
                <input type="checkbox" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>" <?= $checked ? 'checked' : '' ?>>
                <span class="slider round"></span>
            </label> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
<?php
}

/**
 * Creazione di un set di radio buttons
 */

function createRadioButtons($name, $label, $dataSet = null, $selectedValue = null, $tooltip = false, $dimension = 10)
{
    $id = paranoia($name);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <?php foreach ($dataSet as $value => $label) { ?>
                <div class="form-check form-check-inline">
                    <label class="radio-container">
                        <span class="radio-container-label"><?= $label ?></span>
                        <input class="form-check-input" type="radio" name="<?= $name ?>" id="<?= $id ?>" value="<?= $value ?>" <?= $value == $selectedValue ? 'checked' : '' ?> />
                        <span class="checkmark"></span>
                    </label>
                </div>
            <?php } ?> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
<?php
}

/**
 * Creazione di un set di Checkbox
 */

function createCheckboxSet($name, $label, $dataSet = null, $selectedValues = null, $tooltip = false, $dimension = 10)
{
    $id = paranoia($name);

?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <?php foreach ($dataSet as $value => $label) { ?>
                <div class="form-check form-check-inline">
                    <label class="radio-container">
                        <span class="radio-container-label"><?= $label ?></span>
                        <input class="form-check-input" type="checkbox" name="<?= $name ?>[]" id="<?= $id ?>" value="<?= $value ?>" <?= in_array($value, $selectedValues) ? 'checked' : '' ?> />
                        <span class="checkmark"></span>
                    </label>
                </div>
                <?php } ?><?= $tooltip ? tooltip($tooltip) : "" ?>
                <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
<?php
}

/**
 * Creazione di una textarea TinyMCE
 */

function createTinyMCE($name, $label, $body = null, $tooltip = false, $dimension = 10, $onlyInstance = false)
{
    global $langs;
    $langList = implode(",", array_diff(getIndexedArray($langs->getSiteLanguages(), null, 'symbol'), array('en')));
    $id = paranoia($name);

?>
    <!-- Includo TinyMCE-->

    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <div class="row mb-3">
                <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
                    <select class="form-control" id="dimension-<?= $id ?>">
                        <option value="480">480px</option>
                        <option value="860" selected>860px</option>
                        <option value="1140">1140px</option>
                    </select>
                </div>
                <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
                    Light<label class="switch d-inline-block mx-2">
                        <input type="checkbox" id="<?= $id ?>_darker">
                        <span class="slider round"></span>
                    </label>Dark
                </div>
            </div>
            <div class="row">
                <div id="<?= $id ?>Cnt" class="d-inline-block" style="padding-left:15px;">
                    <textarea id="<?= $id ?>" name="<?= $name ?>"><?= $body ?></textarea>
                </div> <?= $tooltip ? tooltip($tooltip) : "" ?>
                <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
            </div>
        </div>
    </div>
    <script>
        var options_<?= $id ?> = {
            selector: "#<?= $id ?>",
            language: "it",
            browser_spellcheck: true,
            plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak bootstrap4grid",
                "searchreplace wordcount visualblocks visualchars code fullscreen",
                "insertdatetime media nonbreaking save table contextmenu directionality",
                "emoticons template paste textcolor colorpicker textpattern responsivefilemanager noneditable",
            ],
            style_formats: [{
                    title: 'Headers',
                    items: [{
                            title: 'Heading1',
                            block: 'h1'
                        }, {
                            title: 'Heading2',
                            block: 'h2'
                        },
                        {
                            title: 'Heading3',
                            block: 'h3'
                        },
                        {
                            title: 'Heading4',
                            block: 'h4'
                        },
                        {
                            title: 'Heading5',
                            block: 'h5'
                        },
                        {
                            title: 'Heading6',
                            block: 'h6'
                        }
                    ]
                },

                {
                    title: 'Inline',
                    items: [{
                            title: 'Bold',
                            inline: 'strong',
                            icon: 'bold'
                        },
                        {
                            title: 'Italic',
                            inline: 'en',
                            icon: 'italic'
                        },
                        {
                            title: 'Underline',
                            inline: 'span',
                            styles: {
                                textDecoration: 'underline'
                            },
                            icon: 'underline'
                        },
                        {
                            title: 'Strikethrough',
                            inline: 'span',
                            styles: {
                                textDecoration: 'line-through'
                            },
                            icon: 'strikethrough'
                        },
                        {
                            title: 'Superscript',
                            inline: 'sup',
                            icon: 'superscript'
                        },
                        {
                            title: 'Subscript',
                            inline: 'sub',
                            icon: 'subscript'
                        },
                        {
                            title: 'Code',
                            inline: 'code',
                            icon: 'code'
                        },
                    ]
                },

                {
                    title: 'Blocks',
                    items: [{
                            title: 'Paragraph',
                            block: 'p'
                        },
                        {
                            title: 'Blockquote',
                            block: 'blockquote'
                        },
                        {
                            title: 'Div',
                            block: 'div'
                        },
                        {
                            title: 'Pre',
                            block: 'pre'
                        }
                    ]
                },

                {
                    title: 'Alignment',
                    items: [{
                            title: 'Left',
                            block: 'div',
                            styles: {
                                textAlign: 'left'
                            },
                            icon: 'alignleft'
                        },
                        {
                            title: 'Center',
                            block: 'div',
                            styles: {
                                textAlign: 'center'
                            },
                            icon: 'aligncenter'
                        },
                        {
                            title: 'Right',
                            block: 'div',
                            styles: {
                                textAlign: 'right'
                            },
                            icon: 'alignright'
                        },
                        {
                            title: 'Justify',
                            block: 'div',
                            styles: {
                                textAlign: 'justify'
                            },
                            icon: 'alignjustify'
                        }
                    ]
                }
            ],
            toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | forecolor backcolor | bullist numlist outdent indent | link image | spellchecker | bootstrap4grid | preview",
            image_advtab: true,
            external_filemanager_path: "<?= ADMINURL ?>plugin/filemanager/",
            filemanager_title: "Filemanager",
            external_plugins: {
                "filemanager": "<?= ADMINURL ?>plugin/filemanager/plugin.min.js",
                //"nanospell": "<?= ADMINURL ?>plugin/nanospell/plugin.js",
                'bootstrap4grid': '<?= ADMINURL ?>plugin/bootstrap4grid/plugin.min.js',

            },
            //nanospell_dictionary: "en<?= ",$langList" ?>", //Impostazione nanospell 
            file_browser_callback: function(fieldName, url, objectType, w) {
                filemanager(fieldName, url, objectType, w);
            },
            textcolor_map: [
                "000000", "Black",
                "993300", "Burnt orange",
                "333300", "Dark olive",
                "003300", "Dark green",
                "003366", "Dark azure",
                "000080", "Navy Blue",
                "333399", "Indigo",
                "333333", "Very dark gray",
                "800000", "Maroon",
                "FF6600", "Orange",
                "808000", "Olive",
                "008000", "Green",
                "008080", "Teal",
                "0000FF", "Blue",
                "666699", "Grayish blue",
                "808080", "Gray",
                "FF0000", "Red",
                "FF9900", "Amber",
                "99CC00", "Yellow green",
                "339966", "Sea green",
                "33CCCC", "Turquoise",
                "3366FF", "Royal blue",
                "800080", "Purple",
                "999999", "Medium gray",
                "FF00FF", "Magenta",
                "FFCC00", "Gold",
                "FFFF00", "Yellow",
                "00FF00", "Lime",
                "00FFFF", "Aqua",
                "00CCFF", "Sky blue",
                "993366", "Red violet",
                "FFFFFF", "White",
                "FF99CC", "Pink",
                "FFCC99", "Peach",
                "FFFF99", "Light yellow",
                "CCFFCC", "Pale green",
                "CCFFFF", "Pale cyan",
                "99CCFF", "Light sky blue",
                "CC99FF", "Plum",
            ],
            filemanager_access_key: "<?= sha1($_SERVER['HTTP_HOST'] . 'de2e3d2269b9f1') ?>",
            content_css: "<?= THEMEURL ?>css/tinymce-preview.css, https://netdna.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css",
            skin: 'custom',
            height: 400,
            resize: 'both',
            relative_urls: false,
            remove_script_host: true,
            convert_urls: true,
            valid_elements: '*[*]',
            //templates: "<?= ADMINURL ?>plugin/templates/template.php?t=<?= time() ?>",
            setup: function(editor) {
                editor.on('change', function() {
                    editor.save();
                });
            }
        };

        <?php if (!$onlyInstance) { ?>
            var editor_<?= $id ?> = tinyMCE.init(options_<?= $id ?>);

        <?php } ?>

        function resize<?= $id ?>(first) {
            var dim = $("#dimension-<?= $id ?>").val();
            dimCss = parseInt(dim) + 20;
            $("#<?= $id ?>Cnt").css('width', dimCss + 'px');
            if (!first)
                tinymce.editors['<?= $id ?>'].theme.resizeTo(dim, 400);
        }
        $(document).ready(function() {
            resize<?= $id ?>(true);

            $(document).on('change', "#dimension-<?= $id ?>", function() {
                resize<?= $id ?>(false);
            });

        });
        $(document).on('change', "#<?= $id ?>_darker", function() {
            if (this.checked)
                tinyMCE.editors['<?= $id ?>'].dom.doc.getElementsByClassName("mce-content-body")[0].style.backgroundColor = '#343A40';
            else
                tinyMCE.editors['<?= $id ?>'].dom.doc.getElementsByClassName("mce-content-body")[0].style.backgroundColor = '#FFFFFF';
        });
    </script>
<?php
}

function createTinyMCE5($name, $label, $body = null, $tooltip = false, $dimension = 10, $onlyInstance = false)
{
    global $langs;
    $langList = implode(",", array_diff(getIndexedArray($langs->getSiteLanguages(), null, 'symbol'), array('en')));
    $id = paranoia($name);

?>
    <!-- Includo TinyMCE 5 -->
    <script type="text/javascript" src="plugin/tinymce5/tinymce.min.js"></script>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <div class="row mb-3">
                <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
                    <select class="form-control" id="dimension-<?= $id ?>">
                        <option value="480">480px</option>
                        <option value="860" selected>860px</option>
                        <option value="1140">1140px</option>
                    </select>
                </div>
                <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
                    Light<label class="switch d-inline-block mx-2">
                        <input type="checkbox" id="<?= $id ?>_darker">
                        <span class="slider round"></span>
                    </label>Dark
                </div>
            </div>
            <div class="row">
                <div id="<?= $id ?>Cnt" class="d-inline-block" style="padding-left:15px;">
                    <textarea id="<?= $id ?>" name="<?= $name ?>"><?= $body ?></textarea>
                </div> <?= $tooltip ? tooltip($tooltip) : "" ?>
                <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
            </div>
        </div>
    </div>
    <script>
        tinyMCE.baseURL = "<?= ADMINURL ?>plugin/tinymce5";

        var options_<?= $id ?> = {
            selector: "#<?= $id ?>",
            language: "it",
            skin: 'custom',
            browser_spellcheck: true,
            plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                "searchreplace wordcount visualblocks visualchars code fullscreen",
                "insertdatetime media nonbreaking save table directionality",
                "emoticons template paste textpattern noneditable",
            ],
            height: 400,
            resize: 'both',
            toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | forecolor backcolor | bullist numlist outdent indent | link image | spellchecker | preview",
            style_formats: [{
                    title: 'Headers',
                    items: [{
                            title: 'Heading1',
                            block: 'h1'
                        }, {
                            title: 'Heading2',
                            block: 'h2'
                        },
                        {
                            title: 'Heading3',
                            block: 'h3'
                        },
                        {
                            title: 'Heading4',
                            block: 'h4'
                        },
                        {
                            title: 'Heading5',
                            block: 'h5'
                        },
                        {
                            title: 'Heading6',
                            block: 'h6'
                        }
                    ]
                },

                {
                    title: 'Inline',
                    items: [{
                            title: 'Bold',
                            inline: 'strong',
                            icon: 'bold'
                        },
                        {
                            title: 'Italic',
                            inline: 'en',
                            icon: 'italic'
                        },
                        {
                            title: 'Underline',
                            inline: 'span',
                            styles: {
                                textDecoration: 'underline'
                            },
                            icon: 'underline'
                        },
                        {
                            title: 'Strikethrough',
                            inline: 'span',
                            styles: {
                                textDecoration: 'line-through'
                            },
                            icon: 'strikethrough'
                        },
                        {
                            title: 'Superscript',
                            inline: 'sup',
                            icon: 'superscript'
                        },
                        {
                            title: 'Subscript',
                            inline: 'sub',
                            icon: 'subscript'
                        },
                        {
                            title: 'Code',
                            inline: 'code',
                            icon: 'code'
                        },
                    ]
                },

                {
                    title: 'Blocks',
                    items: [{
                            title: 'Paragraph',
                            block: 'p'
                        },
                        {
                            title: 'Blockquote',
                            block: 'blockquote'
                        },
                        {
                            title: 'Div',
                            block: 'div'
                        },
                        {
                            title: 'Pre',
                            block: 'pre'
                        }
                    ]
                },

                {
                    title: 'Alignment',
                    items: [{
                            title: 'Left',
                            block: 'div',
                            styles: {
                                textAlign: 'left'
                            },
                            icon: 'alignleft'
                        },
                        {
                            title: 'Center',
                            block: 'div',
                            styles: {
                                textAlign: 'center'
                            },
                            icon: 'aligncenter'
                        },
                        {
                            title: 'Right',
                            block: 'div',
                            styles: {
                                textAlign: 'right'
                            },
                            icon: 'alignright'
                        },
                        {
                            title: 'Justify',
                            block: 'div',
                            styles: {
                                textAlign: 'justify'
                            },
                            icon: 'alignjustify'
                        }
                    ]
                }
            ],
            /*toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | forecolor backcolor | bullist numlist outdent indent | link image | spellchecker | preview",
            image_advtab: true,
            external_filemanager_path: "<?= ADMINURL ?>plugin/filemanager/",
            filemanager_title: "Filemanager",
            external_plugins: {
                "filemanager": "<?= ADMINURL ?>plugin/filemanager/plugin.min.js",
                //"nanospell": "<?= ADMINURL ?>plugin/nanospell/plugin.js",
                //'bootstrap4grid': '<?= ADMINURL ?>plugin/bootstrap4grid/plugin.min.js',

            },
            //nanospell_dictionary: "en<?= ",$langList" ?>", //Impostazione nanospell 
            file_browser_callback: function(fieldName, url, objectType, w) {
                filemanager(fieldName, url, objectType, w);
            },
            filemanager_access_key: "<?= sha1($_SERVER['HTTP_HOST'] . 'de2e3d2269b9f1') ?>",
            content_css: "<?= THEMEURL ?>css/tinymce-preview.css, https://netdna.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css",
            skin: 'custom',
            height: 400,
            resize: 'both',
            relative_urls: false,
            remove_script_host: true,
            convert_urls: true,
            valid_elements: '*[*]',
            //templates: "<?= ADMINURL ?>plugin/templates/template.php?t=<?= time() ?>",*/
            setup: function(editor) {
                editor.on('change', function() {
                    editor.save();
                });
            }
        };

        <?php if (!$onlyInstance) { ?>
            var editor_<?= $id ?> = tinyMCE.init(options_<?= $id ?>);

        <?php } ?>

        function resize<?= $id ?>(first) {
            var dim = $("#dimension-<?= $id ?>").val();
            dimCss = parseInt(dim) + 20;
            $("#<?= $id ?>Cnt").css('width', dimCss + 'px');
            if (!first)
                tinymce.editors['<?= $id ?>'].theme.resizeTo(dim, 400);
        }
        $(document).ready(function() {
            resize<?= $id ?>(true);

            $(document).on('change', "#dimension-<?= $id ?>", function() {
                resize<?= $id ?>(false);
            });

        });
        $(document).on('change', "#<?= $id ?>_darker", function() {
            if (this.checked)
                tinyMCE.editors['<?= $id ?>'].dom.doc.getElementsByClassName("mce-content-body")[0].style.backgroundColor = '#343A40';
            else
                tinyMCE.editors['<?= $id ?>'].dom.doc.getElementsByClassName("mce-content-body")[0].style.backgroundColor = '#FFFFFF';
        });
    </script>
<?php
}

function createTinyMCE6($name, $label, $body = null, $tooltip = false, $dimension = 10, $onlyInstance = false) {
    global $langs;
    $langList = implode(",", array_diff(getIndexedArray($langs->getSiteLanguages(), null, 'symbol'), array('en')));
    $id = paranoia($name);
    ?>

    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <div class="row">
                <div id="<?= $id ?>Cnt" class="d-inline-block" style="padding-left:15px;">
                    <textarea id="<?= $id ?>" name="<?= $name ?>"><?= $body ?></textarea>
                </div> <?= $tooltip ? tooltip($tooltip) : "" ?>
                <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="plugin/tinymce6/tinymce.min.js"></script>
    <script>
        tinymce.baseURL = "<?= ADMINURL ?>plugin/tinymce6";
        tinymce.init({
            selector: 'textarea#<?= $id ?>',
            height: 450,
            width: 900,
            branding: false,
            promotion: false,
            plugins: [],
            editimage_cors_hosts: ['picsum.photos'],
            menubar: 'file edit view insert format tools table help',
            toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
            toolbar_sticky: false,
            image_advtab: true,
            link_list: [
                { title: 'My page 1', value: 'https://www.tiny.cloud' },
                { title: 'My page 2', value: 'http://www.moxiecode.com' }
            ],
            image_list: [
                { title: 'My page 1', value: 'https://www.tiny.cloud' },
                { title: 'My page 2', value: 'http://www.moxiecode.com' }
            ],
            image_class_list: [
                { title: 'None', value: '' },
                { title: 'Some class', value: 'class-name' }
            ],
            importcss_append: true,
            file_picker_callback: (callback, value, meta) => {
                /* Provide file and text for the link dialog */
                if (meta.filetype === 'file') {
                callback('https://www.google.com/logos/google.jpg', { text: 'My text' });
                }

                /* Provide image and alt text for the image dialog */
                if (meta.filetype === 'image') {
                callback('https://www.google.com/logos/google.jpg', { alt: 'My alt text' });
                }

                /* Provide alternative source and posted for the media dialog */
                if (meta.filetype === 'media') {
                callback('movie.mp4', { source2: 'alt.ogg', poster: 'https://www.google.com/logos/google.jpg' });
                }
            },
            image_caption: true,
            quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
            noneditable_class: 'mceNonEditable',
            toolbar_mode: 'sliding',
            contextmenu: 'link image table',
            skin: 'oxide',
            content_css: 'default',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
        });
    </script>
    <?php
}

/**
 * Crea un tokenInput.
 * Miglioramenti suggeriti: tokenFormatter, istruzioni su aggiunta e rimozione di un token
 */

function createTokenInput($name, $label, $url = null, $placeholder = null, $hint = null, $selectedValues = null, $maxEntries = 1, $method = 'GET', $tooltip = false, $dimension = 4)
{
    global $core;
    $id = paranoia($name);
?>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <div id="<?= $id ?>Cnt" class="d-inline-block">
                <input class="form-control"  type="hidden" name="<?= $name ?>" id="<?= $id ?>" />
            </div> <?= $tooltip ? tooltip($tooltip) : "" ?>
            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
    <script> 

        $('#<?= $id ?>').tokenInput(function() {
            var list = $("#<?= $id ?>").val();
            return "<?= $core->site_url ?><?= $url ?>&list=" + list;
        }, {
            method: '<?= $method ?>',
            <?php
            if (!is_null($selectedValues)) {
                $string = "[";
                foreach ($selectedValues as $id => $value) {
                    $string .= "{id: \"{$id}\", name: \"{$value}\"}";
                    if ($value != end($selectedValues))
                        $string .= ',';
                }
                $string .= "]";

                echo "prePopulate: $string,";
            }

            ?>
            noResultsText: '<?= getLabel('_NO_RESULT') ?>',
            searchingText: "<?= getLabel('_LOADING') ?>",
            placeholder: "<?= $placeholder ?>",
            hintText: "<?= $hint ?>",
            tokenDelimiter: ",",
            <?= $maxEntries > 0 ? "tokenLimit: {$maxEntries}," : '' ?>
            minChars: 1,
            deleteText: '&times;'

        });
    </script>
<?php
}

/**
 * Permette di creare un campo di inserimento file
 *
 * @param name: nome del campo, il campo inviato sarà 'name'
 * @param label: testo della label da inserire
 * @param max_size: dimensione massima file, attualmente è bloccata a 10MB
 * @param accept: null-> tutti i tipi di file, 'image' -> tutti i file immagine, 'audio' -> Tutti gli audio, 'video' -> Solo video
 * @param tooltip: Inserisce tooltip
 * @param img_w: larghezza massima
 * @param img_h: altezza massima
 */
function createFileInput($name, $label = null, $required = true, $max_size = 100000000, $accept = null, $tooltip = false, $dimension = 6, $img_w = null, $img_h = null)
{
    $id = paranoia($name);
    switch ($accept) {
        case null:
            $accept = "";
            break;
        case 'image':
            $accept = "accept='image/*'";
            break;
        case 'audio':
            $accept = "accept='audio/*'";
            break;
        case 'video':
            $accept = "accept='video/*'";
            break;
        default:
            $accept = "accept='{$accept}'";
            break;
    }
?>
    <div class="row mb-3" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label class="col-form-label"><?= !is_null($label) ? $label : "" ?> <?= $required ? required() : '' ?></label>
        </div>
        <div class="col-lg-6 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <div class="custom-file d-inline-block" style="width: 80%">
                <input <?= $accept ?> type="file" class="form-control custom-file-input custom-file-<?= $name ?>" id="<?= $id ?>" name="<?= $name ?>" aria-describedby="fileHelp" data-size="<?= $max_size ?>">
                <label class="custom-file-label custom-file-label-<?= $id ?>" id="custom-file-label custom-file-label-<?= $id ?>" for="<?= $id ?>" style='margin-bottom: 0px'>
                    <?= getLabel('_SELECT') ?>
                </label>
            </div>
            <?= $tooltip ? tooltip($tooltip) : "" ?>

            <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>
    <script>
        $('.custom-file-<?= $id ?>').on('change', function() {
            var elem = $(this);
            $('#<?= $id ?>-json-alert').html("");
            var file = this.files[0];
            if (file.size > elem.attr('data-size') || file.size === 0) {
                alert = "<div class='invalid-tooltip invalid-tooltip-json'><?= getLabel('_FILE_LARGE') ?></div>"
                $('#<?= $id ?>-json-alert').html(alert);
                elem.val('');
                return false;
            }
            <?php if (!empty($img_w) && !empty($img_h)) { ?>
                image = new Image();
                image.src = window.URL.createObjectURL(file);
                image.onload = function() {
                    var width = image.naturalWidth,
                        height = image.naturalHeight;
                    if (width !== <?= $img_w ?> || height !== <?= $img_h ?>) {
                        error = "<?= getLabel('_IMG_LARGE_DIM') ?>";
                        error = error.replace('WIDTH', '<?= $img_w ?>');
                        error = error.replace('HEIGHT', '<?= $img_h ?>');
                        alert = "<div class='invalid-tooltip invalid-tooltip-json'>" + error + "</div>"
                        $('#<?= $id ?>-json-alert').html(alert);
                        elem.val('');
                    } else {
                        $('.custom-file-label-<?= $id ?>').addClass("selected").html(elem.val());
                    }
                };
            <?php } else { ?>
                $('.custom-file-label-<?= $id ?>').addClass("selected").html(elem.val().replace(/.*[\/\\]/, ''));
            <?php } ?>
        });
    </script>

<?php }

/**
 * Permette di creare un contenitore per immagini croppate
 *
 * @param name: name del campo. Il dato che verrà inviato sarà "name"
 * @param label: Label da visualizzare in apertura
 * @param width_crop: Lunghezza da ritagliare
 * @param height_crop: Altezza da ritagliare
 * @param img_size: Dimensione massima foto, attualmente impostata su 10MB
 * @param folder: Cartella immagine da caricare
 * @param tooltip: inserisce un tooltip
 * @param selected_img: Url immagine selezionata precedentemente
 * 
 * Se si vuole fare il refresh:
 * 
 *  croppie('refresh');
 *
 */
function createCropImage($name, $label, $width_crop = 200, $height_crop = 200, $folder = '', $selected_img = '', $img_size = 100000000, $alt = false, $format = "jpeg", $quality = .6)
{
    $id_name = paranoia($name);
    //Dimensioni con proporzione
    if ($width_crop > $height_crop) {
        $width = 200;
        $height = intval((200 * $height_crop) / $width_crop);
    } else {
        $height = 200;
        $width = intval((200 * $width_crop) / $height_crop);
    }
    if (!empty($selected_img)) {
        $path =  UPLOADPATH . $folder . "/" . $selected_img;
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
?>
    <div class="form-group row" id="div-<?= $id_name ?>">
        <label class="col-md-2 col-form-label"><?= $label ?></label>
        <div class="col-md-10">
            <div class='row'>
                <div class="col-md-6">
                    <div id='error-<?= $id_name ?>'></div>
                </div>
            </div>
            <div class='row' style="padding-left:15px">
                <div style="width:300px;height:350px;">
                    <div id="upload-view-<?= $id_name ?>"></div>
                </div>
                <div style="width:300px;">
                    <div class="pl-3">
                        <p><?= getLabel('_CROP_INFO') ?> <br> <b><?= $width_crop ?></b> X <b><?= $height_crop ?></b> px</p>
                    </div>

                    <div class="pb-2 pt-md-4" style="text-align:center">
                        <label class="btn btn-primary mb-1" for="loadimage-<?= $id_name ?>">
                            <input id="loadimage-<?= $id_name ?>" type="file" style="display:none;" accept=".png, .jpg, .jpeg" data-size="<?= $img_size ?>">
                            <?= getLabel('_IMG_CHANGE') ?>
                        </label>
                        <input type="hidden" id="image-<?= $id_name ?>" name="<?= $name ?>" value='<?= ($selected_img != '') ? $base64 : "" ?>'>
                        <input type="hidden" id="image-name-<?= $id_name ?>" name="image-name-<?= $name ?>" value='<?= ($selected_img != '') ? $selected_img : "" ?>'>
                        <input type="hidden" id="image-updated-<?= $id_name ?>" name="image-updated-<?= $name ?>" value='0'>
                        <button type="button" class="btn btn-success mb-1" id="saveimage-<?= $id_name ?>"><?= getLabel('_SAVE') ?></button>
                    </div>
                    <div class="text-center pb-2">
                        <button type="button" data-type="left" class="btn btn-secondary mb-1 rotate-<?= $id_name ?>" id="left-<?= $id_name ?>"><?= getLabel('_ROTATE') ?><i class="fa fa-chevron-circle-left"></i></button>
                        <button type="button" data-type="right" class="btn btn-secondary mb-1 rotate-<?= $id_name ?>" id="right-<?= $id_name ?>"><?= getLabel('_ROTATE') ?><i class="fa fa-chevron-circle-right"></i></button>
                    </div>
                    <div class='text-center'>
                        <button type="button" class="btn btn-danger mb-1" id="delete-<?= $id_name ?>"><?= getLabel('_ACTION_DELETE') ?></button>
                    </div>
                    <div class='text-center mt-2 pb-2'>
                        <input class="form-control d-inline-block" type="text" name="image-alt-<?= $name ?>" id="image-alt-<?= $id_name ?>" value="<?= $alt ? $alt : '' ?>" placeholder="ALT" />
                    </div>
                </div>
                <div id="upload-demo-<?= $id_name ?>" style="width:300px; height:300px; display:flex;" class="border rounded">
                    <img src="<?= (empty($selected_img)) ? UPLOADURL . '/default_img/crop_img.jpg' : UPLOADURL . $folder . "/" . $selected_img  ?>" style='width:<?= $width ?>px;height:<?= $height ?>px; margin:auto;' />
                </div>
            </div>
            <div id="image-<?= $id_name ?>-json-alert" class="json-tooltip-container"></div>
        </div>
    </div>

    <script type="text/javascript">
        $uploadCrop<?= $id_name ?> = $('#upload-view-<?= $id_name ?>').croppie({
            enableExif: true,
            mouseWheelZoom: 'ctrl',
            enableOrientation: true,
            viewport: {
                width: <?= $width ?>,
                height: <?= $height ?>
            },
            boundary: {
                width: 300,
                height: 300
            }
        });


        $(document).ready(function() {
            var newimg;
            if ('<?= $selected_img ?>' != '') {
                var url = '<?= UPLOADURL . $folder . "/" . $selected_img ?>';
                $('#saveimage-<?= $id_name ?>').prop('disabled', false);
            } else {
                var url = '<?= UPLOADURL ?>default_img/crop_img.jpg';
                $('#saveimage-<?= $id_name ?>').prop('disabled', true);
                $('.rotate-<?= $name ?>').prop('disabled', true);
            }

            //Inizializzo l'immagine
            $uploadCrop<?= $id_name ?>.croppie('bind', {
                url: url,
                zoom: 0
            });

            $('#loadimage-<?= $id_name ?>').on('change', async function() {
                if (this.files[0].size > $(this).attr('data-size') || this.files[0].size === 0) {
                    alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert"><?= getLabel('_FILE_LARGE') ?></div>'
                    $('#error_<?= $id_name ?>').html(alert)
                    $(".alert").delay(1500).slideUp(400, function() {
                        $(".alert").alert('close');
                    });
                    return false;
                }
                let fileCroppie = this.files[0];

                let img;
                var objectUrl = window.URL.createObjectURL(fileCroppie);

                const imageLoadPromise = new Promise(resolve => {
                    img = new Image();
                    img.onload = resolve;
                    //window.URL.revokeObjectURL(objectUrl);
                    img.src = objectUrl
                });
                await imageLoadPromise;

                //Check if image is square
                const ratioNeededW = <?= $width ?> / <?= $height ?>;
                const ratioNeededH = <?= $height ?> / <?= $width ?>;
                const currentRatioW = img.width / img.height;
                const currentRatioH = img.height / img.width;

                if (ratioNeededW !== currentRatioW) {
                    //I create another image with canvas with square size using max size
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const max = Math.max(img.width, img.height);
                    const min = Math.min(img.width, img.height);
                    if (ratioNeededW > 1) {
                        if (currentRatioW === 1) {
                            canvas.width = max * ratioNeededW;
                            canvas.height = max;
                        } else
                        if (img.width > img.height) {
                            if (currentRatioW > ratioNeededW) {
                                canvas.width = max;
                                canvas.height = max * ratioNeededH;
                            } else if (currentRatioW < ratioNeededW) {
                                canvas.width = min * ratioNeededW;
                                canvas.height = min
                            }
                        } else {
                            canvas.width = max * ratioNeededW;
                            canvas.height = max;
                        }
                    } else {
                        if (currentRatioW === 1) {
                            canvas.width = max;
                            canvas.height = max * ratioNeededH;
                        } else if (img.width > img.height) {
                            canvas.width = max;
                            canvas.height = max * ratioNeededH;
                        } else {
                            if (currentRatioH > ratioNeededH) {
                                canvas.width = max * ratioNeededW;
                                canvas.height = max;
                            } else if (currentRatioH < ratioNeededH) {
                                canvas.width = min;
                                canvas.height = min * ratioNeededH;
                            }
                        }
                    }
                    
                    // draw background white to canvas
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    // draw image to canvas
                    ctx.drawImage(img, (canvas.width - img.width) / 2, (canvas.height - img.height) / 2);
                    const dataURL = canvas.toDataURL('image/png');
                    //var blob = dataURItoBlob(dataURL);

                    const binary = atob(dataURL.split(',')[1]);
                    const array = [];
                    for (var i = 0; i < binary.length; i++) {
                        array.push(binary.charCodeAt(i));
                    }
                    const blob = new Blob([new Uint8Array(array)], {
                        type: 'image/png'
                    });

                    const file = new File([blob], fileCroppie.name, {
                        type: 'image/png'
                    });
                    fileCroppie = file;
                    canvas.remove();
                }

                var reader = new FileReader();
                reader.onload = function(e) {
                    $uploadCrop<?= $id_name ?>.croppie('bind', {
                        url: e.target.result,
                        zoom: 0
                    });
                }
                reader.readAsDataURL(fileCroppie);
                $('#saveimage-<?= $id_name ?>').prop('disabled', false);
                $('#image-name-<?= $id_name ?>').val(fileCroppie.name);
                $('.rotate-<?= $name ?>').prop('disabled', false);
            });

            $('#saveimage-<?= $id_name ?>').on('click', function() {
                $uploadCrop<?= $id_name ?>.croppie('result', {
                    size: {
                        width: <?= $width_crop ?>,
                        height: <?= $height_crop ?>
                    },
                    format: '<?= $format ?>',
                    quality: parseInt('<?= $quality ?>')
                }).then(function(resp) {
                    $('#image-<?= $id_name ?>').val(resp);
                    alert = '<div class="alert alert-success alert-dismissible fade show" role="alert"><?= getLabel('_FILE_SAVE') ?></div>'
                    $('#error-<?= $id_name ?>').html(alert)
                    $(".alert").delay(1500).slideUp(400, function() {
                        $(".alert").alert('close');
                    });
                    $('#image-updated-<?= $id_name ?>').val(1);

                    //Set preview
                    html = '<img src="' + resp + '" style="width:<?= $width ?>px;height:<?= $height ?>px; margin:auto;" />';
                    $("#upload-demo-<?= $id_name ?>").html(html);
                });
            });

            $('.rotate-<?= $id_name ?>').on('click', function() {
                var degree = 90;
                if ($(this).attr('data-type') === "left")
                    degree = -90;
                $uploadCrop<?= $id_name ?>.croppie('rotate', degree);
            });

            $('#delete-<?= $id_name ?>').on('click', function() {
                $('#upload-demo-<?= $id_name ?> > img').attr('src', '<?= UPLOADURL ?>/default_img/crop_img.jpg');
                $('#image-name-<?= $id_name ?>').val('');
                $('#image-<?= $id_name ?>').val('');
                $('#image-updated-<?= $id_name ?>').val(1);
                $uploadCrop<?= $id_name ?>.croppie('bind', {
                    url: '<?= UPLOADURL ?>/default_img/crop_img.jpg'
                });
            });

        });
    </script>
<?php

}

function createPhotogallery($section, $id, $max_size = 100000000, $max_width = null, $max_height = null)
{
    global $db;

    $model = $db->select($section, 'R', "id={$id}");
    $model = array_merge($model, array('subsection' => $section));

    /*if (!lockRecord('news', $_GET['id'])): print $core->msgAlert(_LO_LOCKED, false);
            return; endif;
        */
    require(LIB . 'gallery.class.php');

    $upload = new Gallery($section);
    $upload->view($model, $max_size, $max_width, $max_height);

?>
    <script>
        // Sorting
        // This is for sorting tr elements
        var fixHelper = function(e, ui) {
            ui.children().each(function() {
                $(this).width($(this).width());
            });
            return ui;
        };

        // Make the table sortable and send the new sorting
        $('table tbody').sortable({
            helper: fixHelper,
            update: function(event, ui) {
                var data = $(this).sortable('serialize');

                $.post("controller/controller.php", {
                    realcontroller: 'gallery',
                    action: 'reorder',
                    args: ['<?= $model['subsection'] ?>', <?= $model['id'] ?>, data]
                });
            }
        });
    </script>
<?php

}

function createAttachments($fk_table_id, $column, $fk_record_id, $max_size = 100000000, $cats = false)
{
    global $admincp, $db;

    require(ADMINVIEWSPATH . 'attachment/attachment.view.php');
}

function createSubForm($fk_table_id, $fk_record_id)
{
    global $admincp, $db;

    require(ADMINVIEWSPATH . 'forms/forms.view.php');
}

function passwordValidate($name, $label, $required = false, $value = null, $furtherClasses = null, $tooltip = false, $dimension = 4, $maxLength = null, $minLength = 8, $type = 'CPX2') { 
    createInput('password', $name, $label, $required, $value, $furtherClasses, $tooltip, $dimension); ?>
    <!-- Password CSS -->
    <link rel="stylesheet" href="css/password.css">
    <!-- Password Js -->
    <script src="js/password.js"></script>
    <script>
    $(document).ready(function(){
        $('#<?=$name?>').password();
    });
    </script>
<?php
}

/**
 * Parametri vedi createInput +
 * @param maxLength: Massima lunghezza password
 * @param minLength: Minima lunghezza password
 * @param type: che tipologia: 'TX': qualsiasi stringa, 'AN': Alfanumerico, 'CPX': Alfanumerico maiuscole, 'CPX2': come CPX e in più la punteggiatura
 */
function createPswField($name, $label, $required = false, $value = null, $furtherClasses = null, $tooltip = false, $dimension = 4, $maxLength = null, $minLength = 8, $type = 'CPX2')
{
    createInput('password', $name, $label, $required, $value, $furtherClasses, $tooltip, $dimension);
    $id = paranoia($name);
    $word = "";
    switch ($type) {
        case 'CPX2':
            $word = "La password deve contenere lettere maiuscole, lettere minuscole, numeri e punteggiatura";
            break;
        case 'CPX':
            $word = "La password deve contenere lettere maiuscole, lettere minuscole e numeri";
            break;
        case 'AN':
            $word = "La password deve contenere lettere e numeri";
            break;
        default:
            $word = "";
            break;
    }
?>
    <div class="form-group row" id="div-progress-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label class="col-form-label"><?= getLabel("_PASSWORD_STRENGHT") ?></label>
        </div>
        <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12" id="progress_psw_<?= $id ?>">
            <div class="form-control d-inline-block">
                <div class="progress">
                    <div class=" progress-bar" id="progress_bar_<?= $id ?>" style="width:20%" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <ul>
                <li class='text-danger' id="min_<?= $id ?>">La password deve avere una lunghezza minima di <?= $minLength ?> caratteri</li>
                <?php if ($maxLength !== null) { ?>
                    <li class='text-danger' id="max_<?= $id ?>">La password deve avere una lunghezza massima di <?= $maxLength ?> caratteri</li>
                <?php } ?>
                <?php if (!empty($word)) { ?>
                    <li class='text-danger' id="type_<?= $id ?>"><?= $word ?></li>
                <?php } ?>
            </ul>
        </div>
    </div>
    <div class="clearfix mb-3 d-sm-block d-md-none"></div>
    <?php
    $pass = 1;
    if ($maxLength !== null)
        $pass++;

    if ($type !== 'TX')
        $pass++;
    ?>
    <script type="text/javascript">
        var pass = 100 / <?= $pass ?>;
        var type = "<?= $type ?>";
        var maxL = "<?= $maxLength ?>";
        var minL = parseInt("<?= $minLength ?>");
        $(document).ready(function() {
            $("#div-progress-<?= $id ?>").addClass("hidden");

            $('#<?= $id ?>').keyup(function() {
                var value = $(this).val();
                if (value !== "") {
                    $("#div-progress-<?= $id ?>").removeClass("hidden");
                    checkPattern(value);
                } else {
                    $("#div-progress-<?= $id ?>").addClass("hidden");
                    $(".form-error").removeClass("form-error").addClass("form-submit");
                }
            });
        });

        function checkPattern(value) {
            var current_pass = 0;
            if (maxL !== 'null') {
                maxL = parseInt(maxL);
                if (value.length <= maxL) {
                    current_pass += pass;
                    $("#max_<?= $id ?>").removeClass("text-danger").addClass("text-success");
                } else {
                    $("#max_<?= $id ?>").removeClass("text-success").addClass("text-danger");
                }
            }
            if (value.length >= minL) {
                current_pass += pass;
                $("#min_<?= $id ?>").removeClass("text-danger").addClass("text-success");
            } else {
                $("#min_<?= $id ?>").removeClass("text-success").addClass("text-danger");
            }
            if (type !== "TX") {
                var upperCase = new RegExp('[A-Z]');
                var lowerCase = new RegExp('[a-z]');
                var numbers = new RegExp('[0-9]');
                var punctation = new RegExp('[.,:!?]');
                var check = false;
                switch (type) {
                    case 'AN':
                        check = value.match(lowerCase) && value.match(numbers);
                        break;
                    case 'CPX':
                        check = value.match(lowerCase) && value.match(numbers) && value.match(upperCase);
                        break;
                    case 'CPX2':
                        check = value.match(lowerCase) && value.match(numbers) && value.match(upperCase) && value.match(punctation);
                        break;
                }
                if (check) {
                    $("#type_<?= $id ?>").removeClass("text-danger").addClass("text-success");
                    current_pass += pass;
                } else {
                    $("#type_<?= $id ?>").removeClass("text-success").addClass("text-danger");
                }

            }
            if (current_pass < 95) {
                $(".form-submit").removeClass("form-submit").addClass("form-error");
            } else
                $(".form-error").removeClass("form-error").addClass("form-submit");

            $("#progress_bar_<?= $id ?>").attr("aria-valuenow", current_pass);
            $("#progress_bar_<?= $id ?>").css("width", current_pass + "%");
        }
    </script>
<?php }

function createCKEditor($name, $label, $body = null, $tooltip = false, $dimension = 10)
{

    global $langs;
    $langList = implode(",", array_diff(getIndexedArray($langs->getSiteLanguages(), null, 'symbol'), array('en')));
    $id = paranoia($name);

?>
    <!-- Includo CKEditor-->
    <script type="text/javascript" src="<?= ADMINURL ?>plugin/ckeditor/ckeditor.js"></script>
    <style>
        .ck-editor__editable {
            width: 860px;
            height: 500px;

        }

        .ck-content p {
            font-family: 'Arial';
            line-height: 14px;
            font-size: 14px;
            color: rgb(0, 0, 0) !important;
        }

        .ck-content strong {
            font-weight: bold !important;
        }
    </style>
    <div class="form-group row" id="div-<?= $id ?>">
        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <label for="<?= $id ?>" class="col-form-label"><?= $label ?></label>
        </div>
        <div class="col-lg-10 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
            <!--<div class="row mb-3">
                    <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
                        <select class="form-control" id="dimension-<?= $id ?>">
                            <option value="480">480px</option>
                            <option value="860" selected>860px</option>
                            <option value="1140">1140px</option>
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-<?= $dimension ?> col-sm-12 col-xs-12">
                        Light<label class="switch d-inline-block mx-2">
                            <input type="checkbox" id="<?= $id ?>_darker">
                            <span class="slider round"></span>
                        </label>Dark
                    </div>
                </div>-->
            <div class="row">
                <div id="<?= $id ?>Cnt" class="d-inline-block" style="padding-left:15px;">
                    <textarea id="<?= $id ?>" name="<?= $name ?>" style="width: 660px; height: 500px"><?= $body ?></textarea>
                </div> <?= $tooltip ? tooltip($tooltip) : "" ?>
                <div id="<?= $id ?>-json-alert" class="json-tooltip-container"></div>
            </div>
        </div>
    </div>
    <script>
        ClassicEditor
            .create(document.querySelector('#<?= $id ?>'), {
                removePlugins: ['WProofreader', 'pagination'],
                width: 860,
                height: 400,
                toolbar: ['heading', '|', 'bold', 'italic'],
                /*plugins: ['Autosave'],*/
                autosave: {
                    save(editor) {
                        return saveData<?= $id ?>(editor.getData());
                    }
                }
            })
            .catch(error => {
                console.log(error);
            });

        function saveData<?= $id ?>(data) {
            return new Promise(resolve => {
                setTimeout(() => {
                    $('#<?= $id ?>').html(data);
                    resolve();
                }, 100);
            });
        }
    </script>
<?php
}

?>
<?php
/**
 * Queste funzioni ricreano lo slot per la gestione del template a backend.
 * È concepito per gestire più situazioni.
 * 
 * 2021-06-24 Aggiunta della funzioni printControlGroup*() e printOption*() che servono per creare un gruppo, gestito da un selettore, per mostrarli o nasconderli e selezionare il contenuto appropriato.
 */

?>
<?php function printSlotHeader($slotName, $index, $i)
{ ?>
    <div class="card mb-2 column" style="width: 100%" id="<?= str_replace(' ', '', $slotName) ?>">

        <div class="card-header">
            <div class="row">
                <div class="col-md-10">
                    <?php /*
                <input class="form-control inputselectable" :placeholder="'Titolo della colonna ' + [i + 1]" :name="'blocks[<?= $lang ?>]['+index+'][columns]['+i+'][title]'" /> 
                */
                    ?>
                    <h5><?= $slotName ?></h5>
                </div>
                <div class="col-md-2 text-right">
                    <a data-toggle="collapse" data-target="#slot-<?= $i ?>" aria-expanded="false" aria-controls="column-<?= $i ?>" style="background: none !important; cursor: pointer">
                        <img src="<?= ADMINURL ?>images/icons/general/down.png" style="width: 20px" />
                    </a>
                    <?php /*
                <a href="javascript: void(0);" class="columnhandle">
                    <img src="<?= ADMINURL ?>images/icons/general/move.png" style="width: 20px" />
                </a>
                */ ?>
                </div>
            </div>
        </div>
        <div id="slot-<?= $i ?>" class="collapse slot" aria-labelledby="slot-<?= $i ?>">
            <div class="card-body">

            <?php } ?>
            <?php function printSlotFooter($slotName, $fixedcontent)
            { ?>
            </div>
        </div>
    </div>
<?php } ?>


<?php function printControlGroupHeader($label, $name, $options, $value)
{ ?>
    <div class="row">
        <div class="col-md-2">
            <label><?= $label ?></label>

        </div>
        <div class="col-md-4">
            <select id="<?= paranoia($name) ?>" name="<?= $name ?>" class="form-control">
                <?php foreach ($options as $option) { ?>
                    <option value="<?= paranoia($option['name']) ?>" <?= $value == paranoia($option['name']) ? 'selected' : '' ?>><?= $option['label'] ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <hr>
    <?php foreach ($options as $option) { ?>

    <?php } ?>
<?php } ?>
<?php function printControlGroupFooter($name)
{ ?>
    <script>
        var selected = $('#<?= paranoia($name) ?>').val();
        $('#<?= paranoia($name) ?>').on('change', function() {
            $('.<?= paranoia($name) ?>-options-div').hide();
            $('#<?= paranoia($name) ?>-' + $(this).val()).show();
        });
    </script>
<?php } ?>

<?php function printOptionHeader($selector, $name, $active = false)
{ ?>
    <div class="<?= paranoia($selector) ?>-options-div" id="<?= paranoia($selector) ?>-<?= paranoia($name) ?>" <?= !$active ? 'style="display:none"' : '' ?>>

    <?php } ?>
    <?php function printOptionFooter(){ ?>
    </div>

<?php } ?>