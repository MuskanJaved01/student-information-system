<?php
include 'db.php';

$username = "admin";
$password = password_hash("Admin@123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password) VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin Account Created Successfully!";
} else {
    echo "Admin account already exists or an error occurred.";
}

mysqli_stmt_close($stmt);
?>