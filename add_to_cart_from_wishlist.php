<?php
session_start();
require_once("db.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

if(!isset($_GET['id'])){
header("Location: wishlist.php");
exit();
}

$user_id = $_SESSION['user_id'];
$wishlist_id = (int)$_GET['id'];

/* Get wishlist item */

$result = mysqli_query($conn,
"SELECT * FROM wishlist 
WHERE id='$wishlist_id' AND user_id='$user_id'");

if(mysqli_num_rows($result)==0){
header("Location: wishlist.php");
exit();
}

$item = mysqli_fetch_assoc($result);

$product_id = $item['product_id'];
$quantity = 1;

/* Get product price */

$product = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT price FROM products WHERE id='$product_id'"));

$price = $product['price'];

/* Insert into cart */

mysqli_query($conn,
"INSERT INTO cart(user_id,product_id,quantity,price)
VALUES('$user_id','$product_id','$quantity','$price')");

/* Remove from wishlist */

mysqli_query($conn,
"DELETE FROM wishlist WHERE id='$wishlist_id'");

header("Location: cart.php");
exit();
?>