<?php
/**
 * AdminCP Site Configuration View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function printConfig()
{
    global $core, $admincp, $langs;
    ?>
    <form id="admin_form" enctype="multipart/form-data" novalidate>
    <?php
    $list = $langs->getSiteLanguages();
    $lang = getIndexedArray($list, 'symbol', 'language');
    createInput('text', 'site_name', 'Nome sito', true, $core->site_name, null, 'Il nome del tuo sito, visualizzato in diversi punti del sistema.');
    createInput('text', 'company', 'Società', false, $core->company, null, 'Questo è il nome della tua società che apparirà nell\'intestazione del sito.');
    createInput('text', 'site_url', 'Url sito', true, $core->site_url, null, 'Inserire Url completo senza slash finale (es. http://www.iltuosito.com)');
    createInput('text', 'site_email', 'Email sito', true, $core->site_email, null, 'Questo è l\'indirizzo email per le notifiche.');
    createSelect(false, 'theme', 'Tema sito', false, $core->getTemplates(APP . "/theme/"), $core->theme);
    createSelect(false, 'site_lang', 'Lingua Frontend', true, $lang, $core->site_lang);
    createSwitch('country_check', 'Controllo nazionalità', 1, $core->country_check);
    createSelect(false, 'site_country', 'Nazione', false, $core->getCountries(), $core->site_country);
    // createTextarea('iubenda', 'Iubenda', false, getValue("iubenda", $core->t_site_settings, "1=1"), null, "Dev'essere salvato nello stile: lingua1:codice|lingua2:codice|etc....");
    foreach($lang as $key => $value) {
    ?>
        <div class="form-group row" id="div-iubenda">
            <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <label for="iubenda" class="col-form-label">Iubenda <?= $value ?></label>
            </div>
            <div class="col-lg-4 col-md-3 col-sm-12 col-xs-12 form-inline">
                <select class="form-control d-inline-block" selected="<?=$lang?>" name="iubenda-<?=$key?>" id="iubenda" style="max-width: 70px;">
                    <option value="<?=$key?>"><?=$key?></option>
                </select>
                <input type="text" name="iubendaCode-<?=$key?>" id="iubenda" value="<?= array_key_exists($key,unserialize(getValue("iubenda",$core->t_site_settings,"1=1"))) ?  unserialize(getValue("iubenda",$core->t_site_settings,"1=1"))[$key] : ''?>" class="form-control justify-content-right" style="max-width: 358px;">
                <div id="iubenda-json-alert" class="json-tooltip-container"></div>
            </div>
        </div>
    <?php
    }
    createTextarea('analytics', 'Google Analytics', false, $core->analytics);
    createSwitch('use_cache', 'Usare Cache', 1, $core->use_cache);
    createSwitch('offline', 'Offline', 1, $core->offline);
    createInput('text', 'offline_data', 'Data fine offline', false, $core->offline_data, 'datetimepicker', 'Questa è la data entro cui mostrare il contenuto offline');
    createInput('text', 'recaptcha_public', 'Recaptcha pubblico', false, $core->recaptcha_public);
    createInput('text', 'recaptcha_secret', 'Recaptcha segreto', false, $core->recaptcha_secret);
    createInput('text', 'perpage', 'Elementi per pagina', false, $core->frontend_perpage);
    ?>

    <script>
        $(document).ready(function() {
            function checkCountry() {
                if($('#country_check').prop('checked'))
                    $('#div-site_country').show();
                else
                    $('#div-site_country').hide();
            }

            function checkOffline() {
                if($('#offline').prop('checked'))
                    $('#div-offline_data').show();
                else
                    $('#div-offline_data').hide();
            }

            $('#country_check').on('change',function() {
                checkCountry();
            });
            
            $('#offline').on('change',function() {
                checkOffline();
            });

            checkCountry();
            checkOffline();
        });
    </script>
    <?php 
    formController('core', 'updateSiteConfig');
}
?>
