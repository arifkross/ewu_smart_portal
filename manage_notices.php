<?php
session_start();
include "../db.php";
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['add'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $date = $_POST['date'];
    mysqli_query($conn, "INSERT INTO notices(title, details, date) VALUES('$title','$details','$date')");
    header("Location: manage_notices.php");
    exit;
}

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM notices WHERE id=$id");
    header("Location: manage_notices.php");
    exit;
}

$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Notices</title>

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container{
    max-width: 1000px;
    margin: 40px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

h2{
    text-align: center;
    background: #007bff;
    color: #fff;
    padding: 15px;
    border-radius: 8px;
}

h3{
    margin-top: 40px;
    color: #333;
}

form{
    margin-top: 20px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
}

input, textarea{
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
}

textarea{
    resize: vertical;
    height: 120px;
}

button{
    background: #28a745;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}

button:hover{
    background: #218838;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td{
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

table th{
    background: #343a40;
    color: #fff;
}

table tr:hover{
    background: #f1f1f1;
}

.delete{
    color: #dc3545;
    font-weight: bold;
    text-decoration: none;
}

.delete:hover{
    text-decoration: underline;
}

.back{
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
}

.back:hover{
    text-decoration: underline;
}
</style>
</head>

<body>
<div class="container">
    <h2> Manage Notices</h2>

  
    <form method="POST">
        <input type="text" name="title" placeholder="Notice Title" required>
        <textarea name="details" placeholder="Notice Details" required></textarea>
        <input type="date" name="date" required>
        <button name="add">➕ Add Notice</button>
    </form>

   
    <h3>Existing Notices</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while($n = mysqli_fetch_assoc($notices)): ?>
            <tr>
                <td><?= $n['id'] ?></td>
                <td><?= htmlspecialchars($n['title']) ?></td>
                <td><?= htmlspecialchars($n['date']) ?></td>
                <td>
                    <a class="delete"
                       href="manage_notices.php?delete=<?= $n['id'] ?>"
                       onclick="return confirm('Are you sure you want to delete this notice?')">
                       ❌ Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <a class="back" href="index.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
