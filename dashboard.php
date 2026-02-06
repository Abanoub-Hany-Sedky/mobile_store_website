<?php
session_start();
require_once 'db.php';

// التحقق من تسجيل الدخول وصلاحيات الأدمن
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="container">
    <h2>Welcome to Admin Dashboard, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>

    <ul>
      <li><a href="products.php">View Products</a></li>
      <li><a href="orders_list.php">View All Orders</a></li>
      <!-- ممكن نضيف روابط إدارة المنتجات أو مستخدمين بعدين -->
    </ul>

    <p><a href="register.php">Log out</a></p>
  </div>
</body>
</html>
