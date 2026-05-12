$(document).ready(function(){
    function handleChangeLessonFormSubmit(formId, progressBarId, uploadStatusId) {
        $(formId).on('submit', function(e){
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: 'change_lesson.php',
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                xhr: function () {
                    var xhr = new XMLHttpRequest();

                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            console.log("Progress:", percentComplete + "%");

                            // Ensure the progress bar is visible and updated
                            $(progressBarId).css('width', percentComplete + '%');
                            $(progressBarId).html(percentComplete + '%');
                            $(progressBarId).show();
                        }
                    }, false);

                    xhr.addEventListener("load", function() {
                        console.log("Upload complete, status:", xhr.status);
                        $(progressBarId).css('width', '100%');
                        $(progressBarId).html('100%');
                    }, false);

                    xhr.addEventListener("error", function() {
                        console.error("Upload error");
                    }, false);

                    xhr.addEventListener("abort", function() {
                        console.error("Upload aborted");
                    }, false);

                    return xhr;
                },
                success: function(response){
                    console.log("Response:", response);

                    if (response.status === 'success') {
                        $(uploadStatusId).html('<p class="text-success">' + response.message + '</p>');
                        $(formId)[0].reset();
                    } else {
                        $(uploadStatusId).html('<p class="text-danger">' + response.message + '</p>');
                    }
                },
                error: function(xhr, status, error){
                    console.error('Error:', error);
                    $(uploadStatusId).html('<p class="text-danger">An error occurred during the file upload.</p>');
                }
            });
        });
    }

    handleChangeLessonFormSubmit('#changeLessonForm', '#changeProgressBar', '#changeUploadStatus');

    $('#changeLessonModal').on('hidden.bs.modal', function () {
        $(progressBarId).css('width', '0%').html('0%');
        $(uploadStatusId).html('');
    });
});
