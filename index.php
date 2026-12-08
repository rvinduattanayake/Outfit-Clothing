<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clothing Store</title>
  <link href="css/styles.css?v=6" rel="stylesheet" type="text/css">	


  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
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
      <a href="<?= isset($_SESSION['user_id']) ? 'profile.php' : 'login.php' ?>" title="<?= isset($_SESSION['user_id']) ? 'My profile' : 'Log in' ?>"><i class="fa fa-user"></i></a>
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
      <div class="slide"><img src="images/slider/girl6.jpg" alt="Fashion Model 3" decoding="async"></div>
      <div class="slide"><img src="images/slider/girl3.jpg" alt="Fashion Model 4" decoding="async"></div>
      <div class="slide"><img src="images/slider/girl4.jpg" alt="Fashion Model 1" decoding="async"></div>
      <div class="slide"><img src="images/slider/girl2.jpg" alt="Fashion Model 2" decoding="async"></div>
    </div>

    <button class="prev" aria-label="Previous slide">&#10094;</button>
    <button class="next" aria-label="Next slide">&#10095;</button>

    <div class="dots"></div>
  </div>

  <script>
    (function () {
      const slider = document.querySelector('.slider');
      const slides = slider.querySelector('.slides');
      const slideCount = slider.querySelectorAll('.slide').length;
      const dotsContainer = slider.querySelector('.dots');
      const HOLD = 1000;        // how long each photo stays still
      const SLIDE_TIME = 600;   // matches the .slides transition in styles.css
      const INTERVAL = HOLD + SLIDE_TIME;
      let index = 0;
      let timer = null;

      // Create dots dynamically
      for (let i = 0; i < slideCount; i++) {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => { moveToSlide(i); restart(); });
        dotsContainer.appendChild(dot);
      }
      const dots = dotsContainer.querySelectorAll('.dot');

      // Move to a specific slide (translate3d keeps the animation on the GPU)
      function moveToSlide(i) {
        index = (i + slideCount) % slideCount;
        slides.style.transform = `translate3d(-${index * 100}%, 0, 0)`;
        dots.forEach((dot, d) => dot.classList.toggle('active', d === index));
      }

      // Autoplay runs while the carousel is on screen: as the user scrolls it into
      // view the photos start changing (one second each); scrolled away, it stops.
      // It also restarts after manual navigation and stops while the tab is hidden.
      let inView = false;
      function start() { stop(); if (inView && !document.hidden) timer = setInterval(() => moveToSlide(index + 1), INTERVAL); }
      function stop() { if (timer) { clearInterval(timer); timer = null; } }
      function restart() { start(); }

      slider.querySelector('.next').addEventListener('click', () => { moveToSlide(index + 1); restart(); });
      slider.querySelector('.prev').addEventListener('click', () => { moveToSlide(index - 1); restart(); });
      document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());

      new IntersectionObserver(entries => {
        inView = entries[0].isIntersecting;
        inView ? start() : stop();
      }, { threshold: 0.3 }).observe(slider);

      // Touch swipe on phones
      let touchX = null;
      slider.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; stop(); }, { passive: true });
      slider.addEventListener('touchend', e => {
        if (touchX === null) return;
        const dx = e.changedTouches[0].clientX - touchX;
        if (Math.abs(dx) > 40) moveToSlide(index + (dx < 0 ? 1 : -1));
        touchX = null;
        start();
      });
    })();
  </script>


  <h2>New Arrivals</h2>

  <div class="arrivals-container">
  <?php
  // The 8 most recently added products (highest id first)
  $arrivals = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
  foreach ($arrivals as $row):
  ?>
    <div class="product-card<?= product_discount($row) ? ' has-discount' : '' ?>">
      <?= discount_badge($row) ?>
      <div class="product-image">
        <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" loading="lazy">
      </div>
      <div class="product-info">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p><?= htmlspecialchars(ucfirst($row['category'])) ?></p>
        <?= price_html($row) ?>
        <a href="cart_process.php?add=<?= (int)$row['id'] ?>" class="add-btn">Add to Cart</a>
        <a href="productDetails.php?id=<?= (int)$row['id'] ?>" class="add-btn view-arrival">View</a>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$arrivals): ?>
    <p class="arrivals-empty">New products are on their way. Check back soon!</p>
  <?php endif; ?>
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
<!-- Welcome pop-up, shown once right after logging in -->
<div class="welcome-overlay" id="welcomeOverlay" role="dialog" aria-modal="true" aria-labelledby="welcomeTitle">
  <div class="welcome-card">
    <button type="button" class="welcome-close" aria-label="Close" data-close-welcome>&times;</button>
    <div class="welcome-icon"><i class="fa fa-bag-shopping"></i></div>
    <p class="welcome-kicker">You're signed in</p>
    <h2 id="welcomeTitle">Welcome, <?= htmlspecialchars($_SESSION['welcome_name']) ?>!</h2>
    <p class="welcome-text">Great to see you at Outfit Clothing. Explore the new arrivals and don't miss this week's special offers.</p>
    <div class="welcome-actions">
      <button type="button" class="welcome-primary" data-close-welcome>Start Shopping</button>
      <a href="offers.php" class="welcome-secondary">See Offers</a>
    </div>
    <a href="profile.php" class="welcome-link">View my profile &amp; orders &rarr;</a>
  </div>
</div>
<script>
(function () {
  const overlay = document.getElementById('welcomeOverlay');
  const close = () => {
    overlay.classList.add('closing');
    setTimeout(() => overlay.remove(), 250);
    document.removeEventListener('keydown', onKey);
  };
  const onKey = e => { if (e.key === 'Escape') close(); };
  overlay.addEventListener('click', e => { if (e.target === overlay || e.target.closest('[data-close-welcome]')) close(); });
  document.addEventListener('keydown', onKey);
  requestAnimationFrame(() => overlay.classList.add('open'));
  overlay.querySelector('.welcome-primary').focus();
})();
</script>
<?php unset($_SESSION['welcome_name']); endif; ?>




</body>
</html>
