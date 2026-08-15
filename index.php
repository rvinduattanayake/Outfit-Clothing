<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clothing Store</title>
  <link href="css/styles.css" rel="stylesheet" type="text/css">	


  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div class="logo">
      <span class="main">Outfit</span>
      <span class="sub">Clothing</span>
    </div>

    <ul class="nav-links" id="navLinks">
      <li><a href="index.html">Home</a></li>	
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

  <!--HERO IMAGE SECTION  -->
  <section class="hero">
    <div class="hero-content">
      <h1>Discover Your Style</h1>
      <p>New Arrivals for Men, Women & Kids</p>
      <a href="products.php">Shop Now</a>
    </div>
  </section>

  <!---categories---->	

  <section class="categories-section">
    <h2>Featured Categories</h2>

    <div class="categories-container">

      <div class="category-card">
        <img src="images/men1.jpg" alt="Men's Collection">
        <div class="category-info">Men</div>
      </div>

      <div class="category-card">
        <img src="images/women.jpg" alt="Women's Collection">
        <div class="category-info">Women</div>
      </div>

      <div class="category-card">
        <img src="images/child1.jpg" alt="Kids Wear">
        <div class="category-info">Kids</div>
      </div>

      <div class="category-card">
        <img src="images/watchc2.jpg" alt="Accessories">
        <div class="category-info">Accessories</div>
      </div>

    </div>
  </section>

    <!--image slider-->

  <div class="slider">
    <div class="slides">
      <div class="slide"><img src="images/girl6.jpg"alt="Fashion Model 3"></div>
      <div class="slide"><img src="images/girl3.jpg" alt="Fashion Model 4"></div>
      <div class="slide"><img src="images/girl4.jpg" alt="Fashion Model 1"></div>
      <div class="slide"><img src="images/girl2.jpg" alt="Fashion Model 2"></div>
    </div>

    <button class="prev">&#10094;</button>
    <button class="next">&#10095;</button>

    <div class="dots"></div>
  </div>

  <script>
    const slides = document.querySelector('.slides');
    const slideCount = document.querySelectorAll('.slide').length;
    const dotsContainer = document.querySelector('.dots');
    let index = 0;

    // Create dots dynamically
    for (let i = 0; i < slideCount; i++) {
      const dot = document.createElement('div');
      dot.classList.add('dot');
      if (i === 0) dot.classList.add('active');
      dot.addEventListener('click', () => moveToSlide(i));
      dotsContainer.appendChild(dot);
    }

    const dots = document.querySelectorAll('.dot');

    // Move to specific slide
    function moveToSlide(slideIndex) {
      index = slideIndex;
      slides.style.transform = `translateX(-${index * 100}%)`;
      updateDots();
    }

    // Update dot styles
    function updateDots() {
      dots.forEach(dot => dot.classList.remove('active'));
      dots[index].classList.add('active');
    }

    // Next/Prev Buttons
    document.querySelector('.next').addEventListener('click', () => {
      index = (index + 1) % slideCount;
      moveToSlide(index);
    });

    document.querySelector('.prev').addEventListener('click', () => {
      index = (index - 1 + slideCount) % slideCount;
      moveToSlide(index);
    });

    // Auto Slide every 5 seconds
    setInterval(() => {
      index = (index + 1) % slideCount;
      moveToSlide(index);
    }, 5000);
  </script>


  <h2>New Arrivals</h2>

  <div class="arrivals-container">

    <!-- Product 1 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/img5.jpg">
      </div>
      <div class="product-info">
        <h3>Classic White T-Shirt</h3>
        <p>Men's Wear</p>
        <p class="price">Rs.3000</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 2 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/chinos.webp" alt="Floral Summer Dress">
      </div>
      <div class="product-info">
        <h3>Floral Summer Dress</h3>
        <p>Women's Wear</p>
        <p class="price">$49.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 3 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/cranage1.webp" alt="Denim Jacket">
      </div>
      <div class="product-info">
        <h3>Denim Jacket</h3>
        <p>Unisex</p>
        <p class="price">$59.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 4 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/col3i2.webp" alt="Black Slim-Fit Jeans">
      </div>
      <div class="product-info">
        <h3>Black Slim-Fit Jeans</h3>
        <p>Men's Wear</p>
        <p class="price">$39.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 5 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/col3i1.jpg" alt="Cozy Knit Sweater">
      </div>
      <div class="product-info">
        <h3>Cozy Knit Sweater</h3>
        <p>Women's Wear</p>
        <p class="price">$54.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 6 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/col3i5.webp" alt="Casual Sneakers">
      </div>
      <div class="product-info">
        <h3>Casual Sneakers</h3>
        <p>Footwear</p>
        <p class="price">$64.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 7 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/img5.jpg" alt="Casual Sneakers">
      </div>
      <div class="product-info">
        <h3>Casual Sneakers</h3>
        <p>Footwear</p>
        <p class="price">$64.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

    <!-- Product 8 -->
    <div class="product-card">
      <div class="product-image">
        <img src="images/img12.jpeg" alt="Casual Sneakers">
      </div>
      <div class="product-info">
        <h3>Casual Sneakers</h3>
        <p>Footwear</p>
        <p class="price">$64.99</p>
        <button class="add-btn">Add to Cart</button>
      </div>
    </div>

  </div>

  <!---products button-->

  <div class="button-container">
  <a href="products.php" class="view-btn">View Products</a>
</div>

	
  <!---testimonial---->	
	<div class="testimonial">
		<div class="small-container">
			<h2>What Our Customers Say</h2>
			<div class="row">
				<div class="col-4">
					<div class="qmark">“</div>	
					<p>"Fast delivery and great customer service. The sizes fit perfectly. I’ll definitely shop again."</p>
					<div class="rating">★★★★☆</div>
					<img src ="images/person1.png" alt="person1">
					<h3>Sean Williams</h3>
				</div>
					<div class="col-4">
					<div class="qmark">“</div>	
					<p>"The quality of the clothes is amazing! My hoodie still looks brand new even after multiple washes."</p>
					<div class="rating">★★★★★</div>
					<img src ="images/person2.jpg" alt="person2">
					<h3>Megan Taylor</h3>	
				</div>
					<div class="col-4">
					<div class="qmark">“</div>		
					<p>"Great online shopping experience! The packaging was neat, and the material feels premium."</p>
					<div class="rating">★★★★★</div>
					<img src ="images/person3.jpg" alt="person3">
					<h3>John Stokes</h3>
				</div>
				<div class="col-4">
					<div class="qmark">“</div>		
					<p>"The styles are trendy yet comfortable, and the staff is always so friendly and helpful."</p>
					<div class="rating">★★★★★</div>
					<img src ="images/test.jpeg" alt="person3">
					<h3>Laura Gardner</h3>
				</div>
			</div>
		</div>	
	</div>
	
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
          <li><a href="privacy_pol.html">Privacy Policy</a></li>
          <li><a href="contactus.html">Contact Us</a></li>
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

<?php if (isset($_SESSION['welcome_name'])): ?>
<script>
  alert("Welcome <?= $_SESSION['welcome_name']; ?>!");
</script>
<?php unset($_SESSION['welcome_name']); endif; ?>




</body>
</html>
