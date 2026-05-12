<?php
require './config.php';

if (isset($_POST['studentId'], $_POST['fullName'], $_POST['email'])) {
    $id = $_POST['studentId'];
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];

    $sql = "UPDATE students SET fullName = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssi', $fullName, $email, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Student details updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating student details']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
}

$conn->close();
?>
