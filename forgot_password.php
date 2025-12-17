<?php
session_start();
include "db.php";

$msg = "";
$step = 1; 

if(isset($_SESSION["reset_email"])) {
    $step = 2;
}
if(isset($_POST["check_email"])){

    $email = mysqli_real_escape_string($conn, $_POST["email"]);

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

    if(mysqli_num_rows($q) == 1){
        $_SESSION["reset_email"] = $email;
        $step = 2;
    } 
    else {
        $msg = "Email not found!";
    }
}

if(isset($_POST["update"])){

    if(isset($_SESSION["reset_email"])){

        $email = $_SESSION["reset_email"];
        $newpass = mysqli_real_escape_string($conn, $_POST["password"]);

        $hash = password_hash($newpass, PASSWORD_DEFAULT);

        $update = mysqli_query($conn, 
            "UPDATE users SET password='$hash' WHERE email='$email'"
        );

        if($update){
            $msg = "Password changed successfully!";
        } else {
            $msg = "Password update failed: " . mysqli_error($conn);
        }

        unset($_SESSION["reset_email"]);
        $step = 1;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot / Reset Password</title>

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
.err { text-align:center; color:red; }
</style>

</head>
<body>

<div class="container">

    <h2><?php echo ($step == 1) ? "Forgot Password" : "Set New Password"; ?></h2>

    <?php 
        if($msg) echo "<p class='msg'>$msg</p>"; 
    ?>
    <?php if($step == 1): ?>

        <form method="POST">
            <label>Enter your Email:</label>
            <input type="email" name="email" required>
            <button name="check_email">Next</button>
        </form>

    <?php else: ?>

        <form method="POST">
            <label>New Password:</label>
            <input type="password" name="password" required>

            <button name="update">Update Password</button>
        </form>

    <?php endif; ?>

    <p style="text-align:center;margin-top:10px;">
        <a href="login.php">← Back to Login</a>
    </p>

</div>

</body>
</html>
