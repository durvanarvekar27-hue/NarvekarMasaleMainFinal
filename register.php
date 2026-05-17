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

$show_success_popup = false; // flag to control popup display

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm-password'];
    $countryCode = mysqli_real_escape_string($conn, $_POST['country_code']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $dob      = $_POST['dob'];
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    $allowedCodes = ['+91', '+1', '+44'];

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Enter a valid email address!');</script>";
    }

    // Country code validation
    else if (!in_array($countryCode, $allowedCodes)) {
        echo "<script>alert('Invalid country code selected!');</script>";
    }

    // Phone validation (exactly 10 digits)
    else if (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo "<script>alert('Phone number must be exactly 10 digits!');</script>";
    }

    // DOB validation
    else if ($dob > '2026-12-31') {
        echo "<script>alert('Date of Birth cannot be after 31-12-2026!');</script>";
    }

    // Password length
    else if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters!');</script>";
    }

    // Password match
    else if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!');</script>";
    }

    else {

        // Create full phone number
        $full_phone = $countryCode . $phone;

        // Check if email exists
        $checkEmail = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($checkEmail) > 0) {
            echo "<script>alert('Email already registered!');</script>";
        }

        // Check if phone exists
        else {
            $checkPhone = mysqli_query($conn, "SELECT id FROM users WHERE phone='$full_phone'");
            if (mysqli_num_rows($checkPhone) > 0) {
                echo "<script>alert('Phone number already registered!');</script>";
            }

            else {

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (fullname, email, password, phone, dob, address)
                        VALUES ('$fullname', '$email', '$hashed_password', '$full_phone', '$dob', '$address')";

                if (mysqli_query($conn, $sql)) {
                    $show_success_popup = true;
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="success.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
       
<body>

<header>
    <div class="navbar">
        <div class="logo">
            <img src="./logo 2.png" alt="Narvekar Masala">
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

<div class="register-page">
<div class="register-container">
<h2>Create Account</h2>

<form method="POST">

<label>Full Name</label>
<div class="input-icon">
<i class="fa fa-user"></i>
<input type="text" name="fullname" required>
</div>
<label>Email Address</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" id="reg_password" name="password" required>

<label>Confirm Password</label>
<input type="password" id="reg_confirm" name="confirm-password" required>

<label>Phone Number</label>

<div class="phone-group">
    <select name="country_code" required>
        <option value="+91">+91 🇮🇳</option>
        <option value="+1">+1 🇺🇸</option>
        <option value="+44">+44 🇬🇧</option>
    </select>

    <input type="text" name="phone" id="phoneInput"
           maxlength="10"
           placeholder="Enter 10 digit number"
           required>
</div>
<label>Date of Birth</label>
<input type="date" name="dob" max="2026-12-31" required>

<label>Address / Country / City</label>
<input type="text" name="address" required>

<div class="show-password">
<input type="checkbox" onclick="toggleRegisterPassword()">
<label>Show Passwords</label>
</div>

<div class="button-group">
<button type="submit" class="register-btn">Register</button>
<button type="reset" class="reset-btn">Reset</button>
<button type="button" class="back-btn" onclick="history.back()">Back</button>
</div>

</form>
</div>
</div>
<!-- Success Popup (shown only on success) -->
<div class="success-overlay" id="successPopup">
    <div class="success-box">
        <div class="success-icon">✔</div>
        <h2>Registration Successful!</h2>
        <p>Welcome to Narvekar Masala! Your account is ready.</p>
        <button class="success-btn" onclick="closeSuccess()">OK</button>
    </div>
</div>

<footer>
<p>© 2026 Narvekar Masala – All Rights Reserved</p>
</footer>

<script>
function toggleRegisterPassword() {
    var pass = document.getElementById("reg_password");
    var confirm = document.getElementById("reg_confirm");

    if (pass.type === "password") {
        pass.type = "text";
        confirm.type = "text";
    } else {
        pass.type = "password";
        confirm.type = "password";
    }
}

const phoneInput = document.getElementById("phoneInput");

phoneInput.addEventListener("input", function() {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
});

function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}

// Success popup control
<?php if ($show_success_popup) { ?>
    document.getElementById("successPopup").style.display = "flex";
<?php } ?>

function closeSuccess() {
    document.getElementById("successPopup").style.display = "none";
    window.location.href = "login.php";  // redirect after closing
}
</script>

</body>
</html>