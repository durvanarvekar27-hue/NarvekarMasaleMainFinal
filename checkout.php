<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

/* Get user details */

$query = "SELECT fullname, phone, address FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    die("User not found.");
}

/* Calculate Cart Total */

$total = 0;

$cart = mysqli_query($conn,"
SELECT p.price, c.quantity
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id='$user_id'
");

while($row = mysqli_fetch_assoc($cart)){
    $total += $row['price'] * $row['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<title>Checkout - Narvekar Masala</title>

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

<div class="register-container">

<h2>Checkout</h2>

<h3>Grand Total: ₹<?php echo $total; ?></h3>

<form class="checkout-form" method="POST" action="place_order.php">

<h3>Shipping Details</h3>

<input type="text" name="fullname"
value="<?php echo $user['fullname']; ?>" required>

<input type="text" name="address"
value="<?php echo $user['address']; ?>" required>

<input type="text" name="city" placeholder="City" required>

<input type="text" name="state" placeholder="State" required>

<input type="text" name="country" placeholder="Country" required>

<input type="text" name="pincode" placeholder="Pincode" required>

<input type="text" name="phone"
value="<?php echo $user['phone']; ?>" required>

<!-- Hidden total -->

<input type="hidden" name="total" value="<?php echo $total; ?>">

<input type="hidden" name="payment_method" value="COD">

<label>Payment Method</label>

<input type="text" value="Cash on Delivery" readonly>

<button class="btn" type="submit">
Place Order
</button>

</form>

</div>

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