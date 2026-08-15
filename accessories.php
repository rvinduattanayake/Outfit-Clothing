<?php
session_start();
?>
<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<link href="css/styles.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">	

<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f4f4;
  margin: 0;
  padding: 20px;
}

h2 {
  text-align: center;
  margin-bottom: 30px;
}

/* PRODUCT GRID */
.products {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 🔥 4 per row */
  gap: 20px;
}

/* PRODUCT CARD */
.card {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  overflow: hidden;
  transition: transform 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

.card-body {
  padding: 15px;
  text-align: center;
}

.card-body h3 {
  font-size: 17px;
  margin: 10px 0;
}

.card-body p {
  font-size: 14px;
  color: #666;
  height: 40px;
  overflow: hidden;
}

.price {
  font-size: 18px;
  font-weight: bold;
  margin: 12px 0;
}

/* BUTTON */
.btn {
  display: inline-block;
  padding: 10px 16px;
  background: #000;
  color: #fff;
  text-decoration: none;
  border-radius: 5px;
}

.btn:hover {
  background: #444;
}

/* RESPONSIVE BREAKPOINTS */
@media (max-width: 1200px) {
  .products {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 900px) {
  .products {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 500px) {
  .products {
    grid-template-columns: 1fr;
  }
}
</style>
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
      <li><a href="offers.html">Offers</a></li>
    </ul>

    <?php if (isset($_SESSION['user_name'])): ?>
<div class="user-info" style="font-family: Arial, sans-serif; display: flex; align-items: center; gap: 10px;">

<a href="<?= isset($_SESSION['user_id']) ? 'profile.php' : 'login.php' ?>">
    <i class="fa fa-user" style="color:purple;"></i>
</a>

  <span style="color: #007bff; font-weight: bold;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
  <a href="logout.php" 
     style="padding: 6px 12px; background-color: #ff4d4f; color: #fff; text-decoration: none; border-radius: 5px; font-size: 14px; transition: background 0.3s;"
     onmouseover="this.style.backgroundColor='#ff7875';"
     onmouseout="this.style.backgroundColor='#ff4d4f';">
    Logout
  </a>
</div>

<?php else: ?>
  <a href="login.php"><i class="fa fa-user"></i></a>
<?php endif; ?>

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
  <br>
  <br>
  <br>

<h2>Accessories</h2>

<div class="products">
<?php
$result = $conn->query("SELECT * FROM products WHERE category='accessories'");
while($row = $result->fetch_assoc()):
?>
  <div class="card">
    <img src="images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
    <div class="card-body">
      <h3><?= $row['name'] ?></h3>
      <p><?= $row['description'] ?></p>
      <div class="price">Rs.<?= $row['price'] ?></div>
      <a href="cart_process.php?add=<?= $row['id'] ?>" class="btn">Add to Cart</a>
      <a href="productDetails.html?id=<?= $row['id'] ?>" class="btn" style="background:#007bff; margin-top:5px;">View</a>

    </div>
  </div>
<?php endwhile; ?>
</div>

<br>
<br>
<!--  Footer section -->

 <footer class="footer">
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
          <li><a href="#">Return Policy</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Contact Us</a></li>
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

    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const menuIcon = document.getElementById("menuIcon");
    const navLinks = document.getElementById("navLinks");

    menuIcon.addEventListener("click", () => {
      navLinks.classList.toggle("active");
      menuIcon.classList.toggle("fa-times");
    });
  });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const navLinks = document.getElementById("navLinks");

  window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
      navLinks.classList.add("scrolled");
    } else {
      navLinks.classList.remove("scrolled");
    }
  });
});
</script>

</body>
</html>