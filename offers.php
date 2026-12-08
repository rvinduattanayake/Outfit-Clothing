<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Special Offers | Outfit Clothing</title>
  <link href="css/styles.css?v=6" rel="stylesheet" type="text/css">	


  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <script src="js/site.js?v=6"></script>
</head>
<body>

  <nav>
    <div class="logo">
  <span class="main">Outfit</span>
  <span class="sub">Clothing</span>
</div>
    
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php">Home</a></li>	
      <li><a href="men.php">Men</a></li>
      <li><a href="women.php">Women</a></li>
      <li><a href="kids.php">Kids</a></li>
      <li><a href="accessories.php">Accessories</a></li>
      <li><a href="offers.php">Offers</a></li>
    </ul>

    <div class="right-section">
      <div class="search-bar">
        <input type="text" placeholder="Search...">
        <i class="fa fa-search"></i>
      </div>
      <a href="login.php"><i class="fa fa-user"></i></a>
      <a href="cart.php"><i class="fa fa-shopping-cart"></i></a>
    </div>

    <i class="fa fa-bars menu-icon" id="menuIcon"></i>
  </nav>

  <script>
    const menuIcon = document.getElementById('menuIcon');
    const navLinks = document.getElementById('navLinks');

    menuIcon.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  </script>
	
  <!-- Special Offers Section -->
<section class="offers-section">

  <!-- Offer Header -->
  <div class="row row-2">
    <h2 class="offers-title">Special Offers!!</h2>
  </div>

  <!-- Offer 1 -->
  <div class="offer" id="offer-1">
    <div class="small-container">
      <div class="row">
        <div class="col-2">
          <img src="images/converse.png" alt="Converse Hightop">
        </div>
        <div class="col-2 offer-details">
          <p>Exclusively available on Outfit Clothing</p>
          <h1>Converse Hightop - 20% OFF</h1>
          <h2>Reduced Price: Rs. 8000</h2>
          <small>
            With stylish and iconic silhouettes like the Chuck Taylor All Star, One Star, Chuck 70 and Jack Purcell, Converse offers a wide variety of men's shoes to fit your personality. Choose from premium materials like leather, suede and waterproof, and browse men's low top, slip on and high top styles.
          </small>
          <br>
          <button class="add-cart-btn"
            data-name="Converse Hightop"
            data-price="8000"
            data-image="images/converse.png">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Offer 2 -->
  <div class="offer" id="offer-2">
    <div class="small-container">
      <div class="row">
        <div class="col-2">
          <img src="images/pngwing.com (5).png" alt="Premium Hoodie">
        </div>
        <div class="col-2 offer-details">
          <p>Exclusively available on Outfit Clothing</p>
          <h1>Premium Hoodie - 40% OFF</h1>
          <h2>Reduced Price: Rs. 2200</h2>
          <small>
            Stay cozy and stylish with our premium cotton-blend hoodie. Designed for everyday wear, it features a soft interior, adjustable drawstring hood, and a relaxed fit that keeps you warm without feeling bulky. Perfect for layering or lounging in style.
          </small>
          <br>
          <button class="add-cart-btn"
            data-name="Premium Hoodie"
            data-price="2200"
            data-image="images/pngwing.com (5).png">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Offer 3 -->
  <div class="offer" id="offer-3">
    <div class="small-container">
      <div class="row">
        <div class="col-2">
          <img src="images/wallet.png" alt="Leather Wallet">
        </div>
        <div class="col-2 offer-details">
          <p>Exclusively available on Outfit Clothing</p>
          <h1>Leather Wallet - 10% OFF</h1>
          <h2>Reduced Price: Rs. 2550</h2>
          <small>
            A premium leather wallet designed for durability and timeless style. Compact, sleek, and perfect for everyday use. It has a lightweight design with a refined finish for any occasion. Keep your essentials organized in style.
          </small>
          <br>
          <button class="add-cart-btn"
            data-name="Leather Wallet"
            data-price="2550"
            data-image="images/wallet.png">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'offers_deals.php'; ?>
<!---js for add to cart---->
	<script>
  const buttons = document.querySelectorAll(".add-cart-btn");

  buttons.forEach(button => {
    button.addEventListener("click", () => {
      const name = button.getAttribute("data-name");
      const price = parseFloat(button.getAttribute("data-price"));
      const image = button.getAttribute("data-image");

      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      // Check if product already exists
      const existing = cart.find(item => item.name === name);
      if (existing) {
        existing.quantity += 1;
      } else {
        cart.push({ name, price, image, quantity: 1 });
      }

      localStorage.setItem("cart", JSON.stringify(cart));
      alert(`${name} added to cart!`);
    });
  });
</script>

	<!--  Footer section -->

 <footer class="footer" id="footer">
    <div class="footer-container">
      <!-- Column 1: Social Media -->
      <div class="footer-column">
        <h3>Follow Us</h3>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-x-twitter"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Column 2: App Stores -->
      <div class="footer-column">
        <h3>Get Our App</h3>
        <div class="app-icons">
          <a href="#"><i class="fab fa-google-play"></i> Play Store</a><br>
          <a href="#"><i class="fab fa-apple"></i> App Store</a>
        </div>
      </div>

      <!-- Column 3: Useful Links -->
      <div class="footer-column">
        <h3>Useful Links</h3>
        <ul>
          <li><a href="ask_question.php">FAQs</a></li>
          <li><a href="return_policy.html">Return Policy</a></li>
          <li><a href="privacy_pol.html">Privacy Policy</a></li>
          <li><a href="contactus.php">Contact Us</a></li>
        </ul>
      </div>

      <!-- Column 4: Payment Options -->
      <div class="footer-column">
        <h3>Payment Options</h3>
        <div class="payment-icons">
          <i class="fab fa-cc-visa"></i>
          <i class="fab fa-cc-mastercard"></i>
          <i class="fab fa-cc-paypal"></i>
          <i class="fab fa-cc-amex"></i>
        </div>
      </div>
    </div>

    <p class="footer-bottom">&copy; 2025 Outfit Clothing | All Rights Reserved</p>
  </footer>
	
	
	
	
</body>
</html>
