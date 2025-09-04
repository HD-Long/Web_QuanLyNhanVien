<?php
session_start();

// Kiểm tra nếu Admin chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

echo "<h1>Chào mừng, " . $_SESSION['email'] . "</h1>";
echo "<p>Đây là trang web dành cho user.</p>";
?>

<p><a href="logout.php">Đăng xuất</a></p>
