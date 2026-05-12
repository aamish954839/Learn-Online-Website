<?php
ob_start(); // Start output buffering

require './config.php';

header('Content-Type: application/json'); // Set the content type to JSON

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['question']) && isset($_POST['option1']) && isset($_POST['option2']) && isset($_POST['option3']) && isset($_POST['option4']) && isset($_POST['correctOption'])) {
        $question = $_POST['question'];
        $option1 = $_POST['option1'];
        $option2 = $_POST['option2'];
        $option3 = $_POST['option3'];
        $option4 = $_POST['option4'];
        $correctOption = intval($_POST['correctOption']);

        // Insert question into the database
        $sql = "INSERT INTO questions (question_text, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssssi", $question, $option1, $option2, $option3, $option4, $correctOption);
            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Question added successfully.';
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error executing SQL statement: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Error preparing SQL statement: ' . $conn->error;
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Required parameters are missing.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

$conn->close();

ob_end_clean(); // Clean the output buffer and discard any extra output

echo json_encode($response);
