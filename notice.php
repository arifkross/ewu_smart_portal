<?php
include "db.php";
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notice Board</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            background: #007bff;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .notice-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .notice-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }

        .notice-card h3 {
            margin: 0 0 10px;
            color: #333;
        }

        .notice-card p {
            color: #555;
            line-height: 1.6;
        }

        .notice-date {
            display: block;
            margin-top: 15px;
            font-size: 14px;
            color: #888;
            text-align: right;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>📢 Notice Board</h2>

    <?php while($n = mysqli_fetch_assoc($notices)): ?>
        <div class="notice-card">
            <h3><?= htmlspecialchars($n['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($n['details'])) ?></p>
            <span class="notice-date">
                Date: <?= htmlspecialchars($n['date']) ?>
            </span>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
