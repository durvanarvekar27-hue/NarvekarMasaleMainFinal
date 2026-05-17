<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ======================
   ADD PRODUCT TO WISHLIST
====================== */

if (isset($_GET['id'])) {

    $product_id = (int)$_GET['id'];

    $productQuery = mysqli_query($conn,
        "SELECT name FROM products WHERE id='$product_id'"
    );

    $productData = mysqli_fetch_assoc($productQuery);
    $product_name = $productData['name'];

    $check = mysqli_query($conn,
        "SELECT * FROM wishlist
         WHERE user_id='$user_id' AND product_id='$product_id'"
    );

    if (mysqli_num_rows($check) == 0) {

        mysqli_query($conn,
            "INSERT INTO wishlist (user_id, product_id, product_name)
             VALUES ('$user_id','$product_id','$product_name')"
        );
    }

    header("Location: wishlist.php");
    exit();
}


/* ======================
   REMOVE FROM WISHLIST
====================== */

if (isset($_GET['remove'])) {

    $wid = (int)$_GET['remove'];

    mysqli_query($conn,
        "DELETE FROM wishlist
         WHERE id='$wid' AND user_id='$user_id'"
    );

    header("Location: wishlist.php");
    exit();
}


/* ======================
   FETCH WISHLIST ITEMS
====================== */

$result = mysqli_query($conn,
    "SELECT wishlist.id AS wid, products.*
     FROM wishlist
     JOIN products ON wishlist.product_id = products.id
     WHERE wishlist.user_id='$user_id'"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Wishlist</title>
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

<div class="wishlist-container">

<h2 class="wishlist-title">❤️ My Wishlist</h2>

<?php if(mysqli_num_rows($result) > 0): ?>

<div class="wishlist-grid">

<?php while($row = mysqli_fetch_assoc($result)): ?>

<div class="card">

<img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Product">

<h3><?php echo $row['name']; ?></h3>

<p class="price">₹<?php echo $row['price']; ?></p>

<div class="btn-group">

<a href="product-details.php?slug=<?php echo $row['slug']; ?>">View</a>

<a href="?remove=<?php echo $row['wid']; ?>"
onclick="return confirm('Remove from wishlist?')">
Remove
</a>

<a href="add_to_cart_from_wishlist.php?id=<?php echo $row['wid']; ?>" class="btn">
Add to Cart
</a>

</div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="btn-group">
😔 Your wishlist is empty <br><br>
<a href="products.php">Continue Shopping</a>
</div>

<?php endif; ?>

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