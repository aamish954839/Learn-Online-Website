<?php
require 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array();

function handleFileUpload($file, $conn) {
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];

    $allowed = array('pdf');
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 100000000) {
                $uploadsDir = './uploads';
                $fileDestination = $uploadsDir . '/' . basename($fileName);


                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0777, true);
                }

                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    $sql = "INSERT INTO uploaded_files (file_name, file_path, upload_date, file_size, file_type) VALUES (?, ?, NOW(), ?, ?)";
                    if ($stmt = $conn->prepare($sql)) {
                        $stmt->bind_param("ssis", $fileName, $fileDestination, $fileSize, $fileType);
                        if ($stmt->execute()) {
                            return ['message' => 'File uploaded successfully.', 'status' => 'success'];
                        } else {
                            return ['message' => 'Error executing the SQL statement: ' . $stmt->error, 'status' => 'error'];
                        }
                    } else {
                        return ['message' => 'Error preparing the SQL statement: ' . $conn->error, 'status' => 'error'];
                    }
                } else {
                    return ['message' => 'Error moving the uploaded file to ' . $fileDestination, 'status' => 'error'];
                }
            } else {
                return ['message' => 'File size exceeds limit.', 'status' => 'error'];
            }
        } else {
            return ['message' => 'Error uploading file. Error code: ' . $fileError, 'status' => 'error'];
        }
    } else {
        return ['message' => 'Invalid file type. Only PDF files are allowed.', 'status' => 'error'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fileInputNames = ['lessonFile'];
    foreach ($fileInputNames as $fileInputName) {
        if (isset($_FILES[$fileInputName])) {
            $uploadResult = handleFileUpload($_FILES[$fileInputName], $conn);
            $response = $uploadResult;
            break;
        }
    }
} else {
    $response['message'] = 'Invalid request method.';
    $response['status'] = 'error';
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($response);