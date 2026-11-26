<?php
include 'auth_check.php';
include 'db.php';

// Get all students from database
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View All Students</title>
    <link rel="stylesheet" href="style.css">

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #172554;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f5f9;
        }

        .edit {
            background: #2563eb;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete {
            background: #dc2626;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
        }

        .table-container {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<div class="main">

    <h1>All Students Information</h1>

    <a class="back" href="dashboard.php">
        Back to Dashboard
    </a>

    <div class="table-container">

    <table>

        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Father Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Department</th>
            <th>Semester</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>

            <td><?php echo htmlspecialchars($row['student_name']); ?></td>

            <td><?php echo htmlspecialchars($row['father_name']); ?></td>

            <td><?php echo htmlspecialchars($row['email']); ?></td>

            <td><?php echo htmlspecialchars($row['phone']); ?></td>

            <td><?php echo htmlspecialchars($row['gender']); ?></td>

            <td><?php echo htmlspecialchars($row['department']); ?></td>

            <td><?php echo htmlspecialchars($row['semester']); ?></td>

            <td><?php echo htmlspecialchars($row['address']); ?></td>

            <td>
                <a class="edit"
                   href="edit_student.php?id=<?php echo $row['id']; ?>">
                   Edit
                </a>

                <a class="delete"
                   href="delete_student.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this student?');">
                   Delete
                </a>
            </td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="10">No Students Found!</td>
        </tr>

        <?php } ?>

    </table>

    </div>

    <br>

    <a href="add_student.php">
        <button>Add New Student</button>
    </a>

</div>

</body>
</html>