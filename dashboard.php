<?php
include 'auth_check.php';
include 'db.php';
$total = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")
)['total'];

$male = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE gender='Male'")
)['total'];

$female = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE gender='Female'")
)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$row = mysqli_fetch_assoc($result);
$total_students = $row['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Information System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>Student SIS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_student.php">Add Student</a>
    <a href="view_students.php">View Students</a>
    <a href="search_student.php">Search Student</a>
    <a href="student_report.php">Student Report</a>
</div>

<div class="main">
    <h1>Student Information System</h1>
    <h3>Welcome to Admin Dashboard</h3>
    <a href="logout.php">
    <button>Logout</button>
</a>
<div class="card">
    <h2>Total Students</h2>
    <h1><?php echo $total; ?></h1>
</div>

<div class="card">
    <h2>Male Students</h2>
    <h1><?php echo $male; ?></h1>
</div>

<div class="card">
    <h2>Female Students</h2>
    <h1><?php echo $female; ?></h1>
</div>

</body>
</html>