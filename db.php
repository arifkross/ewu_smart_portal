<?php
$conn = mysqli_connect("localhost", "root", "", "ewu_portal");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
