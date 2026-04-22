<?php
include "db.php";

$newPassword = password_hash("123", PASSWORD_DEFAULT);

mysqli_query($conn,"UPDATE users SET password='$newPassword' WHERE username='admin'");

echo "Admin password reset successfully!";
?>