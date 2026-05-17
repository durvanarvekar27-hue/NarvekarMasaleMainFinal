<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Get user details
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get total orders
$order_query = "SELECT COUNT(*) as total_orders FROM orders WHERE user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);
$order_data = mysqli_fetch_assoc($order_result);

// Get wishlist count
$wishlist_query = "SELECT COUNT(*) as total_wishlist FROM wishlist WHERE user_id = $user_id";
$wishlist_result = mysqli_query($conn, $wishlist_query);
$wishlist_data = mysqli_fetch_assoc($wishlist_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Narvekar Masala</title>
    <link rel="stylesheet" href="style.css">
    <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
    rel="stylesheet">
</head>
<body>
    <header>
    <div class="navbar">
        <div class="logo">
            <img src="logo 2.png" alt="Narvekar Masala">
        </div>

        <div class="menu-toggle" onclick="toggleMenu()">
            ☰
        </div>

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

<div class="profile-dashboard">

    <h2>Welcome, <?php echo $user['fullname']; ?> 👋</h2>

    <!-- User Details -->
    <div class="profile-card">
        <h3>Personal Details</h3>
        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
        <p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>
        <p><strong>Address:</strong> <?php echo $user['address']; ?></p>
        <p><strong>Date of Birth:</strong> <?php echo $user['dob']; ?></p>
    </div>

    <!-- Summary Section -->
    <div class="summary-container">

        <div class="summary-card">
            <h3>Total Orders</h3>
            <p><?php echo $order_data['total_orders']; ?></p>
        </div>

        <div class="summary-card">
            <h3>Wishlist Items</h3>
            <p><?php echo $wishlist_data['total_wishlist']; ?></p>
        </div>

    </div>

    <!-- Action Buttons -->
    <div class="profile-actions">
        <a href="edit_profile.php" class="btn">Edit Profile</a>
        <a href="change_password.php" class="btn">Change Password</a>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>

</div>
<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>
</body>
</html>