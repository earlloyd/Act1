<?php
include "auth.php";
include "db.php";

/* Only Admin */
if($_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

$success = "";

/* Upload Image with Caption */
if(isset($_POST['upload'])){

    $type = $_POST['type'];
    $caption = $_POST['caption'];

    $image = time().'_'.$_FILES['image']['name'];
    $temp  = $_FILES['image']['tmp_name'];

    $folder = "images/".$image;

    if(move_uploaded_file($temp,$folder)){

        mysqli_query($conn,"
            INSERT INTO features (type, image, caption)
            VALUES ('$type','$image','$caption')
        ");

        $success = "Uploaded successfully!";
    }
}

/* Update Caption */
if(isset($_POST['update_caption'])){

    $id = $_POST['id'];
    $caption = $_POST['caption'];

    mysqli_query($conn,"
        UPDATE features 
        SET caption='$caption'
        WHERE id='$id'
    ");

    $success = "Caption updated!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Features</title>
<link rel="stylesheet" href="style.css">

<style>
.successMsg{
    background-color: green;
    color:white;
    padding:10px;
    margin-bottom:15px;
}

.previewImage{
    width:250px;
    border-radius:8px;
}

.featureBox{
    border:1px solid #ccc;
    padding:10px;
    margin-bottom:15px;
}
</style>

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

<h1>Manage Schedule and Announcements</h1>

<?php if($success!=""){ ?>
<div class="successMsg"><?php echo $success; ?></div>
<?php } ?>

<!-- UPLOAD FORM -->
<form method="POST" enctype="multipart/form-data">

<select name="type" required>
<option value="">Select Type</option>
<option value="announcement">Announcement</option>
<option value="schedule">Schedule</option>
</select>

<br><br>

<input type="file" name="image" required>

<br><br>

<textarea name="caption" placeholder="Enter caption..." required></textarea>

<br><br>

<button type="submit" name="upload">Upload</button>

</form>

<hr>

<h2>Uploaded Photos</h2>
<hr>
 </br> </br>

<?php
$result = mysqli_query($conn,"SELECT * FROM features ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
        echo "<div>";
        echo "<p><strong>".ucfirst($row['type'])."</strong></p>";
        echo "</div>";
?>

<div class="featureBox">

<img src="images/<?php echo $row['image']; ?>" class="previewImage">

<p><strong>Caption:</strong> <?php echo $row['caption']; ?></p>

<!-- Edit Caption Form (Admin Only) -->
<form method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<textarea name="caption"><?php echo $row['caption']; ?></textarea>

<button type="submit" name="update_caption">Update Caption</button>

</form>

</div>

<?php } ?>

</body>
</html>