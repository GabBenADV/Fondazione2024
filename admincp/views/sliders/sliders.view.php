<?php
/**
 * Slider
 */
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

function printSlider(){
    global $admincp, $db, $core, $langs;
    
    $langList = getIndexedArray($langs->getSiteLanguages(), 'symbol', 'language_it');

    formController('sliders', 'add', true, array(), 'add_slide', true);
?>

    <input type="hidden" value='10000000' id='MAX_SIZE'>
    <input type="hidden" value='1920' id='WIDTH'>
    <input type="hidden" value='400' id='HEIGHT'>
    <script>
        $(document).ready(function(){
            var data = $(".alert.alert-light.alert-dismissible").html();
            data= data.replace('WIDTH', $('#WIDTH').val());
            data= data.replace('HEIGHT', $('#HEIGHT').val());
            $(".alert.alert-light.alert-dismissible").html(data);
            $("#dim_bottom").html(data);
        });
    </script>

    <h5><?= getLabel('_SLIDER_LOADED') ?></h5>
    <div class='row mb-3'>
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-xs-6">
            <select class="form-control d-inline-block" name="languages" id="languages">
                <?php foreach($langList as $id=>$val){ ?>
                <option value="<?= $id ?>" <?= ($id==$core->site_lang) ? 'selected' : ''; ?>><?= $val ?></option>
                <?php } ?>
            </select>
        </div>
    </div>

    <?php foreach($langList as $lang=>$language){ ?>
        <div class="slider-lang hidden" id='slider-lang-<?= $lang ?>'>
            <h6><?= getLabel('_SLIDERS') . " " . $language ?></h6>
            <form id="update_slide_<?= $lang ?>" enctype="multipart/form-data" novalidate>
                <div class='error'></div>
                <ul class="menu-tree" style="list-style-type: none;">
                <?php 
                $slides = $admincp->controller->getAll($lang);
                    if(is_array($slides)){
                        foreach($slides as $s){ ?>
                            <li id="list-<?= $s['id'] ?>" class='row mb-3 p-3 bg-light rounded shadow'>
                            <input type="hidden" name="ids[<?= $s['id'] ?>]" >
                                
                                <div class="col-md-3 text-center my-auto"> 
                                    <img class='img_slider' id="image-<?= $s['id'] ?>" src="<?= UPLOADURL. 'slider/'. $s['filepath'] ?>" style="height: inherit; width: inherit;"/>
                                </div>
                                
                                <div class="col-md-1 mb-3 text-center my-auto"> 
                                    <label class="btn btn-secondary" for="loadimage-<?= $s['id'] ?>">
                                        <input name="img-<?= $s['id'] ?>" class='loadimg' id="loadimage-<?= $s['id'] ?>" type="file" style="display:none;" accept=".png, .jpg, .jpeg" data-id='<?= $s['id'] ?>'>
                                        <?= getLabel('_IMG_CHANGE') ?>
                                    </label>
                                </div>
                                
                                <div class="col-md-1 mb-3 text-center my-auto">
                                    <label class="switch">
                                        <input type="checkbox" name="active[<?= $s['id'] ?>]" value="1" <?= $s['active'] ? 'checked' : '' ?>>
                                        <span class="slider round"></span> 
                                    </label>
                                </div>

                                <div class="col-md-2 mb-3 my-auto"> 
                                    <input class="form-control" type="text" name="link_url[<?= $s['id'] ?>]" value="<?= $s['link_url'] ?>" placeholder="<?= getLabel('_URL')?>"/>
                                </div>

                                <div class="col-md-3 mb-3 my-auto"> 
                                    <input class="form-control" type="text" name="alt[<?= $s['id'] ?>]" value="<?= $s['alt'] ?>" placeholder="ALT"/>
                                </div>
                                
                                <div class="col-md-1 mb-3 text-center my-auto"> 
                                    <input class="form-control" type="text" name="delay[<?= $s['id'] ?>]" value="<?= $s['delay']/1000 ?>" placeholder="<?= getLabel('_SLIDER_DELAY')?>"/>
                                </div>
								
                                <div class="col-md-1 mb-3 text-center my-auto">
                                    <?php createAction('js', 'delete', $s['id'], 'delete'); ?>
                                </div>
								
                            </li>
                    <?php } 
                }?>
                </ul>

                <div class='pt-4 pl-2 pb-4'>
                    <button type="submit" class="btn btn-outline-primary"><?= getLabel('_ACTION_UPDATE') . " " . getLabel('_SLIDERS') ?></button>
                </div>

            </form>
        </div>
        <?php
        formController('sliders', 'update', false, array(), 'update_slide_'."$lang", true);
    } ?>

    <h5 class='pt-3'><?= getLabel('_SLIDER_NEW') ?></h5><p id="dim_bottom"></p>
    <div class="bg-secondary mb-3 p-3 rounded shadow text-white">
        <form id="add_slide" enctype="multipart/form-data" novalidate class="ml-2">
            <?php createFileInput('file','Inserire un file:', true, 10000000, 'image', false, 4, 1920, 400); ?>
            <input type='hidden' value="<?= $core->site_lang ?>" name='lang_new' id='lang_new'>
            <div class="col-md-2 col-xs-12 d-inline-block pl-0">
                <button type="submit" class="btn btn-outline-light"><?= getLabel('_ACTION_ADD') ?></button>
            </div>
        </form>
    </div>

    <?php createDialog('delete-dialog', getLabel('_ACTION_DELETE_TITLE'), getLabel('_ACTION_DELETE_SUBTITLE'), array('action' => 'delete', 'label' => getLabel('_ACTION_DELETE'))); ?>

    <script type="text/javascript" src="js/tree/jquery.tree.js"></script> 
    <script>
    $(document).ready(function () {

        $('.loadimg').on('change', function () { 
            var id= $(this).attr('data-id');
            var file = this.files[0];
            var elem = $(this);
            if(file.size > $('#MAX_SIZE').val() || file.size==0){
                alert='<div class="alert alert-danger alert-dismissible fade show" role="alert"><?= getLabel('_FILE_LARGE') ?></div>'
                $('.error').html(alert)
                $(".alert").delay(1500).slideUp(400, function() {
                    $(".alert").alert('close');
                });
                elem.parent().addClass('btn-danger').removeClass('btn-secondary').removeClass('btn-success');
                elem.val(''); 
                return false;
            }else{
                image= new Image()
                image.src = window.URL.createObjectURL(file);
                image.onload = function(){
                    var width = image.naturalWidth,
                        height = image.naturalHeight;
                    if(width != $('#WIDTH').val() && height != $('#HEIGHT').val()) {
                        error="<?= getLabel('_IMG_LARGE_DIM') ?>";
                        error= error.replace('WIDTH', $('#WIDTH').val());
                        error= error.replace('HEIGHT', $('#HEIGHT').val());
                        alert="<div class='alert alert-danger alert-dismissible fade show' role='alert'>"+ error +"</div>"
                        $('.error').html(alert)
                        $(".alert").delay(1500).slideUp(400, function() {
                            $(".alert").alert('close');
                        });
                        elem.parent().addClass('btn-danger').removeClass('btn-secondary').removeClass('btn-success');
                        elem.val('');
                    }else{
                        elem.parent().addClass('btn-success').removeClass('btn-secondary').removeClass('btn-danger');
                    }
                };
            }
        });

        $('.menu-tree').sortable({
            placeholder: "ui-state-highlight",
            update: function (event, ui){
                ajaxCall('<?= $admincp->do ?>', 'reorder', null, $(this).sortable('toArray'), showResponse);
            }
        });

        $('a.delete').on('click',function(){
            $('#delete-button').attr('data-id', $(this).attr('data-id'));
            $('#delete-dialog').modal('toggle');

        });

        $('#delete-button').on('click',function(){
            var id = $(this).attr('data-id');
            ajaxCall('<?= $admincp->do ?>', 'delete', null, [id], showResponse);
        });

        function checkLang(){
            var l= $('#languages').val();
            $('.slider-lang:not(.hidden)').addClass('hidden');
            $('#slider-lang-'+l).removeClass('hidden');
            $('#lang_new').val(l);
        }        
        $('#languages').on('change',function() {
            checkLang();
        });

        checkLang();
    });
    </script>

<?php
}

?>