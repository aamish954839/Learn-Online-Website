<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database configuration file
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your MySQL password if set
$dbname = "learn_online_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Process submitted form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $fullName = trim($_POST["fullName"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $regDate = trim($_POST["regDate"]);

    if (empty($fullName) || empty($email) || empty($password) || empty($regDate)) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare an insert statement
    $sql = "INSERT INTO Students (FullName, Email, Password, RegistrationDate) VALUES (?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("ssss", $fullName, $email, $hashed_password, $regDate);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Successfully inserted
            header('Content-Type: application/json');
            echo json_encode(["status" => "success", "message" => "Student added successfully."]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(["status" => "error", "message" => "Error executing statement: " . $stmt->error]);
        }

        // Close statement
        $stmt->close();
    } else {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "Error preparing statement: " . $conn->error]);
    }

    // Close connection
    $conn->close();
}
