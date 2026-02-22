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
