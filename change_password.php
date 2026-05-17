<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$message = "";

if (isset($_POST['change_password'])) {

    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Fetch user password safely
    $query = "SELECT password FROM users WHERE id=$user_id";
    $result = mysqli_query($conn, $query);

    if (!$result || mysqli_num_rows($result) == 0) {
        $message = "User not found!";
    } else {

        $user = mysqli_fetch_assoc($result);

        // 1️⃣ Verify old password
        if (!password_verify($current, $user['password'])) {
            $message = "Current password is incorrect!";
        }

        // 2️⃣ Check if new and confirm match
        elseif ($new !== $confirm) {
            $message = "New passwords do not match!";
        }

        // 3️⃣ Check if new password is same as old password
        elseif (password_verify($new, $user['password'])) {
            $message = "New password cannot be the same as the old password!";
        }

        else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);

            $update = "UPDATE users 
                       SET password='$hashed', 
                           plain_password='$new' 
                       WHERE id=$user_id";

            mysqli_query($conn, $update);

            $message = "Password updated successfully!";
             header("Location: profile.php");
    exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password - Narvekar Masala</title>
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
    <h2>Change Password</h2>

    <?php if($message != "") echo "<p>$message</p>"; ?>

    <form method="POST">

        <label>Current Password</label>
        <input type="password" id="current_password" name="current_password" required>

        <label>New Password</label>
        <input type="password" id="new_password" name="new_password" required>

        <label>Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <div class="show-password">
        <input type="checkbox" onclick="togglePassword()">
        <label>Show Password</label>
        </div>

        <button type="submit" name="change_password">
            Update Password
        </button>

    </form>
</div>

<script>
function togglePassword() {
    var current = document.getElementById("current_password");
    var newPass = document.getElementById("new_password");
    var confirm = document.getElementById("confirm_password");

    if (current.type === "password") {
        current.type = "text";
        newPass.type = "text";
        confirm.type = "text";
    } else {
        current.type = "password";
        newPass.type = "password";
        confirm.type = "password";
    }
}
</script>

</body>
</html>