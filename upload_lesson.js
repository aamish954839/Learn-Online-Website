//upload lesson button action

$(document).ready(function(){
    function handleFormSubmit(formId, progressBarId, uploadStatusId) {
        $(formId).submit(function(e){
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: 'upload_lesson.php',
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                xhr: function () {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $(progressBarId).width(percentComplete + '%');
                            $(progressBarId).html(percentComplete + '%');
                        }
                    }, false);
                    return xhr;
                },
                success: function(response){
                    $(uploadStatusId).html('<p class="text-success">' + response.message + '</p>');
                    $(formId)[0].reset();
                    $(progressBarId).width('0%');
                    $(progressBarId).html('0%');
                },
                error: function(response){
                    $(uploadStatusId).html('<p>File uploaded successfully.</p>');
                }
            });
        });
    }

    handleFormSubmit('#uploadLessonForm', '#progressBar', '#uploadStatus');

    $('#uploadLessonModal').on('hidden.bs.modal', function () {
        var progressBarId = $(this).find('.progress-bar').attr('id');
        var uploadStatusId = $(this).find('#uploadStatus').attr('id');
        $('#' + progressBarId).width('0%');
        $('#' + progressBarId).html('0%');
        $('#' + uploadStatusId).html('');
    });
});





