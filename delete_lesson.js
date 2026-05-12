$(document).on('click', '.deleteLessonBtn', function() {
    var button = $(this);
    $('#confirmModal').modal('show');

    $('#confirmDeleteBtn').off('click').on('click', function() {
        $.ajax({
            url: './get_latest_lesson.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var lessonId = response.data.id;
                    $.ajax({
                        url: './delete_lesson.php',
                        type: 'POST',
                        data: { id: lessonId },
                        dataType: 'json',
                        success: function(deleteResponse) {
                            if (deleteResponse.status === 'success') {
                                alert('Lesson deleted successfully');
                                // Optionally, remove the lesson item from the DOM
                                // $('.deleteLessonBtn[data-id="' + lessonId + '"]').closest('.list-group-item').remove();
                            } else {
                                alert('Error: ' + deleteResponse.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", status, error);
                        }
                    });
                } else {
                    alert('Error fetching latest lesson: ' + response.message);
                }
                $('#confirmModal').modal('hide');
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
                $('#confirmModal').modal('hide');
            }
        });
    });
});
