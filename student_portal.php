<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="./student_portal.css" rel="stylesheet"> 
    <link rel="icon" href="./favicon/favicon.ico" type="image/x-icon">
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
                    <a class="nav-link" href="./student_portal.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="student_about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./student_contact.php">Contact Us</a>
                </li>
                <li class="nav-item">
                    <a href="./student_logout.php" class="btn btn-danger">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="jumbotron">
            <h1 class="display-4">Welcome to Learn Online Student Portal</h1>
            <p class="lead">View Lessons and Take Quizzes.</p>
            <hr class="my-4">
            <p>Use the navigation bar to access different sections.</p>
        </div>

        <!-- Example Cards for Student Actions -->
        <div class="row" id="courses">
            <!-- Course Card 1: ENG001 - English -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">ENG001 - English</h5>
                        <p class="card-text">Lesson # 1</p>

                        <!-- Button group for actions -->

<!-- View Lesson Button -->
<button type="button" class="btn btn-success">View Lesson</button>



<!-- Take Quiz Button -->
<button class="btn btn-warning" data-toggle="modal" data-target="#quizModal">Take Quiz</button>

<!-- Quiz Modal -->
<div class="modal fade" id="quizModal" tabindex="-1" role="dialog" aria-labelledby="quizModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="quizModalLabel">Quiz</h5>
        <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="quizContent">
        <!-- Quiz content will be loaded here -->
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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="./student_portal.js"></script>
    <script src="./view_lesson.js"></script>
    <script src="./take_quiz.js"></script>





</body>

</html>
