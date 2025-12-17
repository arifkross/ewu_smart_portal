<?php
session_start();
include "../db.php";
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){ header("Location: ../login.php"); exit; }

if(isset($_POST['add'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $date = $_POST['date'];
    mysqli_query($conn, "INSERT INTO events(title, details, date) VALUES('$title','$details','$date')");
    header("Location: manage_events.php");
    exit;
}

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM events WHERE id=$id");
    header("Location: manage_events.php");
    exit;
}

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY date DESC");
?>
<!DOCTYPE html><html><head><title>Manage Events</title></head><body>
<div class="container">
    <h2>Manage Events</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br>
        <textarea name="details" placeholder="Details" required></textarea><br>
        <input type="date" name="date" required><br>
        <button name="add">Add Event</button>
    </form>

    <h3>Existing Events</h3>
    <table>
        <tr><th>ID</th><th>Title</th><th>Date</th><th>Action</th></tr>
        <?php while($e = mysqli_fetch_assoc($events)): ?>
            <tr>
                <td><?= $e['id'] ?></td>
                <td><?= htmlspecialchars($e['title']) ?></td>
                <td><?= $e['date'] ?></td>
                <td><a href="manage_events.php?delete=<?= $e['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="index.php">Back to Dashboard</a></p>
</div>
</body></html>
