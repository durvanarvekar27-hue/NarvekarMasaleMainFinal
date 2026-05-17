<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "narvekar_masala", 3307);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM orders 
          WHERE user_id='$user_id' 
          ORDER BY order_date DESC";

$orders = mysqli_query($conn, $query);

if (!$orders) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Orders - Narvekar Masala</title>
<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

<header>
<div class="navbar">

<div class="logo">
<img src="logo 2.png" alt="Narvekar Masala">
</div>

<div class="menu-toggle" onclick="toggleMenu()">☰</div>

<ul class="nav-links" id="navLinks">
<li><a href="index.php">Home</a></li>
<li><a href="products.php">Products</a></li>
<li><a href="wishlist.php">Wishlist</a></li>
<li><a href="cart.php">Cart</a></li>
<li><a href="about.php">About Us</a></li>
<li><a href="contact.php">Contact</a></li>
<li><a href="checkout.php">Checkout</a></li>
<li><a href="profile.php">Profile</a></li>
<li><a href="login.php">Login</a></li>
</ul>

</div>
</header>

<section class="orders-section">

<h2>Your Orders</h2>

<?php if(mysqli_num_rows($orders) > 0){ ?>

<?php while($order = mysqli_fetch_assoc($orders)){ ?>

<div class="profile-card">

<h3>Order ID: #<?php echo $order['id']; ?></h3>

<p>
<strong>Date:</strong>
<?php echo date("d M Y, h:i A", strtotime($order['order_date'])); ?>
</p>

<p>
<strong>Total:</strong> ₹<?php echo $order['total']; ?>
</p>

<p>
<strong>Payment Method:</strong> 
<span style="background:#2d6cdf;color:white;padding:3px 8px;border-radius:4px;">
<?php echo $order['payment_method']; ?>
</span>
</p>

<p>
<strong>Status:</strong> <?php echo $order['status']; ?>
</p>

<form method="POST" action="delete_order.php">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<button class="btn" type="submit" onclick="return confirm('Are you sure you want to delete this order?')">
Delete Order
</button>
</form>

<hr>

<hr>

<h4>Products:</h4>

<?php

$order_id = $order['id'];

$items_query = "
SELECT p.name, p.image, oi.quantity, oi.price
FROM order_items oi
JOIN products p ON oi.product_id = p.id
WHERE oi.order_id='$order_id'
";
$items = mysqli_query($conn, $items_query);

if($items && mysqli_num_rows($items) > 0){

while($item = mysqli_fetch_assoc($items)){

$subtotal = $item['price'] * $item['quantity'];

echo "<div class='order-product' style='display:flex;gap:15px;align-items:center'>";

echo "<img src='uploads/".$item['image']."' width='70' style='border-radius:6px'>";
echo "<p>".$item['name']."</p>";

echo "<p>Qty: ".$item['quantity']."</p>";

echo "<p>₹".$item['price']."</p>";

echo "<p><strong>Subtotal: ₹".$subtotal."</strong></p>";

echo "</div>";

}

}else{

echo "<p>No products found</p>";

}

?>

</div>

<?php } ?>

<?php } else { ?>

<div class="profile-card" style="text-align:center;">
<p>You have not placed any orders yet.</p>
</div>

<?php } ?>

</section>

<footer>
<p>© 2026 Narvekar Masala – All Rights Reserved</p>
</footer>

<script>
function toggleMenu(){
document.getElementById("navLinks").classList.toggle("active");
}
</script>

</body>
</html>