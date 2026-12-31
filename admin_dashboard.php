<?php require 'admin_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Outfit Clothing</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

body{
  display:flex;
  background:#f4f6f9;
}

/* ===== SIDEBAR ===== */
.sidebar{
  width:260px;
  background:linear-gradient(180deg,#2c2c2c,#1f1f1f);
  color:#fff;
  height:100vh;
  padding:25px 20px;
  position:fixed;
  display:flex;
  flex-direction:column;
  overflow-y:auto;
}

.sidebar h2{
  text-align:center;
  margin-bottom:40px;
  font-size:26px;
  letter-spacing:1px;
}

.sidebar ul{
  list-style:none;
}

.sidebar ul li{
  margin:14px 0;
}

.sidebar ul li a{
  color:#ddd;
  text-decoration:none;
  padding:12px 15px;
  display:flex;
  align-items:center;
  border-radius:8px;
  transition:all 0.3s ease;
  font-size:15px;
}

.sidebar ul li a:hover,
.sidebar ul li a.active{
  background:#6a0dad;
  color:#fff;
  padding-left:20px;
}

/* Pinned to the bottom of the sidebar */
.view-store{
  margin-top:auto;
  flex-shrink:0;
  padding:12px 15px;
  background:#6a0dad;
  color:#fff;
  text-align:center;
  text-decoration:none;
  font-size:15px;
  font-weight:600;
  border-radius:8px;
  transition:all 0.3s ease;
}

.view-store:hover{
  background:#5a0bb5;
}

.view-store i{
  margin-right:8px;
}

/* ===== MAIN CONTENT ===== */
.main-content{
  margin-left:260px;
  padding:30px;
  width:calc(100% - 260px);
}

/* ===== HEADER ===== */
header{
  background:#fff;
  padding:20px 25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-radius:12px;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

header h1{
  font-size:26px;
  color:#333;
}

.admin-info{
  font-size:14px;
  color:#555;
}

/* ===== CARDS ===== */
.card-container{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
  gap:25px;
  margin-top:35px;
}

.card{
  background:#fff;
  padding:30px 20px;
  border-radius:16px;
  box-shadow:0 8px 20px rgba(0,0,0,0.08);
  text-align:center;
  transition:all 0.3s ease;
  cursor:pointer;
}

.card:hover{
  transform:translateY(-6px);
  box-shadow:0 12px 25px rgba(0,0,0,0.12);
}

a.card{
  display:block;
  text-decoration:none;
  color:inherit;
}

.card h3 i{
  margin-right:6px;
}

.card h3{
  font-size:20px;
  margin-bottom:10px;
  color:#6a0dad;
}

.card p{
  font-size:14px;
  color:#666;
  line-height:1.6;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/admin-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h2>Admin Panel</h2>
  <ul>
    <li><a href="#" class="active">Dashboard</a></li>
    <li><a href="user_display.php">User Management</a></li>
    <li><a href="product_crud.php">Product Management</a></li>
    <li><a href="admin_orders.php">Order Management</a></li>
    <li><a href="faq.php">FAQ Management</a></li>
    <li><a href="admin_messages.php">Customer Messages</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
  <a href="index.php" class="view-store"><i class="fa fa-store"></i>View Store</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
  <header>
    <h1>Dashboard Overview</h1>
    <div class="admin-info" data-theme-toggle-host>Logged in as: <strong>Admin</strong></div>
  </header>

  <div class="card-container">
    <a class="card" href="user_display.php">
      <h3><i class="fa fa-users"></i>User Management</h3>
      <p>Manage admins, registered users, and customers efficiently.</p>
    </a>

    <a class="card" href="product_crud.php">
      <h3><i class="fa fa-shirt"></i>Product Management</h3>
      <p>Add, update, and organize clothing products & categories.</p>
    </a>

    <a class="card" href="admin_orders.php">
      <h3><i class="fa fa-box"></i>Order Management</h3>
      <p>View orders, track status, and manage deliveries.</p>
    </a>

    <a class="card" href="faq.php">
      <h3><i class="fa fa-circle-question"></i>FAQ Management</h3>
      <p>Review and publish customer questions & answers.</p>
    </a>

    <a class="card" href="admin_messages.php">
      <h3><i class="fa fa-envelope"></i>Customer Messages</h3>
      <p>Read messages sent from the Contact Us page and reply to customers.</p>
    </a>
  </div>
</div>

</body>
</html>

