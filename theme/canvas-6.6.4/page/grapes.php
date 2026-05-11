<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');
global $db, $core, $frontend;


?>

<div id="gjs">
</div>
<link rel="stylesheet" type="text/css" href="<?= THEMEURL ?>include/grapesjs/grapes.min.css">
<script src="<?= THEMEURL ?>include/grapesjs/grapes.min.js"></script>
<script src="<?= THEMEURL ?>include/grapesjs/grapesjs-blocks-bootstrap4.min.js"></script>
<link href="<?= THEMEURL ?>include/grapesjs/gjs-preset-webpage/grapesjs-preset-webpage.min.css" rel="stylesheet" />
<script src="<?= THEMEURL ?>include/grapesjs/gjs-preset-webpage/grapesjs-preset-webpage.min.js"></script>

<!-- <div id="blocks"></div> -->

<script>
    var editor = grapesjs.init({
        container: '#gjs',
        height: '700px',
        width: '100%',
        avoidInlineStyle: 1,
        fromElement: 1,
        showOffsets: 1,
        assetManager: {
            embedAsBase64: 1,
            //assets: images
        },
        selectorManager: {
            componentFirst: true
        },
        styleManager: {
            clearProperties: 1
        },
        storageManager: {
            autoload: 1
        },
        plugins: ['gjs-preset-webpage', 'grapesjs-blocks-bootstrap4'],
        pluginsOpts: {
            'gjs-preset-webpage': {
                modalImportTitle: 'Import Template',
                modalImportLabel: '<div style="margin-bottom: 10px; font-size: 13px;">Paste here your HTML/CSS and click Import</div>',
                modalImportContent: function(editor) {
                    return editor.getHtml() + '<style>' + editor.getCss() + '</style>'
                },
                filestackOpts: false,
                aviaryOpts: false,
                formsOpts: false,
                countdownOpts: false,
                navbarOpts: false,
                blocksBasicOpts: false,
                customStyleManager: [{
                    name: 'General',
                    buildProps: ['float', 'display', 'position', 'top', 'right', 'left', 'bottom'],
                    properties: [{
                            name: 'Alignment',
                            property: 'float',
                            type: 'radio',
                            defaults: 'none',
                            list: [{
                                    value: 'none',
                                    className: 'fa fa-times'
                                },
                                {
                                    value: 'left',
                                    className: 'fa fa-align-left'
                                },
                                {
                                    value: 'right',
                                    className: 'fa fa-align-right'
                                }
                            ],
                        },
                        {
                            property: 'position',
                            type: 'select'
                        }
                    ],
                }, {
                    name: 'Dimension',
                    open: false,
                    buildProps: ['width', 'flex-width', 'height', 'max-width', 'min-height', 'margin', 'padding'],
                    properties: [{
                        id: 'flex-width',
                        type: 'integer',
                        name: 'Width',
                        units: ['px', '%'],
                        property: 'flex-basis',
                        toRequire: 1,
                    }, {
                        property: 'margin',
                        properties: [{
                                name: 'Top',
                                property: 'margin-top'
                            },
                            {
                                name: 'Right',
                                property: 'margin-right'
                            },
                            {
                                name: 'Bottom',
                                property: 'margin-bottom'
                            },
                            {
                                name: 'Left',
                                property: 'margin-left'
                            }
                        ],
                    }, {
                        property: 'padding',
                        properties: [{
                                name: 'Top',
                                property: 'padding-top'
                            },
                            {
                                name: 'Right',
                                property: 'padding-right'
                            },
                            {
                                name: 'Bottom',
                                property: 'padding-bottom'
                            },
                            {
                                name: 'Left',
                                property: 'padding-left'
                            }
                        ],
                    }],
                }, {
                    name: 'Typography',
                    open: false,
                    buildProps: ['font-family', 'font-size', 'font-weight', 'letter-spacing', 'color', 'line-height', 'text-align', 'text-decoration', 'text-shadow'],
                    properties: [{
                            name: 'Font',
                            property: 'font-family'
                        },
                        {
                            name: 'Weight',
                            property: 'font-weight'
                        },
                        {
                            name: 'Font color',
                            property: 'color'
                        },
                        {
                            property: 'text-align',
                            type: 'radio',
                            defaults: 'left',
                            list: [{
                                    value: 'left',
                                    name: 'Left',
                                    className: 'fa fa-align-left'
                                },
                                {
                                    value: 'center',
                                    name: 'Center',
                                    className: 'fa fa-align-center'
                                },
                                {
                                    value: 'right',
                                    name: 'Right',
                                    className: 'fa fa-align-right'
                                },
                                {
                                    value: 'justify',
                                    name: 'Justify',
                                    className: 'fa fa-align-justify'
                                }
                            ],
                        }, {
                            property: 'text-decoration',
                            type: 'radio',
                            defaults: 'none',
                            list: [{
                                    value: 'none',
                                    name: 'None',
                                    className: 'fa fa-times'
                                },
                                {
                                    value: 'underline',
                                    name: 'underline',
                                    className: 'fa fa-underline'
                                },
                                {
                                    value: 'line-through',
                                    name: 'Line-through',
                                    className: 'fa fa-strikethrough'
                                }
                            ],
                        }, {
                            property: 'text-shadow',
                            properties: [{
                                    name: 'X position',
                                    property: 'text-shadow-h'
                                },
                                {
                                    name: 'Y position',
                                    property: 'text-shadow-v'
                                },
                                {
                                    name: 'Blur',
                                    property: 'text-shadow-blur'
                                },
                                {
                                    name: 'Color',
                                    property: 'text-shadow-color'
                                }
                            ],
                        }
                    ],
                }, {
                    name: 'Decorations',
                    open: false,
                    buildProps: ['opacity', 'border-radius', 'border', 'box-shadow', 'background-bg'],
                    properties: [{
                        type: 'slider',
                        property: 'opacity',
                        defaults: 1,
                        step: 0.01,
                        max: 1,
                        min: 0,
                    }, {
                        property: 'border-radius',
                        properties: [{
                                name: 'Top',
                                property: 'border-top-left-radius'
                            },
                            {
                                name: 'Right',
                                property: 'border-top-right-radius'
                            },
                            {
                                name: 'Bottom',
                                property: 'border-bottom-left-radius'
                            },
                            {
                                name: 'Left',
                                property: 'border-bottom-right-radius'
                            }
                        ],
                    }, {
                        property: 'box-shadow',
                        properties: [{
                                name: 'X position',
                                property: 'box-shadow-h'
                            },
                            {
                                name: 'Y position',
                                property: 'box-shadow-v'
                            },
                            {
                                name: 'Blur',
                                property: 'box-shadow-blur'
                            },
                            {
                                name: 'Spread',
                                property: 'box-shadow-spread'
                            },
                            {
                                name: 'Color',
                                property: 'box-shadow-color'
                            },
                            {
                                name: 'Shadow type',
                                property: 'box-shadow-type'
                            }
                        ],
                    }, {
                        id: 'background-bg',
                        property: 'background',
                        type: 'bg',
                    }, ],
                }, {
                    name: 'Extra',
                    open: false,
                    buildProps: ['transition', 'perspective', 'transform'],
                    properties: [{
                        property: 'transition',
                        properties: [{
                                name: 'Property',
                                property: 'transition-property'
                            },
                            {
                                name: 'Duration',
                                property: 'transition-duration'
                            },
                            {
                                name: 'Easing',
                                property: 'transition-timing-function'
                            }
                        ],
                    }, {
                        property: 'transform',
                        properties: [{
                                name: 'Rotate X',
                                property: 'transform-rotate-x'
                            },
                            {
                                name: 'Rotate Y',
                                property: 'transform-rotate-y'
                            },
                            {
                                name: 'Rotate Z',
                                property: 'transform-rotate-z'
                            },
                            {
                                name: 'Scale X',
                                property: 'transform-scale-x'
                            },
                            {
                                name: 'Scale Y',
                                property: 'transform-scale-y'
                            },
                            {
                                name: 'Scale Z',
                                property: 'transform-scale-z'
                            }
                        ],
                    }]
                }, {
                    name: 'Flex',
                    open: false,
                    properties: [{
                        name: 'Flex Container',
                        property: 'display',
                        type: 'select',
                        defaults: 'block',
                        list: [{
                                value: 'block',
                                name: 'Disable'
                            },
                            {
                                value: 'flex',
                                name: 'Enable'
                            }
                        ],
                    }, {
                        name: 'Flex Parent',
                        property: 'label-parent-flex',
                        type: 'integer',
                    }, {
                        name: 'Direction',
                        property: 'flex-direction',
                        type: 'radio',
                        defaults: 'row',
                        list: [{
                            value: 'row',
                            name: 'Row',
                            className: 'icons-flex icon-dir-row',
                            title: 'Row',
                        }, {
                            value: 'row-reverse',
                            name: 'Row reverse',
                            className: 'icons-flex icon-dir-row-rev',
                            title: 'Row reverse',
                        }, {
                            value: 'column',
                            name: 'Column',
                            title: 'Column',
                            className: 'icons-flex icon-dir-col',
                        }, {
                            value: 'column-reverse',
                            name: 'Column reverse',
                            title: 'Column reverse',
                            className: 'icons-flex icon-dir-col-rev',
                        }],
                    }, {
                        name: 'Justify',
                        property: 'justify-content',
                        type: 'radio',
                        defaults: 'flex-start',
                        list: [{
                            value: 'flex-start',
                            className: 'icons-flex icon-just-start',
                            title: 'Start',
                        }, {
                            value: 'flex-end',
                            title: 'End',
                            className: 'icons-flex icon-just-end',
                        }, {
                            value: 'space-between',
                            title: 'Space between',
                            className: 'icons-flex icon-just-sp-bet',
                        }, {
                            value: 'space-around',
                            title: 'Space around',
                            className: 'icons-flex icon-just-sp-ar',
                        }, {
                            value: 'center',
                            title: 'Center',
                            className: 'icons-flex icon-just-sp-cent',
                        }],
                    }, {
                        name: 'Align',
                        property: 'align-items',
                        type: 'radio',
                        defaults: 'center',
                        list: [{
                            value: 'flex-start',
                            title: 'Start',
                            className: 'icons-flex icon-al-start',
                        }, {
                            value: 'flex-end',
                            title: 'End',
                            className: 'icons-flex icon-al-end',
                        }, {
                            value: 'stretch',
                            title: 'Stretch',
                            className: 'icons-flex icon-al-str',
                        }, {
                            value: 'center',
                            title: 'Center',
                            className: 'icons-flex icon-al-center',
                        }],
                    }, {
                        name: 'Flex Children',
                        property: 'label-parent-flex',
                        type: 'integer',
                    }, {
                        name: 'Order',
                        property: 'order',
                        type: 'integer',
                        defaults: 0,
                        min: 0
                    }, {
                        name: 'Flex',
                        property: 'flex',
                        type: 'composite',
                        properties: [{
                            name: 'Grow',
                            property: 'flex-grow',
                            type: 'integer',
                            defaults: 0,
                            min: 0
                        }, {
                            name: 'Shrink',
                            property: 'flex-shrink',
                            type: 'integer',
                            defaults: 0,
                            min: 0
                        }, {
                            name: 'Basis',
                            property: 'flex-basis',
                            type: 'integer',
                            units: ['px', '%', ''],
                            unit: '',
                            defaults: 'auto',
                        }],
                    }, {
                        name: 'Align',
                        property: 'align-self',
                        type: 'radio',
                        defaults: 'auto',
                        list: [{
                            value: 'auto',
                            name: 'Auto',
                        }, {
                            value: 'flex-start',
                            title: 'Start',
                            className: 'icons-flex icon-al-start',
                        }, {
                            value: 'flex-end',
                            title: 'End',
                            className: 'icons-flex icon-al-end',
                        }, {
                            value: 'stretch',
                            title: 'Stretch',
                            className: 'icons-flex icon-al-str',
                        }, {
                            value: 'center',
                            title: 'Center',
                            className: 'icons-flex icon-al-center',
                        }],
                    }]
                }],
            },
            'grapesjs-blocks-bootstrap4': {
                blocks: {
                    header: false,
                },
                blockCategories: {
                    forms: false,
                    components: false,
                },
                labels: {
                }
            },
        },
        canvas: {
            styles: [
                '<?= THEMEURL ?>css/tinymce-preview.css'
            ],
        }
    });

    //Pannello in alto
    var pn = editor.Panels;
    var modal = editor.Modal;
    var cmdm = editor.Commands;

    /* cmdm.add('canvas-clear', function() {
        if (confirm('Are you sure to clean the canvas?')) {
            var comps = editor.DomComponents.clear();
            setTimeout(function() {
                localStorage.clear()
            }, 0)
        }
    }); */

    cmdm.add('set-device-desktop', {
        run: function(ed) {
            ed.setDevice('Desktop')
        },
        stop: function() {},
    });
    cmdm.add('set-device-tablet', {
        run: function(ed) {
            ed.setDevice('Tablet')
        },
        stop: function() {},
    });
    cmdm.add('set-device-mobile', {
        run: function(ed) {
            ed.setDevice('Mobile portrait')
        },
        stop: function() {},
    });

    //Blocchi
    var blockManager = editor.BlockManager;
    blockManager.add('row', {
        label: 'Row',
        attributes: {
            class: 'gjs-block-section',
        },
        category: 'Layout',
        content: {
            classes: ['row', 'pt-3'],
            //components: '<div class="row pt-3"></div>',
        },
    });
    blockManager.add('2-col', {
        label: '2 Column',
        attributes: {
            class: 'gjs-block-section',
        },
        category: 'Layout',
        content: '<div class="col-lg-6 pt-2"></div><div class="col-lg-6 pt-2"></div>',
    });
    blockManager.add('3-col', {
        label: '3 Column',
        attributes: {
            class: 'gjs-block-section',
        },
        category: 'Layout',
        content: '<div class="col-lg-4 pt-2"></div><div class="col-lg-4 pt-2"></div><div class="col-lg-4 pt-2"></div>',
    });
    blockManager.add('4-col', {
        label: '4 Column',
        attributes: {
            class: 'gjs-block-section',
        },
        category: 'Layout',
        content: '<div class="col-lg-3 pt-2"></div><div class="col-lg-3 pt-2"></div><div class="col-lg-3 pt-2"></div><div class="col-lg-3 pt-2"></div>',
    });

    blockManager.add('image', {
        label: 'Image',
        attributes: {
            class: 'gjs-block-section fa fa-image'
        },
        category: 'Content',
        content: {
            type: 'image',
            select: true,
        },
        activate: true,
    });
    blockManager.add('button-link', {
        label: 'Button Link',
        attributes: {
            class: 'gjs-block-section'
        },
        category: 'Content',
        content: '<a class="button" href="https://google.com">Text</a>',
    });
    blockManager.add('blockquote', {
        label: 'Blockquote',
        attributes: {
            class: 'fa fa-quote-right gjs-block'
        },
        category: 'Content',
        content: '<blockquote>Text</blockquote>',
    });

    // Do stuff on load
    /*editor.on('load', function() {
        var $ = grapesjs.$;

        // Load and show settings and style manager
        var openTmBtn = pn.getButton('views', 'open-tm');
        openTmBtn && openTmBtn.set('active', 1);
        var openSm = pn.getButton('views', 'open-sm');
        openSm && openSm.set('active', 1);

        // Add Settings Sector
        var traitsSector = $('<div class="gjs-sm-sector no-select">' +
            '<div class="gjs-sm-title"><span class="icon-settings fa fa-cog"></span> Settings</div>' +
            '<div class="gjs-sm-properties" style="display: none;"></div></div>');
        var traitsProps = traitsSector.find('.gjs-sm-properties');
        traitsProps.append($('.gjs-trt-traits'));
        $('.gjs-sm-sectors').before(traitsSector);
        traitsSector.find('.gjs-sm-title').on('click', function() {
            var traitStyle = traitsProps.get(0).style;
            var hidden = traitStyle.display == 'none';
            if (hidden) {
                traitStyle.display = 'block';
            } else {
                traitStyle.display = 'none';
            }
        });

        // Open block manager
        var openBlocksBtn = editor.Panels.getButton('views', 'open-blocks');
        openBlocksBtn && openBlocksBtn.set('active', 1);

    });*/
</script>