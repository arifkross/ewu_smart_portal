<?php
session_start();
include "../db.php";
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){ header("Location: ../login.php"); exit; }

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM lostfound WHERE id=$id");
    header("Location: manage_lostfound.php");
    exit;
}

$items = mysqli_query($conn, "SELECT * FROM lostfound ORDER BY created_at DESC");
?>
<!DOCTYPE html><html><head><title>Manage Lost & Found</title></head><body>
<div class="container">
    <h2>Manage Lost & Found</h2>
    <table>
        <tr><th>ID</th><th>Item</th><th>Contact</th><th>Date</th><th>Action</th></tr>
        <?php while($r = mysqli_fetch_assoc($items)): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['item']) ?></td>
            <td><?= htmlspecialchars($r['contact']) ?></td>
            <td><?= $r['created_at'] ?></td>
            <td><a href="manage_lostfound.php?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="index.php">Back to Dashboard</a></p>
</div>
</body></html>
