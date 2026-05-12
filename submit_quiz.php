<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your MySQL password if set
$dbname = "learn_online_db";
$conn = new mysqli($servername, $username, $password, $dbname);


header('Content-Type: application/json'); // Ensure JSON content type

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array('success' => false);

try {
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Read JSON input and decode it
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Check if data is valid and contains 'answers'
    if (!is_array($data) || !isset($data['answers']) || !is_array($data['answers'])) {
        $response['message'] = 'Invalid input.';
        echo json_encode($response);
        exit();
    }

    $answers = $data['answers'];
    $totalQuestions = count($answers);
    $correctAnswers = 0;

    // Log user answers for debugging
    error_log('User Answers: ' . print_r($answers, true));

    // Fetch all questions and correct answers
    $sql = "SELECT id, correct_option FROM questions";
    $result = $conn->query($sql);

    if ($result === false) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $questions = $result->fetch_all(MYSQLI_ASSOC);

    // Log questions from database for debugging
    error_log('Questions from Database: ' . print_r($questions, true));

    foreach ($questions as $question) {
        $questionId = $question['id'];
        $correctOption = $question['correct_option'];
        if (isset($answers[$questionId]) && $answers[$questionId] == $correctOption) {
            $correctAnswers++;
        }
    }

    $totalMarks = "$correctAnswers/$totalQuestions";
    $response['success'] = true;
    $response['totalMarks'] = $totalMarks;

} catch (Exception $e) {
    $response['message'] = $e->getMessage(); // Include error message if an exception occurs
}

// Output JSON response
echo json_encode($response);

$conn->close();
?>