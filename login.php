<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "narvekar_masala";
$port = 3307;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$error = "";

// Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address!";
    } else {

        $email    = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id']  = $row['id'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['email']   = $row['email'];

                header("Location: index.php");
                exit();

            } else {
                $error = "Invalid password!";
            }

        } else {
            $error = "Email not registered!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Narvekar Masala</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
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
<div class="login-container">
<div class="login-card">
<h2>Login</h2>

<?php if ($error != "") { ?>
<div class="error-message" style="display:block;">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<div class="input-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" id="login_password" name="password" required>

<div class="show-password">
<input type="checkbox" onclick="toggleLoginPassword()">
<label>Show Password</label>
</div>
</div>

<button type="submit" class="login-btn">Login</button>

<div class="options">
<p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

</form>
</div>
</div>

<script>
function toggleLoginPassword() {
    var pass = document.getElementById("login_password");

    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}

function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}

</script>

</body>
</html>