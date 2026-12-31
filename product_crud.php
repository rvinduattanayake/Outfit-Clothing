<?php 
require 'admin_auth.php';
include 'db.php'; 
$product = null;

if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $result = $conn->query("SELECT * FROM products WHERE id = $id");
  $product = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Management</title>

<style>
body{
  font-family:'Poppins',sans-serif;
  background:#f4f6f9;
  margin:0;
  padding:30px;
}

h2{
  margin-bottom:20px;
  color:#333;
  text-align:center;
  
}

/* ===== FORM CARD ===== */
.form-card{
  background:#fff;
  padding:25px;
  border-radius:14px;
  box-shadow:0 8px 20px rgba(0,0,0,0.08);
  margin-bottom:35px;
}

.form-card input,
.form-card textarea,
.form-card select{
  width:100%;
  padding:12px;
  margin:8px 0;
  border:1px solid #ccc;
  border-radius:8px;
  font-size:14px;
}

.form-card textarea{
  resize:none;
  height:90px;
}

.form-card button{
  background:#6a0dad;
  color:#fff;
  padding:12px;
  width:100%;
  border:none;
  border-radius:25px;
  font-size:15px;
  font-weight:600;
  cursor:pointer;
  transition:0.3s;
  margin-top:10px;
}

.form-card button:hover{
  background:#5a0bb5;
  transform:translateY(-2px);
}

/* ===== DISCOUNT ===== */
.field-label{
  display:block;
  margin-top:10px;
  font-size:13px;
  font-weight:600;
  color:#444;
}

.field-label .hint{
  font-weight:400;
  color:#888;
}

.price-preview{
  margin:6px 0 4px;
  padding:10px 14px;
  border-radius:8px;
  background:#f3ecfb;
  color:#333;
  font-size:14px;
  min-height:20px;
}

.price-preview:empty{
  display:none;
}

.discount-pill{
  display:inline-block;
  background:#e53935;
  color:#fff;
  padding:2px 10px;
  border-radius:20px;
  font-size:12px;
  font-weight:600;
}

/* ===== TABLE ===== */
table{
  width:100%;
  border-collapse:collapse;
  background:#fff;
  border-radius:12px;
  overflow:hidden;
  box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

th{
  background:#6a0dad;
  color:#fff;
  padding:14px;
  font-size:14px;
}

td{
  padding:12px;
  border-bottom:1px solid #eee;
  font-size:14px;
}

tr:hover{
  background:#f9f9f9;
}

img{
  border-radius:8px;
}

/* ===== ACTION LINKS ===== */
.action-link{
  display:inline-block;
  padding:6px 12px;
  border-radius:20px;
  text-decoration:none;
  font-size:13px;
  font-weight:600;
  margin:2px;
}

.edit{
  background:#2196f3;
  color:#fff;
}

.delete{
  background:#e53935;
  color:#fff;
  border:none;
  font-family:inherit;
  cursor:pointer;
}

.action-link:hover{
  opacity:0.85;
}

/* ===== BACK BUTTON ===== */
.back-btn{
  display:inline-block;
  margin-top:20px;
  padding:12px 25px;
  background:#444;
  color:#fff;
  border-radius:25px;
  text-decoration:none;
  font-weight:600;
  transition:0.3s;
}

.back-btn:hover{
  background:#000;
  transform:translateY(-2px);
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/admin-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>

<body>

<h2>Manage Products</h2>

<!-- FORM -->
<div class="form-card">
<form action="product_process.php" method="POST" enctype="multipart/form-data"
      onsubmit="return confirmProductAction();">

<input type="hidden" name="id" value="<?= $product['id'] ?? '' ?>">

<input type="text" name="name" placeholder="Product Name" required
       value="<?= $product['name'] ?? '' ?>">

<textarea name="description" placeholder="Description" required><?= $product['description'] ?? '' ?></textarea>

<label class="field-label" for="price">Original Price (Rs.)</label>
<input type="number" step="0.01" min="0" id="price" name="price" placeholder="Price" required
       value="<?= $product['price'] ?? '' ?>">

<label class="field-label" for="discount">Discount (%) <span class="hint">0 = no discount, up to <?= MAX_DISCOUNT ?>%. Discounted products also appear on the Offers page.</span></label>
<input type="number" step="1" min="0" max="<?= MAX_DISCOUNT ?>" id="discount" name="discount" placeholder="Discount %"
       value="<?= (int)($product['discount'] ?? 0) ?>">

<div class="price-preview" id="pricePreview" aria-live="polite"></div>

<select name="category" required>
  <option value="">Select Category</option>
  <option value="men" <?= ($product['category'] ?? '')=='men'?'selected':'' ?>>Men</option>
  <option value="women" <?= ($product['category'] ?? '')=='women'?'selected':'' ?>>Women</option>
  <option value="kids" <?= ($product['category'] ?? '')=='kids'?'selected':'' ?>>Kids</option>
  <option value="accessories" <?= ($product['category'] ?? '')=='accessories'?'selected':'' ?>>Accessories</option>
</select>

<input type="file" name="image" <?= empty($product) ? 'required' : '' ?>>

<button type="submit" name="<?= !empty($product) ? 'update' : 'add' ?>" value="1">
<?= !empty($product) ? 'Update Product' : 'Add Product' ?>
</button>

</form>
</div>

<!-- TABLE -->
<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Description</th>
  <th>Price</th>
  <th>Discount</th>
  <th>Final Price</th>
  <th>Category</th>
  <th>Image</th>
  <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()):
?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['description'] ?></td>
  <td>Rs.<?= number_format($row['price'], 2) ?></td>
  <td><?= product_discount($row) ? '<span class="discount-pill">' . product_discount($row) . '% OFF</span>' : '&mdash;' ?></td>
  <td><strong>Rs.<?= number_format(final_price($row), 2) ?></strong></td>
  <td><?= ucfirst($row['category']) ?></td>
  <td><img src="images/<?= htmlspecialchars($row['image']) ?>" width="70"></td>
  <td>
    <a class="action-link edit" href="product_crud.php?id=<?= $row['id'] ?>">Edit</a>
    <form method="POST" action="product_process.php" style="display:inline"
          onsubmit="return confirm('Are you sure you want to DELETE this product?');">
      <?= csrf_field() ?>
      <button type="submit" name="delete" value="<?= (int)$row['id'] ?>" class="action-link delete">Delete</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>

<a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

<script>
// Live preview of the discounted price
(function () {
  const price = document.getElementById('price');
  const discount = document.getElementById('discount');
  const preview = document.getElementById('pricePreview');
  const MAX = <?= MAX_DISCOUNT ?>;
  const fmt = n => 'Rs. ' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  function update() {
    const p = parseFloat(price.value);
    let d = Math.round(parseFloat(discount.value) || 0);
    d = Math.max(0, Math.min(MAX, d));
    if (!p || p <= 0) { preview.innerHTML = ''; return; }
    if (d === 0) {
      preview.innerHTML = 'Selling price: <strong>' + fmt(p) + '</strong> (no discount)';
      return;
    }
    const newPrice = Math.round(p * (100 - d)) / 100;
    preview.innerHTML = 'New price: <s>' + fmt(p) + '</s> &rarr; <strong>' + fmt(newPrice) + '</strong>'
      + ' <span class="discount-pill">' + d + '% OFF</span>'
      + ' &nbsp;(customer saves ' + fmt(p - newPrice) + ')';
  }
  price.addEventListener('input', update);
  discount.addEventListener('input', update);
  update();
})();

function confirmProductAction(){
  const isUpdate = new URLSearchParams(window.location.search).has('id');
  return confirm(isUpdate ? 
    "Are you sure you want to UPDATE this product?" :
    "Are you sure you want to ADD this product?"
  );
}
</script>

</body>
</html>

