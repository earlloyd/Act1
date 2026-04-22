<?php
include "db.php";

$file = $_FILES['file']['name'];
$temp = $_FILES['file']['tmp_name'];

$subject_id = $_POST['subject'];

$folder = "uploads/".$file;

move_uploaded_file($temp,$folder);

$sql = "INSERT INTO files (filename, subject_id)
VALUES ('$file','$subject_id')";

mysqli_query($conn,$sql);

header("Location: admin.php");
?>