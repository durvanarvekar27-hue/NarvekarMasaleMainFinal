<?php
require_once "db.php";

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - Narvekar Masala</title>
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

<section class="products-section">
    <h2>Our Products</h2>

    <div class="product-grid">

        <?php while($product = $result->fetch_assoc()) { ?>

            <div class="product-card">
                
                <img src="uploads/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'default.png'; ?>" alt="Product Image">

                <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                <p>₹<?php echo htmlspecialchars($product['price']); ?></p>

                <div class="product-buttons">
                    <a href="product-details.php?slug=<?php echo htmlspecialchars($product['slug']); ?>" class="view-btn">
                        View Details
                    </a>
                </div>

            </div>

        <?php } ?>

    </div>
</section>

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