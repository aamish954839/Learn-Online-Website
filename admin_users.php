<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="./favicon/favicon.ico" type="image/x-icon">

    <style>
        .navbar {
            background-color: #004a87;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #fff;
        }

        .navbar-brand:hover,
        .navbar-nav .nav-link:hover {
            color: #ffcc00;
        }

        .container {
            margin-top: 50px;
        }

        .card {
            margin: 20px 0;
        }

        .card-title {
            font-size: 1.5rem;
        }

        .footer {
            background-color: #f0f0f0;
            padding: 20px;
            text-align: center;
            height: 12px; /* Set the height of the footer itself */
        }
        .footer p {
            margin: 0;
            line-height: 0px; /* Match the line-height with the height */
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        li {
            float: left;
            margin-right: 20px; /* Adjusted margin-right */
        }

        li:last-child {
            margin-right: 0; /* Remove margin-right from the last item */
        }

        li a {
            display: block;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 10px 15px;
        }

        li a:hover {
            background-color: #111;
        }

        .btn-parrot {
    background-color: #3cb371; /* Parrot green color */
    color: #fff; /* Text color */
    border-color: #3cb371; /* Border color */
}

.btn-parrot:hover {
    background-color: #32a152; /* Darker shade on hover */
    border-color: #32a152;
    color:#f0f0f0
}

        .btn-orange {
    color: #fff;
    background-color: #ff9900;
    border-color: #ff9900;
}

.btn-orange:hover {
    background-color: #e68a00;
    border-color: #e68a00;
    color: #fff;
}
.editUserBtn, .deleteUserBtn {
    margin-right: 5px;
}



    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="#">Learn Online</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
                    <a class="nav-link" href="admin_dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_quizzes.php">Quizzes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_users.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_contact.php">Contact Us</a>
                </li>
                <li class="nav-item">
                    <a href="./admin_logout.php" class="btn btn-danger">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="jumbotron">
            <h1 class="display-4">Welcome to Learn Online Users Page</h1>
            <p class="lead">Add and Edit Students Information.</p>
            <hr class="my-4">
            <p>Use the navigation bar to access different sections.</p>
        </div>
         <!-- Example Cards for Admin Actions -->
         <div class="row" id="courses">
            <!-- Course Card 1: ENG001 - English -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">ENG001 - English</h5>
                        <p class="card-text">Lesson # 1</p>



                                    <!-- Add User Button -->


<button type="button" class="btn btn-parrot" data-toggle="modal" data-target="#addUserModal">
            Add User
        </button>

                            <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm" action="./add_user.js" method="post">
                        <div class="form-group">
                            <label for="fullName">Full Name</label>
                            <input type="text" class="form-control" id="fullName" name="fullName" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="regDate">Registration Date</label>
                            <input type="date" class="form-control" id="regDate" name="regDate" required autocomplete="off">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



                                         <!-- Edit User Button -->
                                          
<button type="button" class="btn btn-orange" data-toggle="modal" data-target="#editUserModal">
    Edit User
</button>


<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit Users</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <!-- User data will be loaded here dynamically -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>  
</div>
                    

<!-- Edit User Modal -->
<div class="modal fade" id="editUserDetailsModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" action="./edit_question_1.js" method="post">
                    <div class="form-group">
                        <label for="editUserId">Id</label>
                        <input type="text" class="form-control" id="editUserId" name="studentId" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editFullName">Full Name</label>
                        <input type="text" class="form-control" id="editFullName" name="fullName" required autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="editEmail">Email</label>
                        <input type="email" class="form-control" id="editEmail" name="email" required autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 Learn Online. All rights reserved.</p>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="./add_user.js"></script>
    <script src="./edit_user.js"></script>


</body>

</html>