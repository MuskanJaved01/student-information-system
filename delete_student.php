<?php
include 'auth_check.php';
include 'db.php';

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "DELETE FROM students WHERE id = $id";

    if (mysqli_query($conn, $sql)) {

        header("Location: view_students.php");
        exit;

    } else {
        echo "Error deleting student: " . mysqli_error($conn);
    }

} else {
    echo "Student ID not found!";
}
?>