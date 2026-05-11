/*
 * jQuery File Upload Plugin JS Example 8.9.1
 * https://github.com/blueimp/jQuery-File-Upload
 *
 * Copyright 2010, Sebastian Tschan
 * https://blueimp.net
 *
 * Licensed under the MIT license:
 * http://www.opensource.org/licenses/MIT
 */

/*
 * Instance for gallery manager, AdminCP
 * 2018-10-18: Stefano
 */

/* global $, window */

$(function() {
    'use strict';
    
    var section_data = {
        subsection_id: $('input[name="subsection_id"]').val(),
        subsection: $('input[name="subsection"]').val()
    }
    
    // Initialize the jQuery File Upload widget:
    $('#fileupload').fileupload({
        dataType: 'json',
        url: 'js/jquery-file-upload/server/php/',
        maxFileSize: $('#max_file_size').val(),
        disableImageResize: /Android(?!.*Chrome)|Opera/
            .test(window.navigator && navigator.userAgent),
        imageMaxWidth: $('#max_width').val()=='null'? 1920 : $('#max_width').val(),
        imageMaxHeight: $('#max_height').val()=='null'?  1080 : $('#max_width').val(),
        imageForceResize: true,
        acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i
    }).on('fileuploadsubmit', function (e, data) {
        data.formData = data.context.find(':input').serializeArray();
        data.formData = section_data;
    });
    
    // Load existing files:
    $('#fileupload').addClass('fileupload-processing');
    $.ajax({
        // Uncomment the following to send cross-domain cookies:
        //xhrFields: {withCredentials: true},
        url: $('#fileupload').fileupload('option', 'url'),
        data: section_data,
        dataType: 'json',
        context: $('#fileupload')[0]
    }).always(function () {
        $(this).removeClass('fileupload-processing');
    }).done(function (result) {
        $(this).fileupload('option', 'done')
            .call(this, $.Event('done'), {result: result});
    });
});

