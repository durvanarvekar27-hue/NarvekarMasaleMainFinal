<?php
session_start();
require_once "db.php";

/* Check Login */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['buy_now'])){

    $product_id = intval($_POST['product_id']);
    $user_id = intval($_SESSION['user_id']);

    /* Default quantity */

    $quantity = 1;

    /* Check if already in cart */

    $check = mysqli_query($conn, "
    SELECT * FROM cart
    WHERE user_id='$user_id'
    AND product_id='$product_id'
    ");

    if(mysqli_num_rows($check) > 0){

        mysqli_query($conn, "
        UPDATE cart
        SET quantity = quantity + 1
        WHERE user_id='$user_id'
        AND product_id='$product_id'
        ");

    } else {

        mysqli_query($conn, "
        INSERT INTO cart(user_id, product_id, quantity)
        VALUES('$user_id', '$product_id', '$quantity')
        ");
    }

    /* Redirect to checkout */

    header("Location: checkout.php");
    exit();
}
?>