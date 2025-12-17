<?php
session_start();
include "../db.php";
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){ header("Location: ../login.php"); exit; }

if(isset($_POST['add'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $date = $_POST['date'];
    mysqli_query($conn, "INSERT INTO notices(title, details, date) VALUES('$title','$details','$date')");
    header("Location: manage_notices.php");
    exit;
}

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM notices WHERE id=$id");
    header("Location: manage_notices.php");
    exit;
}

$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY date DESC");
?>
<!DOCTYPE html><html><head><title>Manage Notices</title></head><body>
<div class="container">
    <h2>Manage Notices</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br>
        <textarea name="details" placeholder="Details" required></textarea><br>
        <input type="date" name="date" required><br>
        <button name="add">Add Notice</button>
    </form>

    <h3>Existing Notices</h3>
    <table>
        <tr><th>ID</th><th>Title</th><th>Date</th><th>Action</th></tr>
        <?php while($n = mysqli_fetch_assoc($notices)): ?>
            <tr>
                <td><?= $n['id'] ?></td>
                <td><?= htmlspecialchars($n['title']) ?></td>
                <td><?= $n['date'] ?></td>
                <td><a href="manage_notices.php?delete=<?= $n['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="index.php">Back to Dashboard</a></p>
</div>
</body></html>
