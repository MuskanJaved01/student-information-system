<?php
include 'auth_check.php';
include 'db.php';

$message = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['student_name']);
    $father = trim($_POST['father_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $department = trim($_POST['department']);
    $semester = (int) $_POST['semester'];
    $address = trim($_POST['address']);

    $sql = "INSERT INTO students
    (student_name, father_name, email, phone,
    gender, department, semester, address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssis",
        $name,
        $father,
        $email,
        $phone,
        $gender,
        $department,
        $semester,
        $address
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Student Added Successfully!";
    } else {
        $message = "Error: Student could not be added.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">

<h1>Add New Student</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

<input type="text" name="student_name"
placeholder="Student Name" required><br><br>

<input type="text" name="father_name"
placeholder="Father Name" required><br><br>

<input type="email" name="email"
placeholder="Email" required><br><br>

<input type="text" name="phone"
placeholder="Phone Number"><br><br>

<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select><br><br>

<input type="text" name="department"
placeholder="Department"><br><br>

<input type="number" name="semester"
placeholder="Semester"><br><br>

<textarea name="address"
placeholder="Address"></textarea><br><br>

<button type="submit" name="submit">
Add Student
</button>

</form>

</div>

</body>
</html>