<?php
include "db.php";
$files = mysqli_query($conn, "SELECT * FROM resources ORDER BY created_at DESC");
?>
<!DOCTYPE html><html><head><title>Resources</title></head><body>
<div class="container">
    <h2>Study Resources</h2>
    <a href="admin/manage_resources.php"><button>Upload Resource (Admin)</button></a>
    <?php while($f = mysqli_fetch_assoc($files)): ?>
        <div class="container">
            <h3><?= htmlspecialchars($f['title']) ?></h3>
            <a href="uploads/<?= rawurlencode($f['file']) ?>" download>Download</a>
            <small> — <?= $f['created_at'] ?></small>
        </div>
    <?php endwhile; ?>
</div>
</body></html>
