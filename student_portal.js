$(document).ready(function() {
    $(document).on('click', '.viewLessonBtn', function() {
        var lessonId = $(this).data('id');

        $.ajax({
            type: 'POST', // Ensure this matches your PHP script
            url: './view_lesson.php',
            data: { id: lessonId },
            dataType: 'json',
            success: function(response) {
                console.log(response); // Check this log for any issues

                if (response.status === 'success') {
                    $('#pdfViewer').attr('src', response.file_path); // Ensure this is a valid URL
                    $('#viewLessonModal').modal('show');
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                alert('AJAX Error: ' + status + ' - ' + error);
            }
        });
    });
});
