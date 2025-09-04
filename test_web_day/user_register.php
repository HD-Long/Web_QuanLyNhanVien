<?php
include('db.php');  // Bao gồm kết nối cơ sở dữ liệu

$error_message = ''; // Khởi tạo biến lỗi

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account = $_POST['account'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];

    // Kiểm tra mật khẩu và xác nhận mật khẩu có khớp không
    if ($password !== $confirm_password) {
        $error_message = "Mật khẩu và xác nhận mật khẩu không khớp!";
    } else {
        // Mã hóa mật khẩu
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Kiểm tra email có tồn tại trong cơ sở dữ liệu không
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $error_message = "Email đã tồn tại!";
        } else {
            // Thêm users vào cơ sở dữ liệu
            $sql = "INSERT INTO users ( email, password, last_name, first_name,account)
                    VALUES ( :email, :password, :last_name, :first_name ,:account)";
            $stmt = $conn->prepare($sql);
            
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
            $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
            $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR); 
            $stmt->bindParam(':account', $account, PDO::PARAM_STR);
            $stmt->execute();

            header("Location: user_login.php");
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
    <title>Đăng ký User</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div id="register-container">
        <form method="POST" action="">
            <h2>Đăng ký User</h2>
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <input type="text" name="account" placeholder="Tên tài khoản" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required>
            <input type="text" name="first_name" placeholder="Tên" required>
            <input type="text" name="last_name" placeholder="Họ" required>
            <button type="submit">Đăng ký</button>
            <p><a href="user_login.php">Đã có tài khoản? Đăng nhập</a></p>
        </form>
    </div>
</body>

</html>
