<?php
include "dbconnect.php";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];

    $role = isset($_POST['role']) ? implode(", ", $_POST['role']) : "";

    $sql = "INSERT INTO teacher (name, designation, salary, role)
            VALUES ('$name', '$designation', '$salary', '$role')";

    if (mysqli_query($conn, $sql)) {
        header("Location: display.php");
    } else {
        echo "Insert Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Entry</title>
     <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #aaa;
            border-radius: 4px;
        }

        input[type="checkbox"] {
            margin-right: 5px;
            margin-top: 10px;
        }

        .checkbox-group {
            margin-top: 5px;
            margin-bottom: 15px;
        }

        input[type="submit"] {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<h2> Teacher Information</h2>

<form action="" method="post">

    Name:
    <input type="text" name="name" required><br><br>

    Designation:
    <select name="designation" required>
        <option value="">Select</option>
        <option value="Lecturer">Lecturer</option>
        <option value="Assistant Professor">Assistant Professor</option>
        <option value="Associate Professor">Associate Professor</option>
                <option value="Professor">Professor</option>
    </select><br><br>

    Salary:
    <input type="number" step="0.01" name="salary" required><br><br>

    Skils:<br>
    <input type="checkbox" name="role[]" value="research">Research
    <input type="checkbox" name="role[]" value="teaching">Teaching
    <input type="checkbox" name="role[]" value="supervising">Supervising<br>

    <input type="submit" name="submit" value="Save">

</form>

</body>
</html>
