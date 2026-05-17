<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "narvekar_masala", 3307);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Fetch cart items with product price */

$result = mysqli_query($conn, "
SELECT c.id, p.name, p.price, c.quantity
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id='$user_id'
");

$grand_total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart - Narvekar Masala</title>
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

<div class="cart-container">

<h2>Your Cart</h2>

<table class="cart-table">

<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){

$total = $row['price'] * $row['quantity'];
$grand_total += $total;
?>

<tr>

<td>
<?php echo $row['name']; ?>
</td>

<td>
₹<?php echo $row['price']; ?>
</td>

<td>

<form action="update_cart.php" method="POST">

<input type="hidden" name="cart_id" value="<?php echo $row['id']; ?>">

<input type="number"
name="quantity"
value="<?php echo $row['quantity']; ?>"
min="0.25"
step="0.25"
class="qty-box">

<button type="submit" class="update-btn">Update</button>

</form>

</td>

<td>
₹<?php echo $total; ?>
</td>

<td>
<a href="remove_cart.php?id=<?php echo $row['id']; ?>" class="remove-btn">
Remove
</a>
</td>

</tr>

<?php } ?>

<tr>
<td colspan="3"><strong>Grand Total</strong></td>
<td colspan="2">₹<?php echo $grand_total; ?></td>
</tr>

</table>

<div class="cart-actions">
<a href="products.php" class="continue-btn">Continue Shopping</a>
<a href="checkout.php" class="order-btn">Place Order</a>
</div>

</div>

<footer>
<p>© 2026 Narvekar Masala – All Rights Reserved</p>
</footer>

<script>
function toggleMenu() {
document.getElementById("navLinks").classList.toggle("active");
}
</script>

</body>
</html>