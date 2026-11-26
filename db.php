<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "student_information_system";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully!";
?>