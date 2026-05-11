<?php
if (!defined('_VALID_PHP')) {
    die('Direct access is not allowed.');
}

?>

<style>
    .inputselectable:not(:focus) {
        border: none !important;
        font-weight: bold !important;
        background-color: rgba(0, 0, 0, 0);
    }
</style>

<div class="row">
    <div class="col-md-2">
        <label>Sezioni</label>
    </div>

    <div class="col-md-10" id="blocks-container-<?= $lang ?>">

        <a class="btn btn-outline-success" v-on:click="addBlock()">Aggiungi sezione</a>
        <br><br>
        <div class="sortable-b">
           
                <div class="card block mb-2" v-for="(block, index) in blocks" :data-index="index" style="margin-bottom: 20px">

                    <div class="card-header" :id="'heading-'+index">
                        <div class="row">
                            <div class="col-md-10">
                                <h5 class="mb-0" style="max-width: 700px">
                                    <input type="hidden" v-model="block.sorting" :name="'blocks[<?= $lang ?>]['+index+'][sorting]'" />
                                    <input v-model="block.title" class="form-control inputselectable" :placeholder="'Titolo della sezione ' + [index + 1]" :name="'blocks[<?= $lang ?>]['+index+'][title]'" />
                                </h5>
                            </div>
                            <div class="col-md-2 text-right">
                                <a data-toggle="collapse" :data-target="'#collapse-' + index" aria-expanded="false" :aria-controls="'collapse-' + index" style="background: none !important; cursor: pointer" v-on:click="collapse(index)">
                                    <img src="<?= ADMINURL ?>images/icons/general/down.png" style="width: 20px" />
                                </a>
                                <a href="javascript: void(0);" class="blockhandle">
                                    <img src="<?= ADMINURL ?>images/icons/general/move.png" style="width: 20px" />
                                </a>
                                <a href="javascript: void(0);" v-on:click="remove(index)">
                                    <img src="<?= ADMINURL ?>images/icons/remove.png" />
                                </a>
                            </div>
                        </div>
                    </div>

                    <div :id="'collapse-' + index" class="collapse" :aria-labelledby="'collapse-' + index" data-parent="#blocks-container-<?= $lang ?>">
                        <div class="card-body">
                            <div class="form-group row">

                                <div class="col-xl-2 col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <label class="col-form-label">Template</label>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <select :id="'template-'+index" :name="'blocks[<?= $lang ?>]['+index+'][fk_template_id]'" v-model="block.templateId" class="form-control d-inline-block" v-on:change="changeTemplate(index)">
                                        <option value="0" disabled selected>Seleziona...</option>
                                        <?php foreach ($admincp->controller->getTemplates() as $id => $t) {
                                        ?>
                                            <option value="<?= $id ?>"><?= $t ?></option>
                                        <?php
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2" style="width: 100%" :id="'block-'+index+'-main'"></div>

                            <div class="column-container row sortable-c" :id="'column-container-' + index">


                                <div class="card mb-2 column" style="width: 100%" v-for="(content, i) in block.content">

                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input v-model="content.title" class="form-control inputselectable" :placeholder="'Titolo della colonna ' + [i + 1]" :name="'blocks[<?= $lang ?>]['+index+'][columns]['+i+'][title]'" />
                                            </div>
                                            <div class="col-md-2 text-right">
                                                <a data-toggle="collapse" :data-target="'#column-' + i" aria-expanded="false" :aria-controls="'column-' + i" style="background: none !important; cursor: pointer">
                                                    <img src="<?= ADMINURL ?>images/icons/general/down.png" style="width: 20px" />
                                                </a>
                                                <a href="javascript: void(0);" class="columnhandle">
                                                    <img src="<?= ADMINURL ?>images/icons/general/move.png" style="width: 20px" />
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div :id="'column-' + i" class="collapse" :aria-labelledby="'column-' + i" :data-parent="'#column-container-'+index">
                                        <div class="card-body">
                                            <div class="col-md-12">
                                                <div class="form-group row">
                                                    <label class="col-md-6" style="max-width: 200px !important">Tipo colonna</label>
                                                    <select :id="'contentselector-'+index+'-'+i" :name="'blocks[<?= $lang ?>]['+index+'][columns]['+i+'][type]'" class="form-control col-md-6" style="max-width: 200px !important" v-model="content.type" v-on:change="changeContent(index,i)">
                                                        <option value="" disabled selected>Seleziona...</option>
                                                        <option value="html">HTML</option>
                                                        <option value="image">Immagine</option>
                                                        <option value="video">Video</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12 p-0 m-0" :id="'content-'+index+'-'+i">
                                                <div :id="'icontent-'+index+'-'+i"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                
            </div>
        </div>

    </div>
</div>
<?php include('components/tinymce.js.php'); ?>
<?php include('components/crop.js.php'); ?>
<script>
    var blocks_<?= $lang ?> = new Vue({
        el: '#blocks-container-<?= $lang ?>',
        data: {
            blocks: []
        },
        methods: {
            fetchBlocks() {
                let form_data = new FormData();
                form_data.append('realcontroller', 'pages');
                form_data.append('action', 'fetchBlocks');
                form_data.append('args[lang]', '<?= $lang ?>');
                form_data.append('args[id]', <?= $_GET['id'] ?>);
                $.ajax({
                    type: 'post',
                    url: 'controller/controller.php',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(blocks) {
                        console.log(blocks);
                        if (Array.isArray(blocks)) {
                            //console.log(blocks);
                            blocks.forEach(block => {
                                console.log(block.title);
                                //console.log(block.columns.length);
                                let columns = Array.isArray(block.columns) ? block.columns.length : 0;
                                let columnsSize = 12 / columns;
                                //console.log(columns);
                                blocks_<?= $lang ?>.blocks.push({
                                    title: block.title,
                                    columns: columns,
                                    columnsSize: columnsSize,
                                    templateId: block.fk_template_id,
                                    content: [],
                                    sorting: blocks_<?= $lang ?>.blocks.length
                                    //slots: block.slots
                                });
                                let index = blocks_<?= $lang ?>.blocks.length - 1;

                                //Timeout per permettere la creazione degli elementi
                                setTimeout(function() {
                                    $('#block-' + index + '-main').html(block.slots);
                                }, 500);

                                setTimeout(function() {

                                    //tinyMCE.execCommand('mceAddEditor', true, '<?= paranoia($name) ?>');

                                }, 500);

                                /*if(Array.isArray(block.columns)){
                                    block.columns.forEach(function(columnData, i){
                                        
                                        console.log(columnData.title);
                                        let src = '<?= UPLOADURL ?>gallery/cnt_pages/'+columnData.image;
                                        blocks_<?= $lang ?>.blocks[index].content.push({type: columnData.type, title: columnData.title, content: columnData.content, src: src, url:''});
                                        setTimeout(function(){
                                            switch(columnData.type){
                                                case 'html':
                                                    let text = new tinymceC_<?= $lang ?>({propsData:{index: index, column: i, id:'text-'+index+'-'+i, content: columnData.content}}).$mount('#icontent-'+index+'-'+i);
                                                    text.init();
                                                break;
                                                case 'image':
                                                    
                                                    let crop = new cropC_<?= $lang ?>({propsData:{index: index, column: i, id:'crop-'+index+'-'+i, src: src, name: columnData.image}}).$mount('#icontent-'+index+'-'+i);
                                                    crop.init();
                                                break;
                                            }
                                        }, 100);
                                        

                                        
                                        
                                    });
									
                                }*/
                            });
                        }

                    }
                });
            },
            addBlock() {
                let expanded = false;
                this.blocks.push({
                    title: '',
                    expanded: expanded,
                    columns: 0,
                    columnsSize: 12,
                    templateId: 0,
                    content: [],
                    sorting: this.blocks.length
                });
                //$('.sortable-b').sortable('refresh');
            },
            changeColumns(index) {
                this.blocks[index].columnsSize = 12 / parseInt(this.blocks[index].columns);
                switch (parseInt(this.blocks[index].columns)) {
                    case 1:

                        if (this.blocks[index].content.length == 0) {
                            this.blocks[index].content.push({
                                type: '',
                                title: '',
                                content: '',
                                src: '',
                                url: ''
                            });
                        } else {
                            if (this.blocks[index].content[2] !== undefined) {
                                this.blocks[index].content.pop();
                            }
                            if (this.blocks[index].content[1] !== undefined) {
                                this.blocks[index].content.pop();
                            }
                        }
                        break;
                    case 2:

                        if (this.blocks[index].content.length == 0) {
                            this.blocks[index].content.push({
                                type: '',
                                content: '',
                                src: '',
                                url: ''
                            });
                            this.blocks[index].content.push({
                                type: '',
                                content: '',
                                src: '',
                                url: ''
                            });
                        } else {
                            if (this.blocks[index].content.length == 1) {
                                this.blocks[index].content.push({
                                    type: '',
                                    content: '',
                                    src: '',
                                    url: ''
                                });
                            } else if (this.blocks[index].content.length == 3) {
                                this.blocks[index].content.pop();
                            }
                        }
                        break;
                    case 3:

                        if (this.blocks[index].content.length == 0) {
                            this.blocks[index].content.push({
                                type: '',
                                content: '',
                                src: '',
                                url: ''
                            });
                            this.blocks[index].content.push({
                                type: '',
                                content: '',
                                src: '',
                                url: ''
                            });
                            this.blocks[index].content.push({
                                type: '',
                                content: '',
                                src: '',
                                url: ''
                            });
                        } else {
                            if (this.blocks[index].content.length == 1) {
                                this.blocks[index].content.push({
                                    type: '',
                                    content: '',
                                    src: '',
                                    url: ''
                                });
                                this.blocks[index].content.push({
                                    type: '',
                                    content: '',
                                    src: '',
                                    url: ''
                                });
                            } else if (this.blocks[index].content.length == 2) {
                                this.blocks[index].content.push({
                                    type: '',
                                    content: '',
                                    src: '',
                                    url: ''
                                });
                            }
                        }
                        break;
                }
            },
            changeContent(index, i) {

                /*switch(this.blocks[index].content[i].type){
                    case 'html':
                        //$('#content-'+index+'-'+i).html(tinymce);
                        $('#content-'+index+'-'+i).html('<div id="icontent-'+index+'-'+i+'"></div>');
                        let text = new tinymceC_<?= $lang ?>({propsData:{index: index, column: i, id:'text-'+index+'-'+i}}).$mount('#icontent-'+index+'-'+i);
                        text.init();
                        //console.log(text.id);
                        
                    break;
                    case 'image':
                        $('#content-'+index+'-'+i).html('<div id="icontent-'+index+'-'+i+'"></div>');
                        
                        let crop = new cropC_<?= $lang ?>({propsData:{index: index, column: i, id:'crop-'+index+'-'+i}}).$mount('#icontent-'+index+'-'+i);
                        crop.init();
                    break;
                }*/
            },
            changeTemplate(index) {
                let tid = $('#template-' + index).val();
                let form_data = new FormData();
                form_data.append('realcontroller', 'template');
                form_data.append('action', 'getTemplate');
                form_data.append('args[id]', tid);
                form_data.append('args[index]', index);
                form_data.append('args[lang]', '<?= $lang ?>');

                $.ajax({
                    type: 'post',
                    url: 'controller/controller.php',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: 'html',
                    success: function(template) {
                        //blocks_<?= $lang ?>.blocks[index].main = template;
                        $('#block-' + index + '-main').html(template);
                    }
                })
            },
            collapse(index) {
                this.blocks[index].expanded = !this.blocks[index].expanded;
            },
            remove(index) {
                this.blocks.splice(index, 1);
                $('.sortable-b').sortable('refresh');
            }
        }
    });

    $(document).ready(function() {
        $(document).on('click', 'a[data-toggle="collapse"]', () => {
            $(this).toggleClass('active');
            if ($(this).hasClass('active')) {
                $(this).html('<img src="<?= ADMINURL ?>images/icons/general/down.png" />');
            } else {
                $(this).html('<img src="<?= ADMINURL ?>images/general/up.png" />');
            }
        });



        <?php if ($isUpdate) { ?>
            blocks_<?= $lang ?>.fetchBlocks();
        <?php } ?>

        $('.sortable-b').sortable({
            items: '.block',
            axis: 'y',
            cursor: 'move',
            handle: '.blockhandle',
            containment: 'parent',
            zIndex: 9999,
            start: function (e, ui) {
                $(ui.item).find('textarea').each(function () {
                    tinymce.execCommand('mceRemoveEditor', false, $(this).attr('id'));
                });
            },
            stop: function (e, ui) {
                $(ui.item).find('textarea').each(function () {
                    tinymce.execCommand('mceAddEditor', true, $(this).attr('id'));
                });
                //$('.sortable-c').sortable('refresh');

                var children = $(this).sortable('refreshPositions').children();
                console.log('Positions: ');
                //Loopp through each item in the children array and print out the text.
                let sorting = 0;
                $.each(children, function() {
                    blocks_<?= $lang ?>.blocks[$(this).attr('data-index')].sorting = sorting;
                    sorting++;
                });
            }
        });

        $('.sortable-b').disableSelection();
        
        /*setTimeout(function(){
            $('.sortable-c').sortable({
                items: '.column',
                axis: 'y',
                cursor: 'move',
                handle: '.columnhandle',
                start: function (e, ui) {
                    console.log('colonna');
                    $(ui.item).find('textarea').each(function () {
                        tinymce.execCommand('mceRemoveEditor', false, $(this).attr('id'));
                    });
                },
                stop: function (e, ui) {
                    $(ui.item).find('textarea').each(function () {
                        tinymce.execCommand('mceAddEditor', true, $(this).attr('id'));
                    });
                }
            });
            $('.sortable-c').disableSelection();
            
        }, 1000);*/
    });
</script>