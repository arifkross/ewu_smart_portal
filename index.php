<?php 
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>EWU Smart Service Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #333;
            padding: 20px 0;
            background-color: #007BFF;
            color: white;
            margin: 0;
        }
        nav {
            background-color: #333;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            display: block;
            font-weight: bold;
            transition: 0.3s;
        }
        nav a:hover {
            background-color: #007BFF;
            color: white;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .container h2 {
            margin-top: 0;
            color: #333;
        }
        .container p {
            color: #555;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
            }
            nav a {
                text-align: center;
                border-top: 1px solid #444;
            }
        }
    </style>
</head>
<body>
    <h1>EWU Smart Service Portal</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="lostfound.php">Lost & Found</a>
        <a href="complaint.php">Complaint Box</a>
        <a href="event.php">Events</a>
        <a href="notice.php">Notice Board</a>
        <a href="routine.php">Routine</a>
        <a href="resources.php">Resources</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="admin/index.php">Admin Panel</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>

    <div class="container">
        <h2>Welcome to EWU Student Portal</h2>
		 <img src="image/images.png" class="logo">
    </div>
</body>
</html>
