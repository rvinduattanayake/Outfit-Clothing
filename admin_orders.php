<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$result = $conn->query("
  SELECT orders.*, users.first_name
  FROM orders
  JOIN users ON orders.user_id = users.id
  ORDER BY orders.order_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Management</title>

<style>
body {
  font-family: Poppins, sans-serif;
  background:#f4f6f9;
  padding:30px;
}

h2 {
  text-align:center;
  margin-bottom:30px;
}

table {
  width:100%;
  background:#fff;
  border-collapse:collapse;
  border-radius:12px;
  overflow:hidden;
  box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

th {
  background:#6a0dad;
  color:#fff;
  padding:14px;
}

td {
  padding:12px;
  text-align:center;
  border-bottom:1px solid #eee;
}

.delete {
  background:#e53935;
  color:#fff;
  padding:6px 14px;
  border-radius:20px;
  text-decoration:none;
  font-weight:600;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/admin-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>

<body>

<h2>Order Management</h2>

<table>
<tr>
  <th>ID</th>
  <th>User</th>
  <th>Product</th>
  <th>Price</th>
  <th>Qty</th>
  <th>Total</th>
  <th>Date</th>
  <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['first_name'] ?></td>
  <td><?= $row['product_name'] ?></td>
  <td>Rs.<?= $row['price'] ?></td>
  <td><?= $row['quantity'] ?></td>
  <td><strong>Rs.<?= $row['total'] ?></strong></td>
  <td><?= $row['order_date'] ?></td>
  <td>
    <a class="delete" 
       href="delete_order.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Delete this order?')">
       Delete
    </a>
  </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
