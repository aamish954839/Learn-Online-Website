<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "learn_online_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM questions";
$result = $conn->query($sql);

$questions = array();
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $questions[] = $row;
  }
  echo json_encode(array('success' => true, 'questions' => $questions));
} else {
  echo json_encode(array('success' => false));
}

$conn->close();
?>
