<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "narvekar_masala";
$port = 3307;

// Create Connection
$conn = mysqli_connect($host, $user, $password, $database, $port);

// Check Connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// echo "Database Connected Successfully";

?>