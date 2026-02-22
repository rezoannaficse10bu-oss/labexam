<?php
include "dbconnect.php";

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM teacher WHERE id=$id");
$data = mysqli_fetch_assoc($result);

$roles = explode(", ", $data['role']);

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $role = isset($_POST['role']) ? implode(", ", $_POST['role']) : "";

    $sql = "UPDATE teacher SET
            name='$name',
            designation='$designation',
            salary='$salary',
            role='$role'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location:display.php");
    }
}
?>
<!DOCTYPE html>
<html>
<body>

<h2>Update Teacher</h2>

<form method="post">

Name:<br>
<input type="text" name="name" value="<?= $data['name'] ?>"><br><br>

Designation:<br>
<select name="designation">
    <option <?= $data['designation']=="Lecturer"?"selected":"" ?>>Lecturer</option>
    <option <?= $data['designation']=="Assistant Professor"?"selected":"" ?>>Assistant Professor</option>
    <option <?= $data['designation']=="Associate Professor"?"selected":"" ?>>Associate Professor</option>
    <option <?= $data['designation']=="Professor"?"selected":"" ?>>Professor</option>
</select><br><br>

Salary:<br>
<input type="number" step="0.01" name="salary" value="<?= $data['salary'] ?>"><br><br>

Role:<br>
<input type="checkbox" name="role[]" value="research" <?= in_array("research",$roles)?"checked":"" ?>> Research<br>
<input type="checkbox" name="role[]" value="teaching" <?= in_array("teaching",$roles)?"checked":"" ?>> Teaching<br>
<input type="checkbox" name="role[]" value="supervising" <?= in_array("supervising",$roles)?"checked":"" ?>>Supervising<br><br>

<input type="submit" name="update" value="Update">

</form>

</body>
</html>
