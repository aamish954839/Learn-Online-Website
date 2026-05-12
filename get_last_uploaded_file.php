<?php
session_start(); // Ensure session is started

header('Content-Type: application/json');

$response = array();

if (isset($_SESSION['last_uploaded_file'])) {
    $response['status'] = 'success';
    $response['file_path'] = $_SESSION['last_uploaded_file'];
} else {
    $response['status'] = 'error';
    $response['message'] = 'No file found in session.';
    // Debugging info
    error_log('Session data: ' . print_r($_SESSION, true));
}

echo json_encode($response);
