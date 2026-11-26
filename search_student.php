<?php
include 'auth_check.php';
include 'db.php';

$search = "";
$result = null;

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    $sql = "SELECT * FROM students
            WHERE student_name LIKE ?
            OR email LIKE ?
            OR father_name LIKE ?";

    $stmt = mysqli_prepare($conn, $sql);

    $term = "%" . $search . "%";

    mysqli_stmt_bind_param($stmt, "sss", $term, $term, $term);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">

    <h1>Search Student</h1>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Enter Student Name, Email or Father Name"
            value="<?php echo htmlspecialchars($search); ?>"
            required
        >

        <button type="submit">Search</button>

    </form>

    <br>

    <?php if ($result !== null) { ?>

        <div class="table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Father Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Semester</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['father_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['semester']); ?></td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">No Student Found!</td>
                </tr>

            <?php } ?>

        </table>

        </div>

    <?php } ?>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>