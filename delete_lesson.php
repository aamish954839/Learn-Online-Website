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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lessonId = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($lessonId <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid lesson ID']);
        exit();
    }

    $stmt = $conn->prepare("SELECT file_path FROM uploaded_files WHERE id = ?");
    $stmt->bind_param('i', $lessonId);
    $stmt->execute();
    $stmt->bind_result($filePath);
    $stmt->fetch();
    $stmt->close();

    if ($filePath) {
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $stmt = $conn->prepare("DELETE FROM uploaded_files WHERE id = ?");
        $stmt->bind_param('i', $lessonId);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Lesson deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error deleting lesson from database']);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Lesson not found']);
    }

    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
