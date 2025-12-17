<?php
include "db.php";
$routine = mysqli_query($conn, "SELECT * FROM routine");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Class Routine</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        h2 {
            color: #004080;
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background-color: #004080;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #e6f0ff;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            table th, table td {
                padding: 10px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Class Routine</h2>
    <table>
        <tr>
            <th>Day</th>
            <th>Course</th>
            <th>Time</th>
            <th>Room</th>
        </tr>
        <?php while($r = mysqli_fetch_assoc($routine)): ?>
        <tr>
            <td><?= htmlspecialchars($r['day']) ?></td>
            <td><?= htmlspecialchars($r['course']) ?></td>
            <td><?= htmlspecialchars($r['time']) ?></td>
            <td><?= htmlspecialchars($r['room']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
