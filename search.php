<?php
session_start();
?>
<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Results</title>
  <link href="css/styles.css?v=6" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 40px;
    }

    h1 {
      text-align: center;
      margin-bottom: 40px;
      color: #333;
    }

    /* PRODUCT GRID */
    .product-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr); /* 4 per row */
      gap: 25px;
      max-width: 1200px;
      margin: auto;
    }

    /* PRODUCT CARD */
    .product {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
    }

    .product:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .product img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .product-content {
      padding: 18px;
    }

    .product h2 {
      font-size: 18px;
      margin: 10px 0;
      color: #222;
    }

    .product p {
      font-size: 14px;
      color: #666;
      margin: 8px 0;
    }

    .price {
      font-size: 18px;
      font-weight: 600;
      color: #6a0dad;
      margin-top: 12px;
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

    /* RESPONSIVE */
    @media (max-width: 1100px) {
      .product-container {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    @media (max-width: 800px) {
      .product-container {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 500px) {
      .product-container {
        grid-template-columns: 1fr;
      }
    }

    .search-main {
      min-height: calc(100vh - 420px);
    }

    .search-main h1 {
      margin-bottom: 10px;
    }

    .search-summary {
      text-align: center;
      color: #666;
      margin-bottom: 30px;
    }

    .search-empty {
      text-align: center;
      padding: 40px 20px;
    }

    .search-empty i {
      font-size: 44px;
      color: #bbb;
      margin-bottom: 15px;
    }

    .search-empty p {
      margin-bottom: 20px;
    }

    .product.is-offer {
      position: relative;
    }

    .offer-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 1;
      background: #e53935;
      color: #fff;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 600;
    }

    /* Offer photos are cut-outs; show the whole item instead of cropping it */
    .product.is-offer img {
      object-fit: contain;
      background: #f3f3f3;
      padding: 12px;
    }

    html[data-theme="dark"] .product.is-offer img {
      background: #2a2a2a;
    }

    .search-empty a {
      display: inline-block;
      padding: 12px 28px;
      background: #ff6600;
      color: #fff;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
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
  <br>
  <br>
  <br>

<?php
// Search products by name, description or category.
// Every word typed must match; a trailing "s" is ignored so "shirts" finds "Shirt".
$q = trim($_GET['q'] ?? '');
$results = [];

if ($q !== '') {
    $words = preg_split('/\s+/', mb_strtolower($q));
    $where = [];
    $params = [];
    foreach ($words as $word) {
        $stem = (mb_strlen($word) > 3 && substr($word, -1) === 's') ? substr($word, 0, -1) : $word;
        $like = '%' . $stem . '%';
        $where[] = '(LOWER(name) LIKE ? OR LOWER(description) LIKE ? OR LOWER(category) IN (?, ?))';
        array_push($params, $like, $like, $word, $stem);
    }
    $sql = 'SELECT * FROM products WHERE ' . implode(' AND ', $where) . ' ORDER BY name';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/**
 * Special offers are written directly in offers.php (not in the database).
 * Read them from that page so search always matches what the Offers page shows.
 */
function load_offers($file) {
    $offers = [];
    if (!is_file($file)) return $offers;
    libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    $doc->loadHTML('<?xml encoding="utf-8"?>' . file_get_contents($file));
    libxml_clear_errors();
    $xp = new DOMXPath($doc);
    $nodes = $xp->query('//div[contains(concat(" ", normalize-space(@class), " "), " offer ")]');
    foreach ($nodes as $i => $node) {
        $btn = $xp->query('.//*[@data-name]', $node)->item(0);
        $title = trim($xp->evaluate('string(.//h1)', $node));
        $name = $btn ? $btn->getAttribute('data-name') : trim(preg_replace('/\s*-\s*\d+%.*$/i', '', $title));
        if ($name === '') continue;
        preg_match('/(\d+\s*%\s*OFF)/i', $title, $m);
        $img = $btn && $btn->getAttribute('data-image') !== ''
            ? $btn->getAttribute('data-image')
            : $xp->evaluate('string(.//img/@src)', $node);
        $offers[] = [
            'id'          => $node->getAttribute('id') ?: 'offer-' . ($i + 1),
            'name'        => $name,
            'discount'    => $m[1] ?? 'Special Offer',
            'price'       => $btn ? $btn->getAttribute('data-price') : '',
            'image'       => $img,
            'description' => trim(preg_replace('/\s+/', ' ', $xp->evaluate('string(.//small)', $node))),
        ];
    }
    return $offers;
}

$offerResults = [];
if ($q !== '') {
    foreach (load_offers(__DIR__ . '/offers.php') as $offer) {
        // Searching "offer", "sale", "deal" or "discount" also lists every offer
        $haystack = mb_strtolower($offer['name'] . ' ' . $offer['description'] . ' offer sale deal discount');
        $match = true;
        foreach ($words as $word) {
            $stem = (mb_strlen($word) > 3 && substr($word, -1) === 's') ? substr($word, 0, -1) : $word;
            if (mb_strpos($haystack, $stem) === false) { $match = false; break; }
        }
        if ($match) $offerResults[] = $offer;
    }
}
$totalFound = count($results) + count($offerResults);
?>

<main class="search-main">
<?php if ($q === ''): ?>
  <h1>Search Products</h1>
  <p class="search-summary">Type a product name, colour or category (men, women, kids, accessories) in the search bar above.</p>
<?php else: ?>
  <h1>Results for "<?= htmlspecialchars($q) ?>"</h1>
  <p class="search-summary"><?= $totalFound ?> product<?= $totalFound === 1 ? '' : 's' ?> found</p>
<?php endif; ?>

<?php if ($q !== '' && $totalFound === 0): ?>
  <div class="search-empty">
    <i class="fa fa-magnifying-glass"></i>
    <p>No products match your search. Try a different word, or browse all products.</p>
    <a href="products.php">View All Products</a>
  </div>
<?php endif; ?>

<div class="product-container">
<?php foreach ($offerResults as $offer): ?>
  <div class="product is-offer">
    <span class="offer-badge"><?= htmlspecialchars($offer['discount']) ?></span>
    <img src="<?= htmlspecialchars($offer['image']) ?>" alt="<?= htmlspecialchars($offer['name']) ?>">
    <div class="product-content">
      <h2><?= htmlspecialchars($offer['name']) ?></h2>
      <p><?= htmlspecialchars(mb_strimwidth($offer['description'], 0, 90, '...')) ?></p>
      <?php if ($offer['price'] !== ''): ?>
      <div class="price">Rs. <?= htmlspecialchars($offer['price']) ?></div>
      <?php endif; ?>
      <a href="offers.php#<?= htmlspecialchars(rawurlencode($offer['id'])) ?>" class="btn" style="background:#e53935;">View Offer</a>
    </div>
  </div>
<?php endforeach; ?>
<?php foreach ($results as $row): ?>
  <div class="product<?= product_discount($row) ? ' has-discount' : '' ?>">
    <?= discount_badge($row) ?>
    <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
    <div class="product-content">
      <h2><?= htmlspecialchars($row['name']) ?></h2>
      <p><?= htmlspecialchars($row['description']) ?></p>
      <?= price_html($row) ?>
      <a href="cart_process.php?add=<?= (int)$row['id'] ?>" class="btn">Add to Cart</a>
      <a href="productDetails.php?id=<?= (int)$row['id'] ?>" class="btn" style="background:#007bff; margin-top:5px;">View</a>
    </div>
  </div>
<?php endforeach; ?>
</div>
</main>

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

</body>
</html>

