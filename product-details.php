<?php
require_once "db.php";

if (!isset($_GET['slug'])) {
    die("Product not found");
}

$slug = $conn->real_escape_string($_GET['slug']);

$query = $conn->query("SELECT * FROM products WHERE slug='$slug'");
$product = $query->fetch_assoc();

if (!$product) {
    die("Product not found");
}
$prevQuery = $conn->query("
    SELECT * FROM products
    WHERE id < {$product['id']}
    ORDER BY id DESC
    LIMIT 1
");
$prevProduct = $prevQuery ? $prevQuery->fetch_assoc() : null;

/* ==============================
   NEXT PRODUCT
============================== */
$nextQuery = $conn->query("
    SELECT * FROM products
    WHERE id > {$product['id']}
    ORDER BY id ASC
    LIMIT 1
");
$nextProduct = $nextQuery ? $nextQuery->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['name']); ?> - Narvekar Masala</title>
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
<div class="back-container">
<a href="products.php" class="back-btn">← Back to Products</a>
</div>
<section class="product-detail-section">
    <div class="product-details-container">

        <!-- Product Image -->
        <div class="product-image">
            <img src="uploads/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'default.png'; ?>"
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <!-- Product Info -->
        <div class="product-info">

            <h1><?php echo htmlspecialchars($product['name']); ?></h1>

            <p class="price">
                MRP ₹<?php echo htmlspecialchars($product['price']); ?> per kg
            </p>

            <p><?php echo htmlspecialchars($product['description']); ?></p>

            <p>
                <strong>Vendor:</strong>
                <?php echo !empty($product['vendor']) ? htmlspecialchars($product['vendor']) : 'Narvekar Masala'; ?>
            </p>

            <p><strong>Select Weight:</strong></p>

            <div class="weight-options">
                <button type="button" class="weight-btn active" data-weight="0.25">250g</button>
                <button type="button" class="weight-btn" data-weight="0.5">500g</button>
                <button type="button" class="weight-btn" data-weight="1">1kg</button>
            </div>

            <p><strong>Number of Packs:</strong></p>

            <div class="pack-quantity">
                <button type="button" onclick="decreasePack()">−</button>
                <input type="number" id="packQty" value="1" min="1">
                <button type="button" onclick="increasePack()">+</button>
            </div>

            <p>
                Total Price:
                <strong id="totalPrice">
                    ₹<?php echo number_format($product['price'] * 0.25, 2); ?>
                </strong>
            </p>

            <div style="margin-top:15px;">
                <button class="view-btn" onclick="addToCart()">Add to Cart</button>
                <button class="view-btn" onclick="buyNow()">Buy Now</button>                <button class="view-btn" onclick="wishlist()">❤ Add to Wishlist</button>
            </div>

        </div>
    </div>
</section>

<!-- Previous & Next Buttons -->
<div style="margin:40px 80px; display:flex; justify-content:space-between;">

    <?php if($prevProduct): ?>
        <a href="product-details.php?slug=<?php echo htmlspecialchars($prevProduct['slug']); ?>" class="view-btn">
            ← Previous Product
        </a>
    <?php endif; ?>

    <?php if($nextProduct): ?>
        <a href="product-details.php?slug=<?php echo htmlspecialchars($nextProduct['slug']); ?>" class="view-btn">
            Next Product →
        </a>
    <?php endif; ?>

</div>

<footer>
    <p>© 2026 Narvekar Masala – All Rights Reserved</p>
</footer>

<script>
let pricePerKg = <?php echo (float)$product['price']; ?>;
let selectedWeight = 0.25;
let packQty = 1;

const weightButtons = document.querySelectorAll(".weight-btn");

weightButtons.forEach(button => {
    button.addEventListener("click", function () {
        weightButtons.forEach(btn => btn.classList.remove("active"));
        this.classList.add("active");

        selectedWeight = parseFloat(this.dataset.weight);
        updateTotal();
    });
});

function increasePack() {
    let input = document.getElementById("packQty");
    input.value = parseInt(input.value) + 1;
    packQty = parseInt(input.value);
    updateTotal();
}

function decreasePack() {
    let input = document.getElementById("packQty");
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
        packQty = parseInt(input.value);
        updateTotal();
    }
}

function updateTotal() {
    let total = pricePerKg * selectedWeight * packQty;
    document.getElementById("totalPrice").innerText = "₹" + total.toFixed(2);
}

function addToCart() {
    let finalQty = selectedWeight * packQty;
    window.location.href = "add_to_cart.php?id=<?php echo $product['id']; ?>&qty=" + finalQty;
}

function buyNow() {
    let finalQty = selectedWeight * packQty;
    window.location.href = "add_to_cart.php?id=<?php echo $product['id']; ?>&qty=" + finalQty;
}

function wishlist() {
    let finalQty = selectedWeight * packQty;
    window.location.href = "wishlist.php?id=<?php echo $product['id']; ?>&qty=" + finalQty;
}

function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>

</body>
</html>