<?php
/*
 * Special offers on the Offers page: every product the admin has given a discount
 * (Manage Products > Discount %). Included by offers.php.
 */
$deals = $conn->query("SELECT * FROM products WHERE discount > 0 ORDER BY discount DESC, name")->fetch_all(MYSQLI_ASSOC);
?>
<section class="deals-section" id="deals">
  <h2 class="offers-title">Special Offers!!</h2>
  <?php if (!$deals): ?>
  <p style="text-align:center">There are no offers right now. <a href="products.php">Browse all products</a></p>
  <?php endif; ?>
  <div class="deals-grid">
  <?php foreach ($deals as $row): ?>
    <div class="deal-card has-discount" id="deal-<?= (int)$row['id'] ?>">
      <?= discount_badge($row) ?>
      <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"<?= $row['category'] !== 'accessories' ? ' class="face-photo"' : '' ?>>
      <div class="deal-body">
        <span class="deal-category"><?= htmlspecialchars(ucfirst($row['category'])) ?></span>
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p><?= htmlspecialchars($row['description']) ?></p>
        <?= price_html($row) ?>
        <a href="cart_process.php?add=<?= (int)$row['id'] ?>" class="btn">Add to Cart</a>
        <a href="productDetails.php?id=<?= (int)$row['id'] ?>" class="btn deal-view">View</a>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
</section>
