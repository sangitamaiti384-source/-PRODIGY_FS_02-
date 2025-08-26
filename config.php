<?php
// Database connection
$host = "localhost";
$user = "root";     // use root for XAMPP
$pass = "";         // leave empty for XAMPP
$db   = "employee_management";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>