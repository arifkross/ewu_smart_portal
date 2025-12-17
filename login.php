<?php
session_start();
include "db.php";

$error = "";

if(!isset($_SESSION['n1'])){
    $_SESSION['n1'] = rand(1, 10);
    $_SESSION['n2'] = rand(1, 10);
}

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = mysqli_real_escape_string($conn, $_POST['password']);
    $captcha = $_POST['captcha'];

    if($captcha != ($_SESSION['n1'] + $_SESSION['n2'])){
        $error = "❌ Wrong captcha answer!";
    }
    else {
      
        $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass' LIMIT 1");

        if(mysqli_num_rows($q) == 1){
            $user = mysqli_fetch_assoc($q);
            $_SESSION['user'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            unset($_SESSION['n1']);
            unset($_SESSION['n2']);

            header("Location: index.php");
            exit;
        } else {
            $error = "❌ Invalid email or password!";
        }
    }

    $_SESSION['n1'] = rand(1, 10);
    $_SESSION['n2'] = rand(1, 10);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>EWU Portal Login</title>

<style>
    body {
        font-family: Arial;
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #fff;
        padding: 35px 40px;
        width: 380px;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .logo {
        display: block;
        margin: 0 auto 15px auto;
        width: 120px;
    }
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
    }
	h5{
		 text-align: center;
		color:green;
	}
    input {
        width: 100%;
        padding: 12px;
        margin: 10px 0 20px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    .captcha-box {
        display: flex;
        align-items: center;
        font-size: 18px;
        margin-bottom: 20px;
        font-weight: bold;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #0077cc;
        color: white;
        border: none;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }
    button:hover {
        background: #005fa3;
    }
    .error {
        color: red;
        text-align: center;
        margin-bottom: 15px;
    }
    .forgot {
        text-align: center;
        margin-top: 15px;
    }
    a {
        text-decoration: none;
        color: #0077cc;
    }
</style>
</head>
<body>

<div class="container">

    <img src="image/images.png" class="logo">
	
	<h5>If your login ID is activated sign in to your account </h5>
    <h2>Sign in to your account</h2>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        
        <label>Login ID / Email:</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <div class="captcha-box">
            <?php echo $_SESSION['n1']." + ".$_SESSION['n2']." = ?"; ?>
        </div>
        <input type="number" name="captcha" placeholder="Enter answer" required>

        <button name="login">SIGN IN</button>
    </form>

    <div class="forgot">
        <a href="forgot_password.php">Forgot your password? Reset it now</a>
    </div>

</div>

</body>
</html>
