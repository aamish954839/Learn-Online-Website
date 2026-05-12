<?php
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your MySQL password if set
$dbname = "learn_online_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "SELECT file_path FROM uploaded_files ORDER BY upload_date DESC LIMIT 1";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($filePath);
            $stmt->fetch();
            $stmt->close();

            // Extract and encode the file name
            $fileName = basename($filePath); // Extract file name from path
            $encodedFileName = urlencode($fileName); // Encode special characters in file name

            // Construct the response file path
            $response['status'] = 'success';
            $response['file_path'] = 'uploads/' . basename($filePath); // Ensure no additional encoding


        } else {
            $response['status'] = 'error';
            $response['message'] = 'No files found in the database.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error preparing SQL statement: ' . $conn->error;
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}


$conn->close();

echo json_encode($response); // Ensure this is the only output