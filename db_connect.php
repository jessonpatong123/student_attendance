<?php
$conn = new mysqli("localhost", "root", "", "student_attendance_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
