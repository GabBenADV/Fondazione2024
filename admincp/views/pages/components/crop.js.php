<script>
    const cropT_<?= $lang ?> = {
        props: {
            'index': Number,
            'column': Number,
            'id': String,
            'src': String,
            'name': String
        },
        template: `
            
            <div class="col-md-12">
                <div class='row'>
                    <div class="col-md-6">
                        <div :id="'error-crop-'+id"></div>
                    </div>
                </div>
                <div class='row' style="padding-left:15px">
                    <div style="width:300px;height:350px;">
                        <div :id="'upload-view-'+id"></div>
                    </div>
                    <div style="width:300px;">
                        

                        <div class="pb-2 pt-md-4" style="text-align:center">
                            <label class="btn btn-primary mb-1" :for="'loadimage-'+id">
                                <input :id="'loadimage-'+id" type="file" style="display:none;" accept=".png, .jpg, .jpeg" :rel="id">
                                <?= getLabel('_IMG_CHANGE') ?>
                            </label>
                            <input type="hidden" :id="'image-'+id" :name="'blocks[<?= $lang ?>]['+index+'][columns]['+column+'][image][src]'">
                            <input type="hidden" :id="'image-name-'+id" :name="'blocks[<?= $lang ?>]['+index+'][columns]['+column+'][image][name]'" :value="name">
                            <input type="hidden" :id="'image-updated-'+id" :name="'blocks[<?= $lang ?>]['+index+'][columns]['+column+'][image][updated]'" value='0'>
                            <button type="button" class="btn btn-success mb-1" :id="'saveimage-'+id" :rel="id"><?= getLabel('_SAVE') ?></button>
                        </div>
                        <div class="text-center pb-2">
                            <button type="button" data-type="left" :class="'btn btn-secondary mb-1 rotate-'+id" :id="'left-'+id"><?= getLabel('_ROTATE') ?><i class="fa fa-chevron-circle-left"></i></button>
                            <button type="button" data-type="right" :class="'btn btn-secondary mb-1 rotate-'+id" :id="'right-'+id"><?= getLabel('_ROTATE') ?><i class="fa fa-chevron-circle-right"></i></button>
                        </div>
                        <div class='text-center'>
                            <button type="button" class="btn btn-danger mb-1" :id="'delete-'+id" :rel="id"><?= getLabel('_ACTION_DELETE') ?></button>
                        </div>
                        <div class='text-center mt-2 pb-2'>
                            <input class="form-control d-inline-block" type="text" :name="'image-alt-'+id" :id="'image-alt-'+id" placeholder="ALT" />
                        </div>
                    </div>
                    <div :id="'upload-demo-'+id" style="width:300px; height:300px; display:flex;" class="border rounded">
                        <img style='width:300px;height:300px; margin:auto;' :src="src" />
                    </div>
                </div>
                <div :id="'image-'+id+'-json-alert'" class="json-tooltip-container"></div>
            </div>
        `,
        methods:{
            init(){
                cropper = $('#upload-view-'+this.id).croppie({
                    enableExif: true,
                    mouseWheelZoom: 'ctrl',
                    enableOrientation: true,
                    viewport: {
                        width: 300,
                        height: 300
                    },
                    boundary: {
                        width: 300,
                        height: 300
                    }
                });
                if(this.src!==undefined){
                    var url = this.src;
                    $('#saveimage-'+this.id).prop('disabled', false);
                    $('.rotate-'+this.id).prop('disabled', false);
                }
                else{
                    var url = '<?= UPLOADURL ?>default_img/crop_img.jpg';
                    $('#saveimage-'+this.id).prop('disabled', true);
                    $('.rotate-'+this.id).prop('disabled', true);
                }
                
                

                cropper.croppie('bind', {
                    url: url,
                    zoom: 0
                });

                $('#loadimage-'+this.id).on('change', function() {
                    let id = $(this).attr('rel');
                    if (this.files[0].size > $(this).attr('data-size') || this.files[0].size === 0) {
                        alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert"><?= getLabel('_FILE_LARGE') ?></div>'
                        $('#error_'+this.id).html(alert)
                        $(".alert").delay(1500).slideUp(400, function() {
                            $(".alert").alert('close');
                        });
                        return false;
                    }
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        cropper.croppie('bind', {
                            url: e.target.result,
                            zoom: 0
                        });
                    }
                    reader.readAsDataURL(this.files[0]);
                    $('#saveimage-'+id).prop('disabled', false);
                    
                    $('#image-name-'+id).val(this.files[0].name);
                    $('.rotate-'+id).prop('disabled', false);
                });

                $('#saveimage-'+this.id).on('click', function() {
                    console.log('saveclick');
                    let id = $(this).attr('rel');
                    cropper.croppie('result', {
                        size: {
                            width: 300,
                            height: 300
                        },
                        format: 'jpg',
                        quality: .6
                    }).then(function(resp) {
                        $('#image-'+id).val(resp);
                        alert = '<div class="alert alert-success alert-dismissible fade show" role="alert"><?= getLabel('_FILE_SAVE') ?></div>'
                        $('#error-'+id).html(alert)
                        $(".alert").delay(1500).slideUp(400, function() {
                            $(".alert").alert('close');
                        });
                        $('#image-updated-'+id).val(1);

                        //Set preview
                        html = '<img src="' + resp + '" style="width:300px;height:300px; margin:auto;" />';
                        $("#upload-demo-"+id).html(html);
                    });
                });

                $('.rotate-'+this.id).on('click', function() {
                    var degree = 90;
                    if ($(this).attr('data-type') === "left")
                        degree = -90;
                    cropper.croppie('rotate', degree);
                });

                $('#delete-'+this.id).on('click', function() {
                    let id = $(this).attr('rel');
                    $('#upload-demo-'+id+' > img').attr('src', '<?= UPLOADURL ?>/default_img/crop_img.jpg');
                    $('#image-name-'+id).val('');
                    $('#image-'+id).val('');
                    $('#image-updated-'+id).val(1);
                    cropper.croppie('bind', {
                        url: '<?= UPLOADURL ?>/default_img/crop_img.jpg'
                    });
                });

                
            }
        }
    }
    const cropC_<?= $lang ?> = Vue.extend(cropT_<?= $lang ?>);

</script>