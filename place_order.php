<?php
session_start();
include "db.php";

/* Check login */

if(!isset($_SESSION['user_id'])){
    die("User not logged in");
}

$user_id = $_SESSION['user_id'];

/* Receive total */

if(!isset($_POST['total'])){
    die("Total amount not received");
}

$total = $_POST['total'];

/* Payment Method */

$payment_method = "COD";

/* Validate total */

if($total <= 0){
    die("Invalid order total");
}

/* Insert order */

$sql = "INSERT INTO orders 
(user_id, total, payment_method, status, created_at, order_date)
VALUES 
('$user_id', '$total', '$payment_method', 'Pending', NOW(), NOW())";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Order Failed: " . mysqli_error($conn));
}

/* Get order id */

$order_id = mysqli_insert_id($conn);

/* Get cart items */

$cart = mysqli_query($conn, "
SELECT c.product_id, c.quantity, p.price
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id='$user_id'
");

if(!$cart){
    die("Cart fetch error: " . mysqli_error($conn));
}

/* Insert items into order_items */

while($row = mysqli_fetch_assoc($cart)){

    $product_id = $row['product_id'];
    $quantity = $row['quantity'];
    $price = $row['price'];

    $insert_items = mysqli_query($conn, "
    INSERT INTO order_items 
    (order_id, product_id, quantity, price)
    VALUES 
    ('$order_id', '$product_id', '$quantity', '$price')
    ");

    if(!$insert_items){
        die("Order item insert failed: " . mysqli_error($conn));
    }
}

/* Clear cart */

$delete_cart = mysqli_query($conn, "
DELETE FROM cart 
WHERE user_id='$user_id'
");

if(!$delete_cart){
    die("Cart not cleared: " . mysqli_error($conn));
}

/* Redirect to success page */

header("Location: order_success.php");
exit();
?>