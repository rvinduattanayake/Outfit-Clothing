<?php
/*
 * "More Deals" on the Offers page: every product the admin has given a discount
 * (Manage Products > Discount %). Included by offers.php.
 */
$deals = $conn->query("SELECT * FROM products WHERE discount > 0 ORDER BY discount DESC, name")->fetch_all(MYSQLI_ASSOC);
?>
<?php if ($deals): ?>
<section class="deals-section" id="deals">
  <h2 class="offers-title">More Deals</h2>
  <div class="deals-grid">
  <?php foreach ($deals as $row): ?>
    <div class="deal-card has-discount" id="deal-<?= (int)$row['id'] ?>">
      <?= discount_badge($row) ?>
      <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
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
<?php endif; ?>
