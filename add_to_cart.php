<?php
session_start();
$conn = mysqli_connect("localhost","root","","narvekar_masala",3307);

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$product_id = $_GET['id'];
$quantity = $_GET['qty'];

/* Check if product already in cart */

$check = mysqli_query($conn,"
SELECT * FROM cart
WHERE user_id='$user_id' AND product_id='$product_id'
");

if(mysqli_num_rows($check) > 0){

/* Update quantity */

mysqli_query($conn,"
UPDATE cart
SET quantity = quantity + $quantity
WHERE user_id='$user_id' AND product_id='$product_id'
");

}
else{

/* Insert new item */

mysqli_query($conn,"
INSERT INTO cart (user_id, product_id, quantity)
VALUES ('$user_id','$product_id','$quantity')
");

}

header("Location: cart.php");
exit();
?>