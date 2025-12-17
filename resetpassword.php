<?php
session_start();
include "db.php";

$msg = "";

// User must come from forgot_password.php
if(!isset($_SESSION["reset_email"])){
    header("Location: forgot_password.php");
    exit;
}

$email = $_SESSION["reset_email"];

if(isset($_POST["update"])){

    $newpass = mysqli_real_escape_string($conn, $_POST["password"]);
    $hash = password_hash($newpass, PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET password='$hash' WHERE email='$email'");

    unset($_SESSION["reset_email"]); // Session clear

    $msg = "Password changed successfully!";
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
    <h2>Set New Password</h2>

    <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

    <form method="POST">
        <label>New Password:</label>
        <input type="password" name="password" required>

        <button name="update">Update Password</button>
    </form>

    <p style="text-align:center;margin-top:10px;">
        <a href="login.php">← Back to Login</a>
    </p>
</div>

</body>
</html>
