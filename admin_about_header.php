
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn Online</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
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

        .footer {
            background-color: #f0f0f0;
            padding: 20px;
            text-align: center;
            height: 12px;
        }
        .footer p {
            margin: 0;
            line-height: 0px;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        li {
            float: left;
            margin-right: 20px;
        }

        li:last-child {
            margin-right: 0;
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
            background-color: #3cb371;
            color: #fff;
            border-color: #3cb371;
        }

        .btn-parrot:hover {
            background-color: #32a152;
            border-color: #32a152;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="admin_dashboard.php">Learn Online</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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
