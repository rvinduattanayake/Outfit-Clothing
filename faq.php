<?php
$conn = new mysqli("localhost", "root", "", "outfit_clothing");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM faq ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FAQ</title>
<style>
    h2{
  margin-bottom:20px;
  color:#333;
  text-align:center;
  
}
</style>
</head>
<body>

<h2>Frequently Asked Questions</h2>

<?php while($row = $result->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <strong>Q: <?= htmlspecialchars($row['question']) ?></strong><br>
        <em>Asked by <?= htmlspecialchars($row['user_name']) ?> on <?= $row['created_at'] ?></em>
        <?php if(!empty($row['answer'])): ?>
            <p style="margin-top:5px; color:green;">A: <?= htmlspecialchars($row['answer']) ?></p>
        <?php else: ?>
            <p style="margin-top:5px; color:gray;">A: Not answered yet</p>
        <?php endif; ?>
    </div>
<?php endwhile; ?>

<a href="admin_dashboard.html" 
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
