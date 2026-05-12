<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="./admin_dashboard.css" rel="stylesheet"> 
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
            <h1 class="display-4">Welcome to Learn Online Admin Dashboard</h1>
            <p class="lead">Upload, Change, View and Delete Lessons.</p>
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
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#uploadLessonModal">Upload Lesson</button>

                    <!-- Modal for uploading lesson -->

                    <div class="modal fade" id="uploadLessonModal" tabindex="-1" role="dialog" aria-labelledby="uploadLessonModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="uploadLessonModalLabel">Upload Lesson</h5>
                                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                <form id="uploadLessonForm" action="./upload_lesson.php" method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="lessonFile">Select PDF File</label>
                                            <input type="file" class="form-control-file" id="lessonFile" name="lessonFile" accept="application/pdf" required>
                                        </div>
                                        <div class="progress mb-3">
                                            <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Upload</button>
                                        </div>
                                    </form>
                                    <div id="uploadStatus" class="mt-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>


                        
    <!-- Change Lesson Button -->
    <div class="btn-group" role="group" aria-label="Change Lesson Actions">
    <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#changeLessonModal">Change Lesson</button>
</div>

<!-- Modal -->
<div class="modal fade" id="changeLessonModal" tabindex="-1" role="dialog" aria-labelledby="changeLessonModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeLessonModalLabel">Change Lesson</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="changeLessonForm" action="change_lesson.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="1">
                    <div class="form-group">
                        <label for="changeLessonFile">Select PDF File</label>
                        <input type="file" class="form-control-file" id="changeLessonFile" name="changeLessonFile" accept="application/pdf" required>
                    </div>
                    <!-- Progress bar in the modal -->
<div class="progress mb-3">
    <div id="changeProgressBar" class="progress-bar" role="progressbar" style="width: 0%; visibility: visible;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
</div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Change</button>
                    </div>
                </form>
                <div id="changeUploadStatus" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>



<!-- View Lesson Button -->
<button type="button" class="btn btn-success">View Lesson</button>



<!-- Delete button with lesson ID -->
<button type="button" class="btn btn-danger deleteLessonBtn">Delete Lesson</button>

<!-- Modal HTML -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Confirm Deletion</h5>
        <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this lesson?
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes</button>
        <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="./upload_lesson.js"></script>
    <script src="./change_lesson.js"></script>
    <script src="./view_lesson.js"></script>
    <script src="./delete_lesson.js"></script>



</body>

</html>
