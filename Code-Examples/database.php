<?php
$host = "localhost";
$user = "root";
$pass = ""; // Use the correct password here
$db = "feedback_db";

$conn = new mysqli($host, $user, $pass, $db, 3308);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "you are connected";
}
?>