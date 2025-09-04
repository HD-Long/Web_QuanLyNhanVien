<?php
include('db.php'); // Kết nối cơ sở dữ liệu

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    // Kiểm tra email trong cơ sở dữ liệu
    $sql = "SELECT * FROM users WHERE email = :email UNION SELECT * FROM admins WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Tạo mã xác nhận
        $reset_code = rand(100000, 999999);

        // Gửi email mã xác nhận
        mail($email, "Mã Xác Nhận Đặt Lại Mật Khẩu", "Mã xác nhận của bạn là: $reset_code");

        // Lưu mã vào session
        session_start();
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $reset_code;

        header("Location: reset_password.php");
        exit;
    } else {
        header("Location: forgot_password.php?message=Email không tồn tại! Vui lòng đăng ký.");
        exit;
    }
}
?>
