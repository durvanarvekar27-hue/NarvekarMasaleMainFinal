<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

if(isset($_POST['order_id'])){

$order_id = $_POST['order_id'];

/* Delete products of the order */

mysqli_query($conn,"DELETE FROM order_items WHERE order_id='$order_id'");

/* Delete order */

mysqli_query($conn,"DELETE FROM orders WHERE id='$order_id'");

/* Redirect back */

header("Location: orders.php");
exit();

}
?>