<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Shopping Cart</title>
<link href="css/styles.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
  font-family: Arial, sans-serif;
  padding: 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 12px;
  border: 1px solid #ddd;
  text-align: center;
}

img {
  width: 60px;
}

.actions a {
  padding: 6px 10px;
  background: #000;
  color: #fff;
  text-decoration: none;
  margin: 0 5px;
}

.remove {
  background: red;
}

.total {
  font-size: 20px;
  font-weight: bold;
  text-align: right;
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

<h2>Shopping Cart</h2>

<table>
<tr>
  <th>Image</th>
  <th>Product</th>
  <th>Price</th>
  <th>Quantity</th>
  <th>Total</th>
  <th>Action</th>
</tr>

<?php
$subtotal = 0;

if (!empty($_SESSION['cart'])):
foreach ($_SESSION['cart'] as $id => $item):
  $total = $item['price'] * $item['qty'];
  $subtotal += $total;
?>

<tr>
  <td><img src="images/<?= $item['image'] ?>"></td>
  <td><?= $item['name'] ?></td>
  <td>$<?= $item['price'] ?></td>
  <td class="actions">
    <a href="cart_process.php?decrease=<?= $id ?>">−</a>
    <?= $item['qty'] ?>
    <a href="cart_process.php?increase=<?= $id ?>">+</a>
  </td>
  <td>$<?= number_format($total, 2) ?></td>
  <td>
    <a href="cart_process.php?remove=<?= $id ?>" class="remove">Remove</a>
  </td>
</tr>

<?php endforeach; endif; ?>

<tr>
  <td colspan="4" class="total">Subtotal</td>
  <td colspan="2" class="total">$<?= number_format($subtotal, 2) ?></td>
</tr>

</table>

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
