<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>About Us - Narvekar Masala</title>
  <link rel="stylesheet" href="style.css">
  <!-- Google Font -->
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
  <section class="about-section">
    <div class="about-content">
      <h1>About Narvekar Masala</h1>
      <p>Narvekar Masala brings traditional homemade spices directly to your kitchen. Our products are made with love,
        purity, and authentic Maharashtrian flavors. Narvekar Masala is a given name by the surname of the owner
        '<strong>Narvekar</strong>' and so on become a identity since 1959.</p>

      <img src="./shop" alt="">
      <h2>How the story of NARVEKAR MASALA started?</h2>
      <p>When bad fortune hits hard, one usually looks towards one’s strongest skill, as that’s always the best bet to
        help stay afloat. And, thus, Narvekar masala launched into the production of a small line of home-made spices,
        or “masalas”. The spices were made by Late Mr and Mrs Gurunath Narvekar, the very first founder and owner, in
        small quantities every day, and sold in the shop which is in Sawantwadi. The couple used only fresh raw
        materials from the market and customers just loved the recipes and the quality of the masalas. There was no
        looking back! By the time the next generation got involved, now by the time Narvekar Masala is managed by the
        current owner as well the proprietor Mr and Mrs Bharat Narvekar, the second gen of Narvekar Masala.</p>

      <!-- Add your uploaded image here -->
      <img src="./Picture3.jpg" alt="Narvekar Masala Image">
      <p><b>Owner And Founder Of NARVEKAR MASALA<br> Late Mr.Gurunath Narvekar<br><b>(27/09/1931 -
            31/12/2021)</b></b></b></p>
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