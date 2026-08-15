<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Details</title>

<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
/* Ensure Order Now button is visible */
.add-cart-btn {
  display: inline-block;
  margin-top: 15px;
  padding: 12px 35px;
  background: #6a0dad;
  color: #fff;
  font-size: 16px;
  font-weight: 600;
  border: none;
  border-radius: 30px;
  cursor: pointer;
  transition: 0.3s;
}
.add-cart-btn:hover {
  background: #5a0bb5;
  transform: translateY(-2px);
}
</style>
</head>

<body>

<!-- NAVBAR -->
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
  </ul>

  <div class="right-section">
    <a href="cart.php"><i class="fa fa-shopping-cart"></i></a>
    <?php if(isset($_SESSION['user_name'])): ?>
      <span style="color:#6a0dad;font-weight:bold;">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php"><i class="fa fa-user"></i></a>
    <?php endif; ?>
  </div>
</nav>

<br><br><br>

<!-- PRODUCT DETAILS -->
<div class="small-container single-products">
  <div class="row">

    <div class="col-2">
      <img src="images/carnage5.webp" width="100%" id="ProductImg">

      <div class="small-img-row">
        <div class="small-img-col">
          <img src="images/cranage1.webp" class="small-img">
        </div>
        <div class="small-img-col">
          <img src="images/carnage2.jpg" class="small-img">
        </div>
        <div class="small-img-col">
          <img src="images/carnage3.webp" class="small-img">
        </div>
        <div class="small-img-col">
          <img src="images/cranage4.webp" class="small-img">
        </div>
      </div>
    </div>

    <div class="col-2">
      <p>Home / T-shirt</p>
      <h1>Textured Shirt</h1>
      <h4>Rs. 2500</h4>

      <form action="order_process.php" method="POST">
        <select name="size" required>
          <option value="">Select Size</option>
          <option>XXL</option>
          <option>XL</option>
          <option>L</option>
          <option>Medium</option>
          <option>Small</option>
        </select>

        <input type="number" name="quantity" value="1" min="1" required>

        <!-- REAL DATA -->
        <input type="hidden" name="product_name" value="Textured Shirt">
        <input type="hidden" name="price" value="2500">

        <button type="submit" class="add-cart-btn">
          Order Now
        </button>
      </form>

      <h3>Product Details</h3>
      <p>
        A refined ash shirt with a subtle textured finish.
        Soft, breathable, and perfect for casual or smart wear.
      </p>
    </div>

  </div>
</div>

<!-- PRODUCT IMAGE SCRIPT -->
<script>
const ProductImg = document.getElementById("ProductImg");
const SmallImg = document.getElementsByClassName("small-img");

for (let i = 0; i < SmallImg.length; i++) {
  SmallImg[i].onclick = function () {
    ProductImg.src = SmallImg[i].src;
  }
}
</script>

<!-- FOOTER -->
<footer class="footer">
  <p class="footer-bottom">&copy; 2025 Outfit Clothing | All Rights Reserved</p>
</footer>

</body>
</html>

