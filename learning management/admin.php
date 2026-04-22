<?php 
include "auth.php";
include "db.php";

if($_SESSION['role'] != "admin"){
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->

<div class="sidebar">

<h2>BSIT 2A Class Lecture Files</h2>

<a href="admin.php">All Files</a>
<a href="admin_features.php">Admin features</a>

<br><br>

<a href="logout.php">Logout</a>

</div>


<!-- MAIN CONTENT -->

<div class="main">

<h1>Admin Lecture Dashboard</h1>


<!-- Upload Button -->

<button onclick="openUpload()" class="uploadBtn">
Upload Lecture File
</button>


<!-- FILE GRID -->

<div class="fileGrid">

<?php

$result = mysqli_query($conn,"
SELECT files.*, subjects.subject_name
FROM files
JOIN subjects ON files.subject_id = subjects.id
");

while($row = mysqli_fetch_assoc($result)){

echo "
<div class='fileCard'>

<h3>".$row['filename']."</h3>

<p>".$row['subject_name']."</p>

<div class='fileActions'>

<a href='uploads/".$row['filename']."' target='_blank'>
<button class='openBtn'>Open</button>
</a>

<a href='delete.php?id=".$row['id']."' 
onclick='return confirm(\"Delete this file?\")'>
<button class='deleteBtn'>Delete</button>
</a>

</div>

</div>
";

}
?>

</div>

</div>

</div>



<!-- Upload Modal -->

<div id="uploadModal" class="modal">

<div class="modalContent">

<h3>Upload Lecture File</h3>

<form action="upload.php" method="POST" enctype="multipart/form-data">

<input type="file" name="file" required>

<select name="subject" required>
<option value="1">Web Systems</option>
<option value="2">Programming</option>
<option value="3">Networking</option>
<option value="4">Database</option>

</select>

<br><br>

<button type="submit">Upload</button>
<button type="button" onclick="closeUpload()">Cancel</button>

</form>

</div>

</div>


<script src="script.js"></script>

</body>
</html>