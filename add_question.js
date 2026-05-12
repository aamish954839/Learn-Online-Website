$(document).ready(function() {
    $('#addQuestionForm').submit(function(e) {
        e.preventDefault(); // Prevent the default form submission

        var formData = $(this).serialize(); // Serialize form data

        $.ajax({
            type: 'POST',
            url: './add_question.php', // Ensure this path is correct
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log('Response:', response); // Debugging
                if (response.status === 'success') {
                    alert('Question Saved Successfully'); // Show success alert
                    $('#addQuestionModal').modal('hide'); // Hide the modal
                    $('#addQuestionForm')[0].reset(); // Reset form fields
                } else {
                    alert('Error: ' + response.message); // Show error alert
                }
            },
            error: function(xhr, status, error) {
                alert('AJAX Error: ' + status + ' - ' + error); // Show AJAX error
            }
        });
    });
});
