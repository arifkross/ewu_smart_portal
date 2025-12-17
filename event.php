<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include "db.php";
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Events</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f2f4f8;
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
            background: #28a745;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .event-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.18);
        }

        .event-card h3 {
            margin-top: 0;
            color: #333;
        }

        .event-card p {
            color: #555;
            line-height: 1.7;
        }

        .event-date {
            display: inline-block;
            margin-top: 15px;
            font-size: 14px;
            color: #777;
            background: #e9f7ef;
            padding: 6px 12px;
            border-radius: 20px;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>🎉 Upcoming Events</h2>

    <?php while($e = mysqli_fetch_assoc($events)): ?>
        <div class="event-card">
            <h3><?= htmlspecialchars($e['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($e['details'])) ?></p>
            <span class="event-date">
                📅 <?= htmlspecialchars($e['date']) ?>
            </span>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
