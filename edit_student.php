<?php
include 'auth_check.php';
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$student = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $name = $_POST['student_name'];
    $father = $_POST['father_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $address = $_POST['address'];

    $sql = "UPDATE students SET
    student_name='$name',
    father_name='$father',
    email='$email',
    phone='$phone',
    gender='$gender',
    department='$department',
    semester='$semester',
    address='$address'
    WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_students.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h1>Edit Student Information</h1>

<form method="POST">

<input type="text" name="student_name"
value="<?php echo htmlspecialchars($student['student_name']); ?>" required><br><br>

<input type="text" name="father_name"
value="<?php echo htmlspecialchars($student['father_name']); ?>" required><br><br>

<input type="email" name="email"
value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>

<input type="text" name="phone"
value="<?php echo htmlspecialchars($student['phone']); ?>"><br><br>

<input type="text" name="gender"
value="<?php echo htmlspecialchars($student['gender']); ?>"><br><br>

<input type="text" name="department"
value="<?php echo htmlspecialchars($student['department']); ?>"><br><br>

<input type="number" name="semester"
value="<?php echo htmlspecialchars($student['semester']); ?>"><br><br>

<textarea name="address"><?php echo htmlspecialchars($student['address']); ?></textarea><br><br>

<button type="submit" name="update">Update Student</button>

</form>
</div>

</body>
</html>