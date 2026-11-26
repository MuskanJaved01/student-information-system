<?php
include 'auth_check.php';
include 'db.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM students ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f1f5f9;
        }

        h1 {
            text-align: center;
            color: #172554;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #172554;
            color: white;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            button {
                display: none;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

<h1>Student Information System</h1>
<h2>Student Records Report</h2>

<button onclick="window.print()">Print Report</button>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Father Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Gender</th>
        <th>Department</th>
        <th>Semester</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
        <td><?php echo htmlspecialchars($row['father_name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['phone']); ?></td>
        <td><?php echo htmlspecialchars($row['gender']); ?></td>
        <td><?php echo htmlspecialchars($row['department']); ?></td>
        <td><?php echo htmlspecialchars($row['semester']); ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>