<?php
require_once 'db.php'; // ملف الاتصال بقاعدة البيانات

// بيانات الأدمن الجديد
$username = 'admin';   
$email = 'admin@example.com';  
$password_plain = 'Admin12345'; 

// تشفير كلمة السر باستخدام password_hash
$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

// استعلام لإضافة الأدمن في جدول users
$sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password_hashed);

if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
