<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "learn_online_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

header('Content-Type: application/json');

$query = "SELECT id FROM uploaded_files ORDER BY upload_date DESC LIMIT 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'data' => ['id' => $row['id']]]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No lessons found']);
}

$conn->close();
?>
