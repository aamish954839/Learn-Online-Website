$(document).ready(function() {
    $('#addUserForm').submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        var formData = $(this).serialize(); // Serialize form data

        $.ajax({
            type: 'POST',
            url: './add_user.php', // Ensure this path is correct
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#addUserModal').modal('hide'); // Hide the modal
                    $('#addUserForm')[0].reset(); // Reset form fields
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('Response Text:', xhr.responseText);
            }
        });
    });
});
