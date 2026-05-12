$(document).ready(function() {
    // Function to handle the click event on the Edit button
    $(document).on('click', '.editUserBtn', function() {
        var userId = $(this).data('id');

        // Fetch user details and populate the form
        $.ajax({
            type: 'GET',
            url: './fetch_user_details.php', // URL to fetch individual user details
            data: { userId: userId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var user = response.data;

                    // Populate the edit user form with user details
                    $('#studentId').val(user.id);
                    $('#editFullName').val(user.fullName);
                    $('#editEmail').val(user.email);

                    // Show the edit student modal
                    $('#editStudentModal').modal('show');
                } else {
                    alert('Error fetching user details: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                alert('AJAX Error: ' + status + ' - ' + error);
            }
        });
    });

    // Function to handle form submission for editing student details
    $('#editStudentForm').submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        var formData = $(this).serialize(); // Serialize form data

        // AJAX request to update student details
        $.ajax({
            type: 'POST',
            url: './update_student.php', // URL to update student details
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Student details updated successfully');
                    $('#editStudentModal').modal('hide'); // Hide the modal
                    // Optionally, you might want to refresh the student list or update the card directly here
                } else {
                    alert('Error updating student details: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                alert('AJAX Error: ' + status + ' - ' + error);
            }
        });
    });
});
