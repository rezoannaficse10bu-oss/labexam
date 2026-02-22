<?php
include "dbconnect.php";
$result = mysqli_query($conn, "SELECT * FROM teacher");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher List</title>
     <style>
        /* General body style */
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #eef2f7;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        /* Table styling */
        table {
            width: 90%;
            margin: 0 auto 20px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background-color: #fff;
            border-radius: 6px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #3498db;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f6fa;
        }

        tr:hover {
            background-color: #d6eaf8;
            transition: background 0.3s;
        }

        /* Link styling */
        a {
            text-decoration: none;
            color: #2980b9;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Return button */
        .return-link {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px 0;
            text-align: center;
            background-color: #3498db;
            color: #fff;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.3s;
        }

        .return-link:hover {
            background-color: #2980b9;
        }

        /* Responsive table */
        @media (max-width: 768px) {
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<h2>Teacher List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Designation</th>
        <th>Salary</th>
        <th>Skils</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['designation'] ?></td>
            <td><?= $row['salary'] ?></td>
            <td><?= $row['role'] ?></td>
            <td><a href="teacher_update.php?id=<?= $row['id'] ?>">Edit</a></td>
            <td><a href="teacher_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
        </tr>
    <?php } ?>
</table>

<a class="return-link" href="teacherform.php">Return</a>

</body>
</html>
