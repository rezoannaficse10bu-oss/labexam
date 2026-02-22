<?php
include "dbconnect.php";

$id = (int)$_GET['id'];

$sql = "DELETE FROM teacher WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location:display.php");
} else {
    echo "Delete Failed";
}
?>
