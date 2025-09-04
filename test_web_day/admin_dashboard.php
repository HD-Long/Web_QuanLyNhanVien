<?php
session_start();

// Kiểm tra nếu Admin chưa đăng nhập
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

echo "<h1>Chào mừng, " . $_SESSION['email'] . "</h1>";
echo "<p>Đây là trang quản trị dành cho Admin.</p>";
?>

<p><a href="logout.php">Đăng xuất</a></p>
