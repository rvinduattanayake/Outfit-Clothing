<?php 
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

<input type="number" step="0.01" name="price" placeholder="Price" required
       value="<?= $product['price'] ?? '' ?>">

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
  <td>Rs.<?= $row['price'] ?></td>
  <td><?= ucfirst($row['category']) ?></td>
  <td><img src="../images/<?= $row['image'] ?>" width="70"></td>
  <td>
    <a class="action-link edit" href="product_crud.php?id=<?= $row['id'] ?>">Edit</a>
    <a class="action-link delete" href="product_process.php?delete=<?= $row['id'] ?>"
       onclick="return confirm('Are you sure you want to DELETE this product?');">
       Delete
    </a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<a href="admin_dashboard.html" class="back-btn">← Back to Dashboard</a>

<script>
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

