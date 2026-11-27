<?php
// Database connection. Update these values to match your local MySQL setup.
$conn = mysqli_connect("localhost", "root", "", "student_management");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
