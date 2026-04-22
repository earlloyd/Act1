<?php 
include "auth.php";
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Programming</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->

<div class="sidebar">

<h2>Lecture Files</h2>

<a href="admin.php">All Files</a>
<a href="websystems.php">Web Systems</a>
<a href="programming.php">Programming</a>
<a href="networking.php">Networking</a>
<a href="database.php">Database</a>

<br><br>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>Programming Files</h1>

<div class="fileGrid">

<?php

$result = mysqli_query($conn,"
SELECT files.*
FROM files
JOIN subjects ON files.subject_id = subjects.id
WHERE subjects.subject_name = 'Programming'
");

while($row = mysqli_fetch_assoc($result)){

echo "
<div class='fileCard'>

<h3>".$row['filename']."</h3>

<a href='uploads/".$row['filename']."' target='_blank'>
<button class='openBtn'>Open</button>
</a>

<a href='uploads/".$row['filename']."' download>
<button class='downloadBtn'>Download</button>
</a>

</div>
";

}

?>

</div>

</div>

</div>

</body>
</html>