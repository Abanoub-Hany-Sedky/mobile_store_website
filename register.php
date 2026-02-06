<?php
require_once 'db.php';

// تعريف المتغيرات
$username = $email = $password = $confirm_password = "";
$success = $error = "";

// عند الضغط على زر التسجيل
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // التحقق من تطابق كلمة السر
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // تشفير كلمة السر
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // إدخال البيانات إلى قاعدة البيانات
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $success = "Account created successfully. You can now log in.";
            // إعادة تعيين القيم
            $username = $email = "";
        } else {
            $error = "This email is already registered.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Account</title>
  <link rel="stylesheet" href="css/style.css"> <!-- ربط ملف التنسيق -->
</head>
<body>
  <div class="container">
    <h2>Create an Account</h2>

    <?php if ($success): ?>
      <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
      <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="">
      <label>Username</label>
      <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Confirm Password</label>
      <input type="password" name="confirm_password" required>

      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in</a></p>
  </div>
</body>
</html>
