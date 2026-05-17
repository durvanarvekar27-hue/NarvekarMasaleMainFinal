<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Narvekar Masala - Home</title>
    <link rel="stylesheet" href="style.css" />
    <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
    rel="stylesheet">
  </head>
  <body>
    <!-- Header -->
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

    <!-- HERO SLIDER -->
    <section class="hero-slider">
      <div class="slide fade">
        <img src="3 pieces.jpg" alt="Fresh Authentic Spices" />
        <div class="text">
          <h1>Authentic Homemade Spices</h1>
          <p>Made with traditional recipes passed down for generations.</p>
          <a href="products.php" class="btn">Shop Now</a>
        </div>
      </div>

      <div class="slide fade">
        <img src="shop img.jpg" alt="Premium Quality Masala" />
        <div class="text">
          <h1>Premium Quality Masala</h1>
          <p>Finest ingredients. Rich aroma. Perfect taste.</p>
          <a href="products.php" class="btn">Buy Now</a>
        </div>
      </div>

      <div class="slide fade">
        <img src="visiting card.jpg" alt="Healthy Organic Spices" />
        <div class="text">
          <h1>Healthy & 100% Pure</h1>
          <p>No colors, no preservatives – just pure goodness.</p>
          <a href="products.php" class="btn">Explore</a>
        </div>
      </div>
    </section>

    <br /><br />

    <!-- CATEGORIES -->
    <section class="category-section">
      <h2>Shop by Category</h2>

      <div class="category-grid">
        <div class="category-card">
          <a href="products.php" class="stretch-link"></a>
          <img src="./final product/नार्वेकर मसाला (1)/नार्वेकर मसाला (2).png" />
          <h3>Garam Masala</h3>
        </div>

        <div class="category-card">
          <a href="products.php" class="stretch-link"></a>
          <img src="./final product/नार्वेकर मसाला (1)/नार्वेकर मसाला (1).png" />
          <h3>Blended Spices</h3>
        </div>

        <div class="category-card">
          <a href="products.php" class="stretch-link"></a>
          <img src="./final product/नार्वेकर मसाला (1)/1.png" />
          <h3>Powdered Spices</h3>
        </div>

        <div class="category-card">
          <a href="products.php" class="stretch-link"></a>
          <img src="./final product/नार्वेकर मसाला (1)/14.png" />
          <h3>Special Masalas</h3>
        </div>
      </div>
    </section>

    <br />

    <!-- FEATURED PRODUCTS -->
    <section class="products-section">
      <h2>Best Selling Products</h2>

      <div class="product-grid">
        <div class="product-card">
          <img src="./final product/नार्वेकर मसाला (1)/नार्वेकर मसाला (2).png" />
          <h3>Garam Masala</h3>
          <p class="price">600₹/kg</p>
          <a href="products.php" class="btn">View Details</a>
        </div>

        <div class="product-card">
          <img src="./final product/नार्वेकर मसाला (1)/नार्वेकर मसाला (1).png" />
          <h3>Kanda Lasun Masala</h3>
          <p class="price">500₹/kg</p>
          <a href="products.php" class="btn">View Details</a>
        </div>

        <div class="product-card">
          <img src="./final product/नार्वेकर मसाला (1)/1.png" />
          <h3>Turmeric Powder</h3>
          <p class="price">500₹/kg</p>
          <a href="products.php" class="btn">View Details</a>
        </div>

        <div class="product-card">
          <img src="./final product/नार्वेकर मसाला (1)/4.png" />
          <h3>Bedgi Masala Powder</h3>
          <p class="price">800₹/kg</p>
          <a href="products.php" class="btn">View Details</a>
        </div>
      </div>
    </section>

    <br /><br />

    <!-- TESTIMONIALS -->
    <section class="testimonials">
      <h2>What Our Customers Say</h2>

      <div class="testimonial-grid">
        <div class="test-card">
          <p>“The best masala I’ve ever used! Pure, aromatic, and full of flavor.”</p>
          <h4>– Anjali Patil</h4>
        </div>

        <div class="test-card">
          <p>“Narvekar Masala always maintains top-notch quality. My kitchen’s favourite!”</p>
          <h4>– Sameer Kulkarni</h4>
        </div>

        <div class="test-card">
          <p>“Delicious taste and perfect blend. Highly recommended!”</p>
          <h4>– Priya Joshi</h4>
        </div>
      </div>
    </section>

    <br /><br />

    <!-- Footer -->
    <footer>
      <p>© 2025 Narvekar Masala – All Rights Reserved</p>
    </footer>

    <!-- Slider Script -->
    <script>
      let slideIndex = 0;
      showSlides();

      function showSlides() {
        let slides = document.getElementsByClassName("slide");
        for (let i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {
          slideIndex = 1;
        }
        slides[slideIndex - 1].style.display = "block";
        setTimeout(showSlides, 3000);
      }
    </script>
    <script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>
  </body>
</html>
