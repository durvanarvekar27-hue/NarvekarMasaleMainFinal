<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
if (isset($_POST['update'])) {

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = "UPDATE users 
               SET fullname='$fullname',
                   phone='$phone',
                   address='$address'
               WHERE id=$user_id";

    mysqli_query($conn, $update);

    header("Location: profile.php");
    exit();
}

$query = "SELECT * FROM users WHERE id=$user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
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
<div class="edit-profile-container">
    <h2>Edit Profile</h2>

    <form method="POST">

    <label>Name</label>
    <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>">

    <label>Phone</label>
    <input type="text" name="phone" value="<?php echo $user['phone']; ?>">

    <label>Address</label>
    <textarea name="address"><?php echo $user['address']; ?></textarea>

    <button type="submit" name="update">Update Profile</button>

</form>
</div>
<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>
</body>
</html>