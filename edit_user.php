<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "learn_online_db"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['userId'])) {
        // Fetch individual user details
        $userId = $_GET['userId'];
        $sql = "SELECT id, fullName, email FROM students WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo json_encode(['status' => 'success', 'data' => $user]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'User not found']);
        }
        
        $stmt->close();
    } else {
        // Fetch all user details
        $sql = "SELECT id, fullName, email FROM students";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode(['status' => 'success', 'data' => $users]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No users found']);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update user details
    if (isset($_POST['studentId']) && isset($_POST['fullName']) && isset($_POST['email'])) {
        $userId = $_POST['studentId'];
        $fullName = $_POST['fullName'];
        $email = $_POST['email'];
        
        $sql = "UPDATE students SET fullName = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $fullName, $email, $userId);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update user']);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    }
}

$conn->close();
?>
