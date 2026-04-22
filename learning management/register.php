<?php
include "db.php";

$message = "";

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Check if passwords match
    if($password != $confirm){
        $message = "Passwords do not match!";
    }
    else{

        // Check if username already exists
        $check = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

        if(mysqli_num_rows($check) > 0){
            $message = "Username already exists!";
        }
        else{

            // Hash password (IMPORTANT)
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $sql = "INSERT INTO users (username, password)
                    VALUES ('$username', '$hashedPassword')";

            if(mysqli_query($conn,$sql)){
                header("Location: login.php");
                exit();
            } else {
                $message = "Error creating account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<link rel="stylesheet" href="style.css">
</head>

<body><center>
</br></br>
<div class="loginBox">

<h2>Create New Account</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>

<button type="submit" name="register">Create Account</button>

</form>

<p style="color:red;"><?php echo $message; ?></p>

<br>
<a href="login.php">Already have an account? Login</a>

</div>

</body></center>
</html>