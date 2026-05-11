<?php

/**
 * Gestione galleria, AdminCP
 * 2015-09-07: Cristiano
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');
global $admincp;
?>
<!-- blueimp Gallery styles -->
<link rel="stylesheet" href="js/jquery-file-upload/Gallery/css/blueimp-gallery.min.css">
<!-- CSS to style the file input field as button and adjust the Bootstrap progress bars -->
<link rel="stylesheet" href="js/jquery-file-upload/css/jquery.fileupload.css">
<link rel="stylesheet" href="js/jquery-file-upload/css/jquery.fileupload-ui.css">

<div class="cf sepH_b">

    <div class="dp100">
        <div>
            <br>
            <!-- The file upload form used as target for the file upload widget -->
            <form id="fileupload" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="subsection_id" value="<?= $model['id'] ?>">
                <input type="hidden" id='max_file_size' value="<?= $max_size ?>">
                <input type="hidden" id='max_width' value="<?= $max_width ?>">
                <input type="hidden" id='max_height' value="<?= $max_height ?>">
                <input type="hidden" name="subsection" value="<?= $model['subsection'] ?>">
                <!-- The fileupload-buttonbar contains buttons to add/delete files and start/cancel the upload -->
                <div>
                    <?php if (isset($max_width) && isset($max_height)) { ?>
                        <p><?= getLabel('_CROP_INFO') ?> <b><?= $max_width ?></b> X <b><?= $max_height ?></b> px</p>
                    <?php } ?>
                </div>
                <div class="row fileupload-buttonbar">
                    <div class="col-lg-7">
                        <!-- The fileinput-button span is used to style the file input field as button -->
                        <span class="btn btn-success fileinput-button">
                            <span><?= getLabel('_ADD') ?>...</span>
                            <input type="file" name="files[]" accept="image/*" multiple>
                        </span>
                        <button type="submit" class="btn btn-outline-primary start">
                            <span><?= getLabel('_LOAD') ?></span>
                        </button>
                        <button type="reset" class="btn btn-outline-secondary cancel">
                            <span><?= getLabel('_CANC_LOAD') ?></span>
                        </button>
                        <button type="button" class="btn btn-outline-danger delete">
                            <span><?= getLabel('_ACTION_DELETE') ?></span>
                        </button>
                        <input type="checkbox" class="toggle">
                        <!-- The global file processing state -->
                        <span class="fileupload-process"></span>

                    </div>
                    <!-- The global progress state -->
                    <div class="col-lg-5 fileupload-progress fade">
                        <!-- The global progress bar -->
                        <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar progress-bar-success" style="width:0%;"></div>
                        </div>
                        <!-- The extended global progress state -->
                        <div class="progress-extended">&nbsp;</div>
                    </div>
                </div>
                <!-- The table listing the files available for upload/download -->
                <table role="presentation" class="table table-striped">
                    <tbody class="files"></tbody>
                </table>
            </form>
        </div>
        <!-- The blueimp Gallery widget -->
        <div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls" data-filter=":even">
            <div class="slides"></div>
            <h3 class="title"></h3>
            <a class="prev">‹</a>
            <a class="next">›</a>
            <a class="close">×</a>
            <a class="play-pause"></a>
            <ol class="indicator"></ol>
        </div>

        <!-- The template to display files available for upload -->
        <script id="template-upload" type="text/x-tmpl">
            {% for (var i=0, file; file=o.files[i]; i++) { %}
                <tr class="template-upload">
                    <td>
                        <span class="preview"></span>
                    </td>
                    <td>
                        <p class="name">{%=file.name%}</p>
                        <strong class="error text-danger"></strong>
                        <label class="title" style="display:none">
                            <span>Title:</span><br>
                            <input name="title[]" class="form-control">
                        </label>
                    </td>
                    <td>
                        <p class="size"><?= getLabel('_LOADING') ?>...</p>
                        <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="progress-bar progress-bar-success" style="width:0%;"></div></div>
                    </td>
                    <td>
                        {% if (!i && !o.options.autoUpload) { %}
                            <button class="btn btn-outline-primary start" disabled>
                                
                                <span><?= getLabel('_LOAD') ?></span>
                            </button>
                        {% } %}
                        {% if (!i) { %}
                            <button class="btn btn-outline-secondary cancel">
                                
                                <span><?= getLabel('_CANC') ?></span>
                            </button>
                        {% } %}
                    </td>
                </tr>
            {% } %}
        </script>

        <!-- The template to display files available for download -->
        <script id="template-download" type="text/x-tmpl">
            {% for (var i=0, file; file=o.files[i]; i++) { %}
                <tr class="template-download" id="file-{%=file.id%}">
                    <td>
                        <span class="preview">
                            {% if (file.thumbnailUrl) { %}
                                <a href="{%=file.url%}" title="{%=file.name%}" download="{%=file.name%}" data-gallery><img src="{%=file.thumbnailUrl%}"></a>
                            {% } %}
                        </span>
                    </td>
                    <td>
                        {% if (file.title) { %}
                            <p class="title"><strong>{%=file.title%}</strong></p>
                        {% } %}
                        <p class="name">
                            {% if (file.url) { %}
                                <a href="{%=file.url%}" title="{%=file.name%}" download="{%=file.name%}" {%=file.thumbnailUrl?'data-gallery':''%}>{%=file.name%}</a>
                            {% } else { %}
                                <span>{%=file.name%}</span>
                            {% } %}
                        </p>
                        {% if (file.error) { %}
                            <div><span class="label label-danger"><?= getLabel('_ERROR') ?></span> {%=file.error%}</div>
                        {% } %}
                    </td>
                    <td>
                        {% if (file.title) { %}
                            <p class="title"><strong>{%=file.title%}</strong></p>
                        {% } %}

                        <div class="input-group" style="margin:0">
                            {% if (file.description) { %}
                                <input type="text" name="description[]" rel="{%=file.id%}" value="{%=file.description%}" class="form-control description-text" placeholder="<?= getLabel('_DESCRIPTION') ?>"/>
                            {% } else { %}
                                <input type="text" name="description[]" rel="{%=file.id%}" value="" class="form-control description-text" placeholder="<?= getLabel('_DESCRIPTION') ?>"/>
                            {% } %}
                            <span class="input-group-btn">
                                <button class="btn btn-default" rel="{%=file.id%}" type="button"><i class="fa fa-save"></i></button>
                            </span>
                        </div>

                        {% if (file.error) { %}
                            <div><span class="label label-danger"><?= getLabel('_ERROR') ?></span> {%=file.error%}</div>
                        {% } %}
                    </td>
                    <td>
                        <span class="size">{%=o.formatFileSize(file.size)%}</span>
                    </td>
                    <td>
                        {% if (file.deleteUrl) { %}
                            <button class="btn btn-outline-danger delete" data-type="{%=file.deleteType%}" data-url="{%=file.deleteUrl%}&subsection=<?= $model['subsection'] ?>"{% if (file.deleteWithCredentials) { %} data-xhr-fields='{"withCredentials":true}'{% } %}>
                                <span><?= getLabel('_ACTION_DELETE') ?></span>
                            </button>
                            <input type="checkbox" name="delete" value="1" class="toggle">
                        {% } else { %}
                            <button class="btn btn-outline-secondary cancel">
                                <span><?= getLabel('_CANC') ?></span>
                            </button>
                        {% } %}
                    </td>
                </tr>
            {% } %}
        </script>

        <!-- The jQuery UI widget factory, can be omitted if jQuery UI is already included -->
        <script src="js/jquery-file-upload/js/vendor/jquery.ui.widget.js"></script>
        <!-- The Templates plugin is included to render the upload/download listings -->
        <script src="js/jquery-file-upload/JavaScript-Templates/js/tmpl.min.js"></script>
        <!-- The Load Image plugin is included for the preview images and image resizing functionality -->
        <script src="js/jquery-file-upload/JavaScript-Load-Image/js/load-image.all.min.js"></script>
        <!-- The Canvas to Blob plugin is included for image resizing functionality -->
        <script src="js/jquery-file-upload/JavaScript-Canvas-to-Blob/js/canvas-to-blob.min.js"></script>

        <!-- blueimp Gallery script -->
        <script src="js/jquery-file-upload/Gallery/js/jquery.blueimp-gallery.min.js"></script>
        <!-- The Iframe Transport is required for browsers without support for XHR file uploads -->
        <script src="js/jquery-file-upload/js/jquery.iframe-transport.js"></script>
        <!-- The basic File Upload plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload.js"></script>
        <!-- The File Upload processing plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload-process.js"></script>
        <!-- The File Upload image preview & resize plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload-image.js"></script>
        <!-- The File Upload audio preview plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload-audio.js"></script>
        <!-- The File Upload video preview plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload-video.js"></script>
        <!-- The File Upload validation plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload-validate.js"></script>
        <!-- The File Upload user interface plugin -->
        <script src="js/jquery-file-upload/js/jquery.fileupload-ui.js"></script>
        <!-- The main application script -->
        <script src="js/jquery-file-upload/js/main.js"></script>
        <!-- The XDomainRequest Transport is included for cross-domain file deletion for IE 8 and IE 9 -->
        <!--[if (gte IE 8)&(lt IE 10)]>
        <script src="js/jquery-file-upload/js/cors/jquery.xdr-transport.js"></script>
        <![endif]-->
        <script>
            $(document).ready(function() {

                $(document).on('change', '.description-text', function() {
                    var id = $(this).attr('rel');
                    var text = $(this).val();

                    $.post('controller/controller.php', {
                        realcontroller: 'gallery',
                        action: 'updateDescription',
                        args: {
                            id,
                            text
                        }

                    });

                });
            });
        </script>
    </div>
</div>