<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Narvekar Masala</title>
  <link rel="stylesheet" href="style.css">
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
    rel="stylesheet">
</head>
<body>

  <!-- Navbar (same as other pages) -->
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

  <!-- Contact Form -->
  <div class="login-container">
    <div class="login-card">
      <h2>Contact Us</h2>
      <form id="contactForm">
        <div class="input-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" placeholder="Your Name" required>
        </div>

        <div class="input-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
          <label for="message">Your Message</label>
          <textarea id="message" name="message" placeholder="" required></textarea>
        </div>

        <button type="submit" class="login-btn">Send</button>
      </form>
    </div>
  </div>
  <div class="contact-image">
 <img src="./visiting card.jpg" alt="Contact us">
</div>
  <footer>
    © 2026 Narvekar Masala – All Rights Reserved
  </footer>

  <!-- JS for simple validation -->
  <script>
    const contactForm = document.getElementById('contactForm');
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      alert('Message sent successfully!');
      contactForm.reset();
    });
    
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}

  </script>

</body>
</html>
