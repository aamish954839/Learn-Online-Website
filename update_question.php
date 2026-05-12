<?php
require './config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if all required parameters are set
    if (isset($_POST['question']) && isset($_POST['option1']) && isset($_POST['option2']) && isset($_POST['option3']) && isset($_POST['option4']) && isset($_POST['correctOption'])) {
        $question = $_POST['question'];
        $option1 = $_POST['option1'];
        $option2 = $_POST['option2'];
        $option3 = $_POST['option3'];
        $option4 = $_POST['option4'];
        $correctOption = intval($_POST['correctOption']);

        // Retrieve the ID of the last inserted question
        $sql_get_last_id = "SELECT id FROM questions ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql_get_last_id);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $last_question_id = $row['id'];

            // Update the last inserted question in the database
            $sql_update = "UPDATE questions SET question_text = ?, option1 = ?, option2 = ?, option3 = ?, option4 = ?, correct_option = ? WHERE id = ?";
            if ($stmt = $conn->prepare($sql_update)) {
                $stmt->bind_param("ssssssi", $question, $option1, $option2, $option3, $option4, $correctOption, $last_question_id);
                if ($stmt->execute()) {
                    $response['status'] = 'success';
                    $response['message'] = 'Question updated successfully.';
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
            $response['message'] = 'No questions found to update.';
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

header('Content-Type: application/json');
echo json_encode($response);
exit; // Ensure no further output
?>
