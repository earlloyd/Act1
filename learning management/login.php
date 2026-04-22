<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="loginBody">

<div class="loginContainer">

<div class="loginLeft">
<h1>Class Lectures File Manager</h1>
<p>Welcome to Class Lecture File Manager! All your class lectures are here, ppt, pdf, docs, already organized.</p>
</div>

<div class="loginBox">

<form action="authenticate.php" method="POST">

<input type="text" name="username" placeholder="Email or Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" class="loginBtn">Log In</button>

<hr>

<<a href="register.php" class="createBtn">Create New Account</a>
</form>

</div>

</div>

</body>
</html>