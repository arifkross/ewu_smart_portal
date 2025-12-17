<?php
include "db.php";
$msg = '';
if(isset($_POST['submit'])){
    $item = mysqli_real_escape_string($conn, $_POST['item']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    mysqli_query($conn, "INSERT INTO lostfound(item, details, contact) VALUES('$item','$details','$contact')");
    header("Location: lostfound.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Lost Item</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #004080;
            margin-top: 0;
            margin-bottom: 25px;
        }

        form input[type="text"], form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        form input[type="text"]:focus, form textarea:focus {
            border-color: #004080;
            box-shadow: 0 0 5px rgba(0,64,128,0.3);
            outline: none;
        }

        form button {
            background: #004080;
            color: #fff;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: 0.3s;
        }

        form button:hover {
            background: #0066cc;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #004080;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Lost/Found Item</h2>
    <form method="POST">
        <label>Item Name:</label>
        <input type="text" name="item" required>

        <label>Details:</label>
        <textarea name="details" required rows="4" placeholder="Describe the item..."></textarea>

        <label>Contact Info:</label>
        <input type="text" name="contact" required placeholder="Phone or Email">

        <button name="submit">Submit</button>
    </form>
</div>
</body>
</html>
