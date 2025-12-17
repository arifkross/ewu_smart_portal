<?php
include "db.php";
if(isset($_POST['submit'])){
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);
    mysqli_query($conn, "INSERT INTO complaints(message) VALUES('$msg')");
    header("Location: complaint.php");
    exit;
}
$complaints = mysqli_query($conn, "SELECT * FROM complaints ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaint Box</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 800px;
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

        form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            resize: vertical;
            font-size: 14px;
            margin-bottom: 15px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        form textarea:focus {
            border-color: #004080;
            box-shadow: 0 0 5px rgba(0,64,128,0.3);
            outline: none;
        }

        form button {
            background: #004080;
            color: #fff;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        form button:hover {
            background: #0066cc;
        }

        h3 {
            color: #004080;
            margin-top: 30px;
            margin-bottom: 15px;
            text-align: left;
            border-bottom: 2px solid #004080;
            padding-bottom: 5px;
        }

        .complaint {
            background: #f9f9f9;
            padding: 12px 15px;
            margin-bottom: 12px;
            border-left: 4px solid #004080;
            border-radius: 6px;
        }

        .complaint small {
            display: block;
            color: #555;
            margin-top: 5px;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            form button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Complaint Box</h2>
    <form method="POST">
        <textarea name="msg" required placeholder="Write your complaint..."></textarea>
        <button name="submit">Submit</button>
    </form>

    <h3>Previous Complaints</h3>
    <?php while($c = mysqli_fetch_assoc($complaints)): ?>
        <div class="complaint">
            📌 <?= nl2br(htmlspecialchars($c['message'])) ?>
            <small><?= $c['created_at'] ?></small>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>

