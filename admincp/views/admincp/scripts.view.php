<script>
    var controller = "controller/controller.php";

    /** Richiama il metodo voluto

        classname: nome della classe da chiamare
        action: funzione da eseguire
        dataSend: parametro da inviare con il metodo, può essere un formdata o un array
        args: elementi  da inviare come parametro
        successFunc: funzione da avviare per successo
        method: metodo con cui inviare i dati
     */
    function ajaxCall(classname, action, dataSend, args, successFunc, xhrFunc=false, method='post') {
        var dataAjax = new FormData();
        if(dataSend instanceof FormData) {
            for (var pair of dataSend.entries())
                dataAjax.append(pair[0], pair[1]);
        } 
        else {
            $.each(dataSend, function(id, value) {
                dataAjax.append(id, value);
            });
        }
        dataAjax.append('realcontroller', classname);
        dataAjax.append('action', action);
        if(args!=null) {
            if(typeof args === 'string')
                dataAjax.append('args[]', args);
            else
                for(var i=0; i<args.length; i++)
                    dataAjax.append('args[]', args[i]);
        }

        if(xhrFunc)
            $.ajax({
                type: method,
                url: controller,
                data: dataAjax,
                xhr: xhrFunc,
                processData: false,
                contentType: false,
                dataType : 'json',
                success: successFunc,
                beforeSend: () => {
					$('submit').prop('disabled', true);
                },
                complete: () => {
					$('submit').prop('disabled', false);
                }
            });
        else
            $.ajax({
                type: method,
                url: controller,
                data: dataAjax,
                processData: false,
                contentType: false,
                dataType : 'json',
                success: successFunc
            });
    }

    // response standard prendendo in input il JSON e mostrando il messaggio in alto
    function showResponse(data) {
        if(typeof hideLoader === "function")
            hideLoader();

        if(data.hasOwnProperty('result')) {
            $.each(data.msg, function(id, text){
                id = id.replace(/[!"#$%&'()*+,./:;<=>?@\[\]^`{|}~]/g, "\\$&");
                $('#' + id ).addClass('is-invalid');
                $( '#' + id+'-json-alert' ).html("<div class='invalid-tooltip invalid-tooltip-json'>" + text + "</div>");
            });
            scrollToTop();
        }
        else {
            if(data.type=='redirect')
                setTimeout(function() {
                    window.location = data.msg
                }, 100);
            else{
                var icon;
                switch(data.type){
                    case 'alert-success':
                        icon='<i class="fa fa-check-circle"></i>';
                        break;
                    case 'alert-danger':
                        icon='<i class="fa fa-exclamation"></i>';
                        break;
                    case 'alert-warning':
                        icon='<i class="fa fa-exclamation-circle"></i>';
                        break;
                }
                var print= '<div class="alert ' + data.type + ' alert-dismissible fade show" role="alert">' + icon + " " + data.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Chiudi"><span aria-hidden="true">&times;</span></button></div>';
            }
            $('#msgshow').html(print);
            $('.alert').fadeOut(5000);
            scrollToTop();
        }
    }

    // dovrebbe modificare la progressbar
    function progressResponse() {
        var xhr = new window.XMLHttpRequest();
            $(':input[type="submit"]').prop('disabled', true);
            showProgressbar()
        xhr.upload.addEventListener("progress", function(evt) {
            if (evt.lengthComputable) {
                var percentComplete = evt.loaded / evt.total * 100;
                $('.progress-bar').prop("aria-valuenow", percentComplete);
                $('.progress-bar').css("width", percentComplete + '%');
            }
        }, false);
        xhr.upload.addEventListener('loadend', function(evt) {
            hideProgressbar();
            $(':input[type="submit"]').prop('disabled', false);
            showLoader();
        }, false);
        return xhr;
    }

</script>
