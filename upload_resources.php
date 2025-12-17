<?php
include "../db.php";
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['upload'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){
        $filename = time() . "_" . basename($_FILES['file']['name']);
        $target = __DIR__ . "/../uploads/" . $filename;
        if(move_uploaded_file($_FILES['file']['tmp_name'], $target)){
            mysqli_query($conn, "INSERT INTO resources(title, file) VALUES('$title','$filename')");
            header("Location: manage_resources.php?success=1");
            exit;
        } else {
            $err = "Upload failed.";
        }
    } else {
        $err = "Please choose a file.";
    }
}
?>
<!DOCTYPE html><html><head><title>Upload Resource</title></head><body>
<div class="container">
    <h2>Upload Resource</h2>
    <?php if(isset($err)) echo "<p style='color:red;'>$err</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        Title:<br><input type="text" name="title" required><br>
        File: <br><input type="file" name="file" required><br><br>
        <button name="upload">Upload</button>
    </form>
    <p><a href="manage_resources.php">Back</a></p>
</div>
</body></html>
