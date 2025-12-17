<?php
session_start();
include "../db.php";
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html><html><head><title>Admin Dashboard</title></head><body>
<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?= htmlspecialchars($_SESSION['user']) ?></p>
    <ul>
        <li><a href="manage_events.php">Manage Events</a></li>
        <li><a href="manage_lostfound.php">Manage Lost & Found</a></li>
        <li><a href="manage_notices.php">Manage Notices</a></li>
        <li><a href="manage_resources.php">Manage Resources</a></li>
        <li><a href="../index.php">View Site</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</div>
</body></html>
