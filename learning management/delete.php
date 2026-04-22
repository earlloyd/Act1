<?php

include "db.php";

$id = $_GET['id'];

$get = mysqli_query($conn,"SELECT * FROM files WHERE id='$id'");
$file = mysqli_fetch_assoc($get);

$path = "uploads/".$file['filename'];

if(file_exists($path)){
    unlink($path);
}

mysqli_query($conn,"DELETE FROM files WHERE id='$id'");

header("Location: admin.php");

?>