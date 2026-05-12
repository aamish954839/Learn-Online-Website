<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzes</title>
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
            <h1 class="display-4">Welcome to Learn Online Quiz Page</h1>
            <p class="lead">Add and Edit Questions.</p>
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
                        <!-- Button group for actions -->
                        <div class="btn-group" role="group" aria-label="Upload Actions">


                        <!-- Add Question button -->


<!-- Button to trigger the modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addQuestionModal">
  Add Question
</button>

<!-- Modal Structure -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" role="dialog" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addQuestionModalLabel">Add Question</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="addQuestionForm" action="add_question.js" method="post">
          <div class="form-group">
            <label for="question">Question</label>
            <input type="text" class="form-control" id="question" name="question" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="option1">Option 1</label>
            <input type="text" class="form-control" id="option1" name="option1" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="option2">Option 2</label>
            <input type="text" class="form-control" id="option2" name="option2" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="option3">Option 3</label>
            <input type="text" class="form-control" id="option3" name="option3" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="option4">Option 4</label>
            <input type="text" class="form-control" id="option4" name="option4" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="correctOption">Correct Option</label>
            <select class="form-control" id="correctOption" name="correctOption" required>
              <option value="1">Option 1</option>
              <option value="2">Option 2</option>
              <option value="3">Option 3</option>
              <option value="4">Option 4</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary" id="submitButton">Save Question</button>
        </form>
      </div>
    </div>
  </div>
</div>


                                  <!-- Edit Question Modal Structure -->

<!-- Button to trigger the modal -->
<button type="button" class="btn btn-info" data-toggle="modal" data-target="#editQuestionModal" data-questionId="123">
  Edit Question
</button>

<!-- Modal Structure -->
<div class="modal fade" id="editQuestionModal" tabindex="-1" role="dialog" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editQuestionModalLabel">Edit Question</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editQuestionForm" action="./edit_question_1.js" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label for="edit_question">Question</label>
            <input type="text" class="form-control" id="edit_question" name="question" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="edit_option1">Option 1</label>
            <input type="text" class="form-control" id="edit_option1" name="option1" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="edit_option2">Option 2</label>
            <input type="text" class="form-control" id="edit_option2" name="option2" required autocomplete="off"> 
          </div>
          <div class="form-group">
            <label for="edit_option3">Option 3</label>
            <input type="text" class="form-control" id="edit_option3" name="option3" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="edit_option4">Option 4</label>
            <input type="text" class="form-control" id="edit_option4" name="option4" required autocomplete="off">
          </div>
          <div class="form-group">
            <label for="edit_correctOption">Correct Option</label>
            <select class="form-control" id="edit_correctOption" name="correctOption" required autocomplete="off">
              <option value="1">Option 1</option>
              <option value="2">Option 2</option>
              <option value="3">Option 3</option>
              <option value="4">Option 4</option>
            </select>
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
    <script src="./add_question.js"></script>
    <script src="./edit_question.js"></script>


</body>

</html>