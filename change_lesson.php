<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "learn_online_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if file was uploaded without errors
    if (isset($_FILES['changeLessonFile']) && $_FILES['changeLessonFile']['error'] === UPLOAD_ERR_OK) {
        // File info
        $fileTmpPath = $_FILES['changeLessonFile']['tmp_name'];
        $fileName = $_FILES['changeLessonFile']['name'];
        $fileSize = $_FILES['changeLessonFile']['size'];
        $fileType = $_FILES['changeLessonFile']['type'];

        // Upload directory
        $uploadDir = 'uploads/';
        $filePath = $uploadDir . $fileName;

        // Move file to upload directory
        if (move_uploaded_file($fileTmpPath, $filePath)) {
            // Get the latest file from the database
            $sql = "SELECT id, file_path FROM uploaded_files ORDER BY upload_date DESC LIMIT 1";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $oldFileId = $row['id'];
                $oldFilePath = $row['file_path'];

                // Update the database with the new file
                $updateSql = "UPDATE uploaded_files SET file_name=?, file_path=?, file_size=?, file_type=?, upload_date=NOW() WHERE id=?";
                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param('ssisi', $fileName, $filePath, $fileSize, $fileType, $oldFileId);

                if ($stmt->execute()) {
                    // Delete the old file from the server
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }

                    $response['status'] = 'success';
                    $response['message'] = 'File has been replaced successfully.';
                } else {
                    $response['status'] = 'error';
                    $response['message'] = 'Error updating file details in database.';
                }
                $stmt->close();
            } else {
                $response['status'] = 'error';
                $response['message'] = 'No file found to replace.';
            }
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Error moving uploaded file.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'No file uploaded or there was an upload error.';
    }
    $conn->close();
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
