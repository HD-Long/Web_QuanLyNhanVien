<?php
session_start();
include('db.php'); // Kết nối cơ sở dữ liệu

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reset_code = $_POST['reset_code'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Kiểm tra mã xác nhận
    if ($reset_code != $_SESSION['reset_code']) {
        header("Location: reset_admin.php?message=Mã xác nhận không đúng!");
        exit;
    }

    // Kiểm tra mật khẩu và xác nhận mật khẩu có khớp không
    if ($new_password !== $confirm_password) {
        header("Location: reset_admin.php?message=Mật khẩu và xác nhận mật khẩu không khớp!");
        exit;
    }

    // Mã hóa mật khẩu mới
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    $email = $_SESSION['reset_email'];

    // Cập nhật mật khẩu trong cơ sở dữ liệu
    $sql = "UPDATE users SET password = :password WHERE email = :email;
            UPDATE admins SET password = :password WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    
    if ($stmt->execute()) {
        // Xóa mã xác nhận khỏi session
        unset($_SESSION['reset_code']);
        unset($_SESSION['reset_email']);

        header("Location: admin_login.php?message=Đặt lại mật khẩu thành công!");
        exit;
    } else {
        header("Location: reset_admin.php?message=Có lỗi xảy ra, vui lòng thử lại!");
        exit;
    }
}
?>
