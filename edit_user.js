$(document).ready(function() {
    // When the Edit User Modal is about to be shown
    $('#editUserModal').on('show.bs.modal', function(event) {
        $.ajax({
            type: 'GET',
            url: './edit_user.php',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var userTableBody = $('#userTableBody');
                    userTableBody.empty();

                    $.each(response.data, function(index, user) {
                        var row = `
                            <tr>
                                <td>${user.id}</td>
                                <td>${user.fullName}</td>
                                <td>${user.email}</td>
                                <td>
                                    <button class="btn btn-primary editUserBtn" data-id="${user.id}">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button class="btn btn-danger deleteUserBtn" data-id="${user.id}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        userTableBody.append(row);
                    });
                } else {
                    alert('Error fetching user details: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('Response Text:', xhr.responseText);
                alert('AJAX Error: ' + status + ' - ' + error);
            }
        });
    });

    // When the Edit button is clicked
    $(document).ready(function() {
        // When the Edit button is clicked
        $(document).on('click', '.editUserBtn', function() {
            var userId = $(this).data('id');
    
            // AJAX request to get user details
            $.ajax({
                type: 'GET',
                url: './edit_user.php',
                data: { userId: userId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        var user = response.data;
    
                        // Populate the edit modal with user details
                        $('#editUserId').val(user.id);
                        $('#editFullName').val(user.fullName);
                        $('#editEmail').val(user.email);
    
                        // Check the console for user data
                        console.log('User data loaded:', user);
    
                        // Show the modal for editing user details
                        $('#editUserDetailsModal').modal('show');
                    } else {
                        alert('Error fetching user details: ' + response.message);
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
    

    // Handle the form submission for editing user details
    $('#editUserForm').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: './edit_user.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('User details updated successfully');
                    $('#editUserDetailsModal').modal('hide');
                    $('#editUserModal').modal('hide');
                    $('#editUserModal').modal('show');
                } else {
                    alert('Error updating user details: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('Response Text:', xhr.responseText);
                alert('AJAX Error: ' + status + ' - ' + error);
            }
        });
    });
    

    // Handle the delete user button click
    $(document).on('click', '.deleteUserBtn', function() {
        var userId = $(this).data('id');

        if (confirm('Are you sure you want to delete this user?')) {
            $.ajax({
                type: 'POST',
                url: 'student_delete.php',
                data: { userId: userId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert('User deleted successfully');

                        // Refresh the user list after deletion
                        $('#editUserModal').modal('hide');
                        $('#editUserModal').modal('show');
                    } else {
                        alert('Error deleting user: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.error('Response Text:', xhr.responseText);
                    alert('AJAX Error: ' + status + ' - ' + error);
                }
            });
        }
    });
});
