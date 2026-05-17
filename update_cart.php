<?php
session_start();
$conn = mysqli_connect("localhost","root","","narvekar_masala",3307);

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$cart_id = $_POST['cart_id'];
$quantity = $_POST['quantity'];

mysqli_query($conn,
"UPDATE cart SET quantity='$quantity'
WHERE id='$cart_id' AND user_id='$user_id'");

header("Location: cart.php");
exit();
?>