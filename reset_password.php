<?php
session_start();
include "db.php";

$token = $_GET['token'] ?? null;
$msg = "";

// Validate token
$q = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token' AND reset_expire > NOW() LIMIT 1");

if(!$token || mysqli_num_rows($q) != 1){
    die("Invalid or expired password reset link!");
}

$user = mysqli_fetch_assoc($q);

if(isset($_POST["change"])){

    $newpass = mysqli_real_escape_string($conn, $_POST["password"]);

    // Update password and clear token
    mysqli_query($conn, "UPDATE users SET password='$newpass', reset_token=NULL, reset_expire=NULL WHERE email='{$user['email']}'");

    $msg = "Password successfully changed!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<style>
body {
    font-family: Arial;
    background: #eef1f5;
    display: flex;
    justify-content: center;
    height: 100vh;
    align-items: center;
}
.container {
    background: white;
    padding: 30px;
    width: 350px;
    box-shadow: 0 0 15px #ddd;
    border-radius: 10px;
}
input {
    width: 100%;
    padding: 10px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    width: 100%;
    padding: 12px;
    background: #0077cc;
    color: white;
    border: none;
    border-radius: 5px;
}
.msg { text-align:center; color:green; }
</style>
</head>
<body>

<div class="container">
    <h2>Reset Password</h2>

    <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

    <form method="POST">
        <label>New Password:</label>
        <input type="password" name="password" required>

        <button name="change">Change Password</button>
    </form>

    <p style="text-align:center;margin-top:10px;">
        <a href="login.php">← Back to Login</a>
    </p>
</div>

</body>
</html>
