<script>
    const tinymceT_<?= $lang ?> = {
        props: {
            'index': Number,
            'column': Number,
            'id': String,
            'content': String
        },
        template: '<div class="col-md-12"><div class="d-inline-block" :id="id+\'Cnt\'"><textarea :id="id" :name="\'blocks[<?= $lang ?>][\'+index+\'][columns][\'+column+\'][content]\'">{{content}}</textarea></div></div>',
        /*data: () => {
            return{
                id: this.id
            }
        },*/
        methods: {
                init(){
                
                    tinyMCE.init({
                    selector: "#"+this.id,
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
                        "nanospell": "<?= ADMINURL ?>plugin/nanospell/plugin.js",
                        'bootstrap4grid': '<?= ADMINURL ?>plugin/bootstrap4grid/plugin.min.js',

                    },
                    nanospell_dictionary: "en<?= ",$langList" ?>", //Impostazione nanospell 
                    file_browser_callback: function(fieldName, url, objectType, w) {
                        filemanager(fieldName, url, objectType, w);
                    },
                    filemanager_access_key: "<?= sha1($_SERVER['HTTP_HOST'] . 'de2e3d2269b9f1') ?>",
                    content_css: "<?= THEMEURL ?>css/tinymce-preview.css, https://netdna.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css",
                    skin: 'custom',
                    width: '100%',
                    height: 400,
                    resize: 'both',
                    relative_urls: false,
                    remove_script_host: true,
                    convert_urls: true,
                    valid_elements: '*[*]',
                    templates: "<?= ADMINURL ?>plugin/templates/template.php?t=<?= time() ?>",
                    setup: function(editor) {
                        editor.on('change', function() {
                            editor.save();
                        });
                    }
                });
            }
            
        }
    };
    const tinymceC_<?= $lang ?> = Vue.extend(tinymceT_<?= $lang ?>);
</script>