<?php
session_start();
require_once 'db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

//  المنتجات من قاعدة البيانات
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Products</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
    <h3>Choose a product:</h3>

    <div class="product-grid">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="product-card">
          <a href="order.php?id=<?php echo $row['id']; ?>">
            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <h4><?php echo $row['name']; ?></h4>
            <p>$<?php echo $row['price']; ?></p>
          </a>
        </div>
      <?php endwhile; ?>
    </div>

    <p><a href="register.php">Log out</a></p>
  </div>
</body>
</html>
