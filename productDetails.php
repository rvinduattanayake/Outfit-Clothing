<?php
session_start();
include 'db.php';

/*
 * Product details for ANY product: productDetails.php?id=<product id>
 * Name, photo, price (with discount), category and description come from the
 * products table, so every product's View button gets its own page.
 *
 * Optional extras per product (product id => settings):
 *   'gallery' => extra photos (in images/) shown as clickable thumbnails
 *   'details' => a longer description shown under "Product Details"
 * Products without an entry just use their database photo and description.
 */
$PRODUCT_EXTRAS = [
    10 => [ // Textured Shirt
        'gallery' => ['cranage1.webp', 'carnage2.jpg', 'carnage3.webp', 'cranage4.webp'],
        'details' => 'A refined ash shirt with a subtle textured finish. Soft, breathable, and perfect for casual or smart wear.',
    ],
];

$CATEGORY_PAGES = ['men' => 'men.php', 'women' => 'women.php', 'kids' => 'kids.php', 'accessories' => 'accessories.php'];

/*
 * Size options. The type is picked from the product name (so new shoes, watches
 * or wallets added in Manage Products get the right sizes automatically), or
 * can be forced per product with 'size_type' in $PRODUCT_EXTRAS.
 *   value = what is saved with the order, label/note = what the customer sees
 */
$SIZE_PROFILES = [
    'clothing' => [
        'title' => 'Select Size',
        'options' => [
            ['value' => 'S',   'label' => 'S',   'note' => 'Chest 86–91 cm'],
            ['value' => 'M',   'label' => 'M',   'note' => 'Chest 96–101 cm'],
            ['value' => 'L',   'label' => 'L',   'note' => 'Chest 106–111 cm'],
            ['value' => 'XL',  'label' => 'XL',  'note' => 'Chest 116–121 cm'],
            ['value' => 'XXL', 'label' => 'XXL', 'note' => 'Chest 126–131 cm'],
        ],
    ],
    'kids' => [
        'title' => 'Select Age',
        'options' => [
            ['value' => '2-3 years',   'label' => '2–3 Y',   'note' => 'Height 92–98 cm'],
            ['value' => '4-5 years',   'label' => '4–5 Y',   'note' => 'Height 104–110 cm'],
            ['value' => '6-7 years',   'label' => '6–7 Y',   'note' => 'Height 116–122 cm'],
            ['value' => '8-9 years',   'label' => '8–9 Y',   'note' => 'Height 128–134 cm'],
            ['value' => '10-12 years', 'label' => '10–12 Y', 'note' => 'Height 140–152 cm'],
        ],
    ],
    'shoes' => [
        'title' => 'Select Shoe Size',
        'options' => [
            ['value' => 'UK 6 / EU 39',  'label' => 'UK 6',  'note' => 'EU 39 · 24.5 cm'],
            ['value' => 'UK 7 / EU 41',  'label' => 'UK 7',  'note' => 'EU 41 · 25.4 cm'],
            ['value' => 'UK 8 / EU 42',  'label' => 'UK 8',  'note' => 'EU 42 · 26.2 cm'],
            ['value' => 'UK 9 / EU 43',  'label' => 'UK 9',  'note' => 'EU 43 · 27.1 cm'],
            ['value' => 'UK 10 / EU 44', 'label' => 'UK 10', 'note' => 'EU 44 · 27.9 cm'],
            ['value' => 'UK 11 / EU 46', 'label' => 'UK 11', 'note' => 'EU 46 · 28.8 cm'],
        ],
        'guide' => 'Not sure? Stand on a sheet of paper, mark your heel and longest toe, and measure the distance. Pick the size whose foot length (cm) matches or is just above yours.',
    ],
    'watch' => [
        'title' => 'Select Wrist Size',
        'options' => [
            ['value' => 'Small (14-16 cm wrist)',   'label' => 'Small',   'note' => '14–16 cm wrist'],
            ['value' => 'Medium (16-18 cm wrist)',  'label' => 'Medium',  'note' => '16–18 cm wrist'],
            ['value' => 'Large (18-20 cm wrist)',   'label' => 'Large',   'note' => '18–20 cm wrist'],
            ['value' => 'X-Large (20-22 cm wrist)', 'label' => 'X-Large', 'note' => '20–22 cm wrist'],
        ],
        'guide' => 'How to measure: wrap a strip of paper or a tape measure around your wrist just below the wrist bone, mark where it overlaps, and measure the length in cm. Most adult wrists are Medium (16–18 cm).',
    ],
];

// Wallets have one size, so show what it is instead of asking for a size.
$DEFAULT_DIMENSIONS = [
    'wallet' => [
        'Folded'   => '11.5 × 9.5 × 1.5 cm (fits a front or back trouser pocket)',
        'Opened'   => '23 × 9.5 cm',
        'Capacity' => '6 card slots, 2 note compartments, 1 ID window',
    ],
];

function detect_size_type(array $product, array $extras) {
    if (!empty($extras['size_type'])) return $extras['size_type'];
    $text = strtolower($product['name'] . ' ' . $product['description']);
    if (preg_match('/\b(shoes?|sneakers?|trainers?|converse|boots?|heels|sandals?|slippers?)\b/', $text)) return 'shoes';
    if (preg_match('/\bwatch(es)?\b/', $text)) return 'watch';
    if (preg_match('/\b(wallet|purse)s?\b/', $text)) return 'wallet';
    switch (strtolower($product['category'])) {
        case 'kids':  return 'kids';
        case 'men':
        case 'women': return 'clothing';
    }
    return 'none';
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($product) {
    $extras   = $PRODUCT_EXTRAS[$product['id']] ?? [];
    $gallery  = array_values(array_unique(array_merge([$product['image']], $extras['gallery'] ?? [])));
    $details  = $extras['details'] ?? $product['description'];
    $category = strtolower($product['category']);
    $catPage  = $CATEGORY_PAGES[$category] ?? 'products.php';
    $sizeType   = detect_size_type($product, $extras);
    $sizes      = $SIZE_PROFILES[$sizeType] ?? null;
    $dimensions = $extras['dimensions'] ?? ($DEFAULT_DIMENSIONS[$sizeType] ?? null);

    // "You may also like": other products from the same category
    $rel = $conn->prepare("SELECT * FROM products WHERE category = ? AND id <> ? ORDER BY id DESC LIMIT 4");
    $rel->bind_param("si", $product['category'], $product['id']);
    $rel->execute();
    $related = $rel->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $product ? htmlspecialchars($product['name']) . ' | Outfit Clothing' : 'Product Not Found | Outfit Clothing' ?></title>

<link rel="stylesheet" href="css/styles.css?v=6">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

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

.details-main {
  padding-top: 70px;
}

/* Two equal columns, so small product photos don't shrink the image column */
.details-main .row > .col-2 {
  flex: 1 1 0;
  min-width: 0;
}

.details-main #ProductImg {
  width: 100%;
  max-width: 460px;
  object-fit: contain;
}

.breadcrumb a {
  color: inherit;
  text-decoration: none;
}

.breadcrumb a:hover {
  color: #ff6600;
}

.details-image {
  position: relative;
}

.small-img.active {
  outline: 3px solid #ff6600;
  outline-offset: 2px;
}

.details-price {
  font-size: 24px;
  margin: 10px 0;
}

.order-form select,
.order-form input[type="number"] {
  padding: 10px;
  margin: 15px 10px 0 0;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
}

.order-form select {
  display: inline-block;
}

.order-form input[type="number"] {
  width: 70px;
}

/* Size picker (clickable chips) */
.size-picker {
  border: none;
  padding: 0;
  margin: 18px 0 0;
}

.size-picker legend {
  font-weight: 600;
  margin-bottom: 10px;
}

.size-options {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.size-chip {
  position: relative;
  cursor: pointer;
}

.size-chip input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.size-chip .size-label,
.size-chip .size-note {
  display: block;
  text-align: center;
}

.size-chip {
  min-width: 82px;
  padding: 10px 12px;
  border: 2px solid #ddd;
  border-radius: 10px;
  background: #fff;
  transition: border-color 0.2s, background 0.2s, transform 0.1s;
}

.size-chip:hover {
  border-color: #6a0dad;
}

.size-chip .size-label {
  font-weight: 700;
  font-size: 15px;
}

.size-chip .size-note {
  font-size: 11px;
  color: #777;
  margin-top: 2px;
  white-space: nowrap;
}

.size-chip:has(input:checked) {
  border-color: #6a0dad;
  background: #f3ecfb;
}

.size-chip:has(input:focus-visible) {
  outline: 3px solid rgba(106, 13, 173, 0.35);
  outline-offset: 2px;
}

.size-chip:active {
  transform: scale(0.97);
}

.size-guide {
  margin-top: 12px;
  font-size: 14px;
}

.size-guide summary {
  cursor: pointer;
  color: #6a0dad;
  font-weight: 600;
}

.size-guide p {
  margin-top: 8px;
  line-height: 1.6;
  color: #555;
}

/* Fixed-size products (e.g. wallet) */
.product-dimensions {
  margin-top: 18px;
  padding: 14px 18px;
  border-radius: 10px;
  background: #f5f5f7;
  border-left: 4px solid #6a0dad;
}

.product-dimensions h4 {
  margin: 0 0 8px;
  font-size: 16px;
}

.product-dimensions dl {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 6px 14px;
  margin: 0;
  font-size: 14px;
}

.product-dimensions dt {
  font-weight: 600;
}

.product-dimensions dd {
  margin: 0;
  color: #555;
}

.qty-label {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-top: 16px;
  font-weight: 600;
}

.qty-label input {
  margin: 0 !important;
}

html[data-theme="dark"] .size-chip {
  background: #1e1e1e;
  border-color: #3f3f46;
}

html[data-theme="dark"] .size-chip .size-note,
html[data-theme="dark"] .size-guide p,
html[data-theme="dark"] .product-dimensions dd {
  color: #a1a1aa;
}

html[data-theme="dark"] .size-chip:has(input:checked) {
  background: #2a2138;
  border-color: #b98cf0;
}

html[data-theme="dark"] .size-guide summary {
  color: #b98cf0;
}

html[data-theme="dark"] .product-dimensions {
  background: #1e1e1e;
}

.order-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 12px;
  margin-top: 18px;
}

.order-actions .add-cart-btn {
  margin-top: 0;
}

.cart-link {
  display: inline-block;
  padding: 12px 28px;
  border: 2px solid #111;
  border-radius: 30px;
  color: #111;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

.cart-link:hover {
  background: #111;
  color: #fff;
}

.details-text h3 {
  margin-top: 30px;
}

.details-text p {
  line-height: 1.7;
  margin-top: 8px;
}

.related {
  max-width: 1100px;
  margin: 0 auto;
  padding: 10px 20px 60px;
}

.related-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
}

.related-card {
  display: block;
  position: relative;
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transition: transform 0.3s;
}

.related-card:hover {
  transform: translateY(-5px);
}

.related-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.related-card .related-info {
  padding: 12px;
  text-align: center;
}

.related-card h4 {
  margin: 0 0 6px;
  font-size: 1rem;
}

.not-found {
  text-align: center;
  padding: 140px 20px 100px;
}

.not-found i {
  font-size: 50px;
  color: #bbb;
  margin-bottom: 15px;
}

.not-found a {
  display: inline-block;
  margin-top: 20px;
  padding: 12px 28px;
  background: #ff6600;
  color: #fff;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 600;
}

html[data-theme="dark"] .order-form .add-cart-btn {
  background: #6a0dad;
  border-color: #6a0dad;
}

html[data-theme="dark"] .order-form .add-cart-btn:hover {
  background: #7d1fd1;
}

html[data-theme="dark"] .related-card {
  background: #1e1e1e;
}

html[data-theme="dark"] .cart-link {
  border-color: #e4e4e7;
  color: #e4e4e7;
}

html[data-theme="dark"] .cart-link:hover {
  background: #e4e4e7;
  color: #111;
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

<?php if (!$product): ?>
<main class="not-found">
  <i class="fa fa-shirt"></i>
  <h2>Product not found</h2>
  <p>This product may have been removed. Have a look at our other products instead.</p>
  <a href="products.php">View All Products</a>
</main>
<?php else: ?>

<!-- PRODUCT DETAILS -->
<div class="small-container single-products details-main">
  <div class="row">

    <div class="col-2 details-image<?= product_discount($product) ? ' has-discount' : '' ?>">
      <?= discount_badge($product) ?>
      <img src="images/<?= htmlspecialchars($gallery[0]) ?>" width="100%" id="ProductImg"
           alt="<?= htmlspecialchars($product['name']) ?>">

      <?php if (count($gallery) > 1): ?>
      <div class="small-img-row">
        <?php foreach ($gallery as $i => $img): ?>
        <div class="small-img-col">
          <img src="images/<?= htmlspecialchars($img) ?>" class="small-img<?= $i === 0 ? ' active' : '' ?>"
               alt="<?= htmlspecialchars($product['name']) ?> photo <?= $i + 1 ?>">
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="col-2 details-text">
      <p class="breadcrumb"><a href="index.php">Home</a> / <a href="<?= $catPage ?>"><?= htmlspecialchars(ucfirst($category)) ?></a></p>
      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <div class="details-price"><?= price_html($product) ?></div>

      <form class="order-form" action="order_process.php" method="POST">
        <?php if ($sizes): ?>
        <fieldset class="size-picker">
          <legend><?= htmlspecialchars($sizes['title']) ?></legend>
          <div class="size-options">
            <?php foreach ($sizes['options'] as $i => $opt): ?>
            <label class="size-chip">
              <input type="radio" name="size" value="<?= htmlspecialchars($opt['value']) ?>" <?= $i === 0 ? 'required' : '' ?>>
              <span class="size-label"><?= htmlspecialchars($opt['label']) ?></span>
              <span class="size-note"><?= htmlspecialchars($opt['note']) ?></span>
            </label>
            <?php endforeach; ?>
          </div>
          <?php if (!empty($sizes['guide'])): ?>
          <details class="size-guide">
            <summary><i class="fa fa-ruler"></i> Size guide</summary>
            <p><?= htmlspecialchars($sizes['guide']) ?></p>
          </details>
          <?php endif; ?>
        </fieldset>
        <?php endif; ?>

        <?php if ($dimensions): ?>
        <div class="product-dimensions">
          <h4><i class="fa fa-ruler-combined"></i> Product Size</h4>
          <dl>
            <?php foreach ($dimensions as $label => $value): ?>
            <dt><?= htmlspecialchars($label) ?></dt>
            <dd><?= htmlspecialchars($value) ?></dd>
            <?php endforeach; ?>
          </dl>
        </div>
        <?php endif; ?>

        <label class="qty-label">Quantity
          <input type="number" name="quantity" value="1" min="1" max="20" required>
        </label>

        <!-- The price is looked up again on the server from the product id -->
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

        <div class="order-actions">
          <button type="submit" class="add-cart-btn">Order Now</button>
          <a href="cart_process.php?add=<?= (int)$product['id'] ?>" class="cart-link"><i class="fa fa-shopping-cart"></i> Add to Cart</a>
        </div>
      </form>

      <h3>Product Details</h3>
      <p><?= nl2br(htmlspecialchars($details)) ?></p>
    </div>

  </div>
</div>

<?php if ($related): ?>
<section class="related">
  <h2>You May Also Like</h2>
  <div class="related-grid">
    <?php foreach ($related as $row): ?>
    <a class="related-card<?= product_discount($row) ? ' has-discount' : '' ?>" href="productDetails.php?id=<?= (int)$row['id'] ?>">
      <?= discount_badge($row) ?>
      <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" loading="lazy">
      <div class="related-info">
        <h4><?= htmlspecialchars($row['name']) ?></h4>
        <?= price_html($row) ?>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php endif; ?>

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

<!-- PRODUCT IMAGE SCRIPT -->
<script>
const ProductImg = document.getElementById("ProductImg");
const SmallImg = document.getElementsByClassName("small-img");

for (let i = 0; i < SmallImg.length; i++) {
  SmallImg[i].onclick = function () {
    ProductImg.src = SmallImg[i].src;
    for (const img of SmallImg) img.classList.remove("active");
    SmallImg[i].classList.add("active");
  }
}

// Mobile menu
const menuIcon = document.getElementById("menuIcon");
const navLinks = document.getElementById("navLinks");
if (menuIcon) {
  menuIcon.addEventListener("click", () => {
    navLinks.classList.toggle("active");
    menuIcon.classList.toggle("fa-times");
  });
}
</script>

</body>
</html>
