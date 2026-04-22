<?php
include "auth.php";
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Class Announcements</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

<div class="sidebar">
<h2>BSIT 2A Class Lecture Files</h2>

<a href="index.php">All Files</a>
<a href="announcements.php">Class Announcements</a>
<a href="schedule.php">Class Schedule</a>

<br><br>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<h1> Class Announcements</h1>

<div class="imageContainer">

<?php
$result = mysqli_query($conn,"
SELECT * FROM features 
WHERE type='announcement'
ORDER BY id DESC LIMIT 1
");

while($row = mysqli_fetch_assoc($result)){
    echo "<img src='images/".$row['image']."' class='featureImage'>";
    echo "<p>".$row['caption']."</p>";
}
?>

</div>

</div>

</div>

</body>
</html>