<?php
require 'admin_auth.php';
include 'db.php';

/* DELETE USER */
if (isset($_POST['delete'])) {
  require_csrf();
  $id = (int)$_POST['delete'];
  $conn->query("DELETE FROM users WHERE id = $id");

  header("Location: user_display.php");
  exit;
}

$result = $conn->query("
  SELECT id, first_name, last_name, gender, age, email
  FROM users
  ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registered Users</title>

<style>
body {
  font-family: Arial, sans-serif;
  padding: 40px;
  background: #f4f4f4;
}

h2 {
  text-align: center;
  margin-bottom: 30px;
}

table {
  width: 80%;
  margin: auto;
  border-collapse: collapse;
  background: #fff;
}

th, td {
  padding: 14px;
  border: 1px solid #ddd;
  text-align: center;
}

th {
  background: #333;
  color: #fff;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/admin-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>

<body>

<h2>Registered Users</h2>

<table>
<tr>
  <th>First Name</th>
  <th>Last Name</th>
  <th>Gender</th>
  <th>Age</th>
  <th>Email</th>
  <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['first_name'] ?></td>
  <td><?= $row['last_name'] ?></td>
  <td><?= $row['gender'] ?></td>
  <td><?= $row['age'] ?></td>
  <td><?= $row['email'] ?></td>
  <td>
    <form method="POST" action="user_display.php" onsubmit="return confirm('Are you sure you want to delete this user?')">
    <?= csrf_field() ?>
    <button type="submit" name="delete" value="<?= (int)$row['id'] ?>"
   style="
     display: inline-block;
     padding: 8px 14px;
     background: #dc3545;
     color: #fff;
     font-size: 14px;
     font-weight: 600;
     border: none;
     cursor: pointer;
     border-radius: 6px;
     transition: all 0.3s ease;
     box-shadow: 0 3px 6px rgba(0,0,0,0.15);
   "
   onmouseover="this.style.background='#c82333'; this.style.transform='scale(1.05)';"
   onmouseout="this.style.background='#dc3545'; this.style.transform='scale(1)';"
>
   Remove
</button>
    </form>

  </td>
</tr>
<?php endwhile; ?>

</table>

<a href="admin_dashboard.php" 
   style="
       display: inline-block;
       padding: 12px 25px;
       background: #6a0dad;       /* Purple color */
       color: #fff;
       font-weight: 600;
       text-decoration: none;
       border-radius: 25px;       /* Rounded edges */
       box-shadow: 0 4px 6px rgba(0,0,0,0.2);
       transition: all 0.3s ease;
       margin-top: 15px;
       text-align: center;
   "
   onmouseover="this.style.background='#5a0bb5'; this.style.transform='translateY(-2px)';"
   onmouseout="this.style.background='#6a0dad'; this.style.transform='translateY(0)';"
>
   ← Back
</a>


</body>
</html>

