<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {

        $_SESSION['admin'] = $admin['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">

    <h1>Student Information System</h1>
    <h2>Admin Login</h2>

    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Enter Username"
               required>
        <br><br>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>
        <br><br>

        <button type="submit" name="login">
            Login
        </button>

    </form>

</div>

</body>
</html>