$(document).ready(function() {
    // Handle click event on the "View Lesson" button
    $(document).on('click', '.btn-success', function(e) {
        e.preventDefault(); // Prevent the default modal action

        $.ajax({
            type: 'POST',
            url: 'view_lesson.php',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var filePath = response.file_path;
                    var url = filePath.startsWith('uploads/') ? filePath : 'uploads/' + filePath;

                    // Create a temporary anchor element to trigger file download
                    var link = document.createElement('a');
                    link.href = url;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('Response Text:', xhr.responseText);
                alert('AJAX Error: ' + status + ' - ' + error);
            }
        });
    });
});
