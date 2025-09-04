<?php
// Bắt đầu session để sử dụng thông báo session trên các trang khác
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Thông tin kết nối cơ sở dữ liệu
$host = 'localhost';
$dbname = 'employee_management'; // Tên database
$username = 'root'; // Tài khoản kết nối database
$password = ''; // Mật khẩu kết nối database

try {
    // Tạo kết nối đến cơ sở dữ liệu bằng PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // Thiết lập chế độ lỗi để PDO hiển thị lỗi nếu xảy ra vấn đề
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Nếu xảy ra lỗi kết nối, hiển thị thông báo lỗi và dừng chương trình
    die("Kết nối cơ sở dữ liệu thất bại: " . htmlspecialchars($e->getMessage()));
}
?>
