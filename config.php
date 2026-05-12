<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your MySQL password if set
$dbname = "learn_online_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully";
}

