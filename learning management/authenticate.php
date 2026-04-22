<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    if(password_verify($password, $row['password'])){

        // Save session
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // 🔥 ROLE REDIRECT FIX
        if($row['role'] == 'admin'){
            header("Location: admin.php");   // Admin panel
        }
        else{
            header("Location: index.php");   // Student panel
        }

        exit();

    } else {
        echo "<script>alert('Wrong Password'); window.location='login.php';</script>";
    }

} else {
    echo "<script>alert('User not found'); window.location='login.php';</script>";
}
?>