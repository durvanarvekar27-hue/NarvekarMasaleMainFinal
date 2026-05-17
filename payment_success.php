<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Order Successful</title>

<link rel="stylesheet" href="style.css">

<style>

.success-box{
    text-align:center;
    margin-top:100px;
}

.success-box h2{
    color:green;
    font-size:35px;
}

.success-box p{
    font-size:18px;
    margin-top:15px;
}

.success-box a{
    display:inline-block;
    margin-top:25px;
    padding:12px 25px;
    background:#8B0000;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.success-box a:hover{
    background:#a50000;
}

</style>

</head>

<body>

<div class="success-box">

<h2>Order Placed Successfully 🎉</h2>

<p>Thank you for shopping with Narvekar Masala.</p>

<p>Your order has been placed with Cash on Delivery.</p>

<a href="orders.php">View Orders</a>

</div>

</body>
</html>