<?php
session_start();
require_once 'db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// التحقق من وجود id المنتج
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = (int) $_GET['id'];
$user_id = $_SESSION["user_id"];
$success = "";
$error = "";

//  بيانات المنتج
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    $error = "Product not found.";
} else {
    $product = $result->fetch_assoc();
}

// تنفيذ الطلب
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, order_date) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $user_id, $product_id);

    if ($stmt->execute()) {
        $success = "Order placed successfully!";
    } else {
        $error = "Failed to place the order.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Product</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <?php if ($error): ?>
      <p class="error"><?php echo $error; ?></p>
    <?php elseif ($success): ?>
      <p class="success"><?php echo $success; ?></p>
      <p><a href="products.php">Back to Products</a></p>
    <?php else: ?>
      <h2>Order Confirmation</h2>
      <div class="product-card">
        <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
        <h4><?php echo $product['name']; ?></h4>
        <p>Price: $<?php echo $product['price']; ?></p>
      </div>

      <form method="post" action="">
        <label>Choose Payment Method:</label>
        <select name="payment_method" required>
          <option value="Credit Card">Credit Card</option>
          <option value="PayPal">PayPal</option>
          <option value="Cash on Delivery">Cash on Delivery</option>
        </select>

        <button type="submit">Confirm Order</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
