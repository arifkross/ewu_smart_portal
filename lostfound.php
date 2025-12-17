<?php
include "db.php";
$items = mysqli_query($conn, "SELECT * FROM lostfound ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lost & Found</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        a button {
            background-color: #007BFF;
            color: white;
            padding: 10px 18px;
            margin-bottom: 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        a button:hover {
            background-color: #007BFF;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
        }
        table th {
            background-color: #007BFF;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Lost & Found Items</h2>
    <a href="add_lostfound.php"><button>Add New Item</button></a>
    <table>
        <tr>
            <th>ID</th>
            <th>Item</th>
            <th>Details</th>
            <th>Contact</th>
            <th>Date</th>
        </tr>
        <?php while($r = mysqli_fetch_assoc($items)): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['item']) ?></td>
            <td><?= nl2br(htmlspecialchars($r['details'])) ?></td>
            <td><?= htmlspecialchars($r['contact']) ?></td>
            <td><?= $r['created_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
