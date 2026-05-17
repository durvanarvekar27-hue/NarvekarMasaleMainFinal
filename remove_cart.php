<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "narvekar_masala", 3307);

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM cart WHERE id='$id'");

header("Location: cart.php");
?>