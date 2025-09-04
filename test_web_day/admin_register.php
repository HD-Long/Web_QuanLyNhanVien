<?php
session_start();
include('db.php'); // Bao gồm kết nối cơ sở dữ liệu

$error_message = ''; // Khởi tạo biến lỗi

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account = trim($_POST['account']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);

    // Kiểm tra mật khẩu và xác nhận mật khẩu có khớp không
    if ($password !== $confirm_password) {
        $error_message = "Mật khẩu và xác nhận mật khẩu không khớp!";
    } else {
        // Kiểm tra email có tồn tại trong cơ sở dữ liệu không
        $sql = "SELECT * FROM admins WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $error_message = "Email đã tồn tại!";
        } else {
            // Thêm Admin vào cơ sở dữ liệu (Lưu mật khẩu trực tiếp)
            $sql = "INSERT INTO admins (account, email, password, first_name, last_name)
                    VALUES (:account, :email, :password, :first_name, :last_name)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':account', $account, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR); // Lưu mật khẩu trực tiếp
            $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
            $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
            $stmt->execute();
            header("Location: admin_login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="register-container">
        <form method="POST" action="">
            <h2>Đăng ký Admin</h2>
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            <input type="text" name="account" placeholder="Tên tài khoản" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required>
            <input type="text" name="first_name" placeholder="Tên" required>
            <input type="text" name="last_name" placeholder="Họ" required>
            <button type="submit">Đăng ký</button>
            <p><a href="admin_login.php">Đã có tài khoản? Đăng nhập</a></p>
        </form>
    </div>
</body>
</html>
