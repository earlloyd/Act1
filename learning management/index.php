<?php 
include "auth.php";
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Lecture Files</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->

<div class="sidebar">
<h2>BSIT 2A Class Lecture Files</h2>

<a href="index.php">All Files</a>
<a href="announcements.php"> Class Announcements</a>
<a href="schedule.php">Class Schedule</a>
<br><br>
<a href="logout.php">Logout</a>
</div>


<!-- MAIN CONTENT -->

<div class="main">

<h1>Class Lecture File Manager</h1>


<!-- WEB SYSTEMS -->

<h2 class="folderTitle" onclick="toggleFolder('webFolder')">📁 Web Systems</h2>

<div id="webFolder" class="folderContent">
<div class="fileGrid">

<?php
$result = mysqli_query($conn,"
SELECT files.*
FROM files
JOIN subjects ON files.subject_id = subjects.id
WHERE subjects.subject_name = 'Web Systems'
");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="fileCard">
<h3><?php echo $row['filename']; ?></h3>

<div class="fileActions">

<a href="uploads/<?php echo $row['filename']; ?>" target="_blank">
<button class="openBtn">Open</button>
</a>

<a href="uploads/<?php echo $row['filename']; ?>" download>
<button class="downloadBtn">Download</button>
</a>

</div>
</div>

<?php } ?>

</div>
</div>



<!-- PROGRAMMING -->

<h2 class="folderTitle" onclick="toggleFolder('progFolder')">📁 Programming</h2>

<div id="progFolder" class="folderContent">
<div class="fileGrid">

<?php
$result = mysqli_query($conn,"
SELECT files.*
FROM files
JOIN subjects ON files.subject_id = subjects.id
WHERE subjects.subject_name = 'Programming'
");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="fileCard">
<h3><?php echo $row['filename']; ?></h3>

<div class="fileActions">

<a href="uploads/<?php echo $row['filename']; ?>" target="_blank">
<button class="openBtn">Open</button>
</a>

<a href="uploads/<?php echo $row['filename']; ?>" download>
<button class="downloadBtn">Download</button>
</a>

</div>
</div>

<?php } ?>

</div>
</div>



<!-- NETWORKING -->

<h2 class="folderTitle" onclick="toggleFolder('netFolder')">📁 Networking</h2>

<div id="netFolder" class="folderContent">
<div class="fileGrid">

<?php
$result = mysqli_query($conn,"
SELECT files.*
FROM files
JOIN subjects ON files.subject_id = subjects.id
WHERE subjects.subject_name = 'Networking'
");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="fileCard">
<h3><?php echo $row['filename']; ?></h3>

<div class="fileActions">

<a href="uploads/<?php echo $row['filename']; ?>" target="_blank">
<button class="openBtn">Open</button>
</a>

<a href="uploads/<?php echo $row['filename']; ?>" download>
<button class="downloadBtn">Download</button>
</a>

</div>
</div>

<?php } ?>

</div>
</div>



<!-- DATABASE -->

<h2 class="folderTitle" onclick="toggleFolder('dbFolder')">📁 Database</h2>

<div id="dbFolder" class="folderContent">
<div class="fileGrid">

<?php
$result = mysqli_query($conn,"
SELECT files.*
FROM files
JOIN subjects ON files.subject_id = subjects.id
WHERE subjects.subject_name = 'Database'
");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="fileCard">
<h3><?php echo $row['filename']; ?></h3>

<div class="fileActions">

<a href="uploads/<?php echo $row['filename']; ?>" target="_blank">
<button class="openBtn">Open</button>
</a>

<a href="uploads/<?php echo $row['filename']; ?>" download>
<button class="downloadBtn">Download</button>
</a>

</div>
</div>

<?php } ?>

</div>
</div>

</div>

<script src="script.js"></script>

</body>
</html>