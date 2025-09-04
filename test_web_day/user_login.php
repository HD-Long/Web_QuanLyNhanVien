<?php
session_start();
include('db.php'); // Bao gồm kết nối cơ sở dữ liệu

$error_message = ''; // Khởi tạo biến lỗi

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Truy vấn cơ sở dữ liệu để kiểm tra thông tin người dùng
    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Kiểm tra xem người dùng có tồn tại hay không
    if ($user) {
        // Kiểm tra mật khẩu
        if (password_verify($password, $user['password'])) {
            // Mật khẩu đúng, tạo session để xác thực người dùng
            $_SESSION['user_id'] = $user['id']; // Giả sử bạn có cột `id` trong bảng `users`
            $_SESSION['email'] = $user['email'];
            
            // Chuyển hướng tới trang dashboard hoặc trang mà người dùng sẽ được chuyển tới sau khi đăng nhập thành công
            header("Location: nhanvien.php");
            exit;
        } else {
            $error_message = "Mật khẩu không chính xác.";
        }
    } else {
        $error_message = "Email không tồn tại.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập User</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(120deg, #2980b9, #8e44ad);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            transition: background 0.5s;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
        }

        .login-box {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
            text-align: center;
            animation: slideIn 0.8s ease;
        }

        h2 {
            margin-bottom: 30px;
            color: #333;
        }

        .textbox {
            position: relative;
            margin-bottom: 30px;
        }

        .textbox input {
            width: 100%;
            padding: 10px;
            background: #f1f1f1;
            border: none;
            outline: none;
            color: #333;
            font-size: 18px;
            border-radius: 5px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #2980b9;
            border: none;
            outline: none;
            color: #fff;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #21618c;
        }

        .error-message {
            color: #e74c3c;
            margin-bottom: 20px;
        }

        a {
            color: #2980b9;
            text-decoration: none;
            transition: color 0.3s;
        }

        a:hover {
            color: #21618c;
        }

        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideOut {
            0% {
                opacity: 1;
                transform: translateY(0);
            }
            100% {
                opacity: 0;
                transform: translateY(-20px);
            }
        }

        .slide-out {
            animation: slideOut 0.8s forwards;
        }
    </style>
</head>
<body>
    <div class="container">
        <div id="login-container" class="login-box slide-in">
            <form method="POST" action="">
                <h2>Đăng nhập User</h2>
                <?php if ($error_message): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <div class="textbox">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="textbox">
                    <input type="password" name="password" placeholder="Mật khẩu" required>
                </div>
                <button type="submit" class="btn">Đăng nhập</button>
                <button type="button" class="btn" id="switchToAdmin">Đăng nhập khi là Admin</button>
                <button class="btn" onclick="location.href='forgot_password_user.php'">Quên Mật Khẩu</button>

                <p><a href="user_register.php">Đăng ký User</a></p>
            </form>
        </div>
    </div>

    <script>
        // Chuyển sang giao diện Admin với hiệu ứng trượt từ trên xuống
        document.getElementById('switchToAdmin').addEventListener('click', () => {
            const container = document.getElementById('login-container');
            container.classList.add('slide-out'); // Thêm hiệu ứng ra ngoài
            setTimeout(() => {
                window.location.href = 'admin_login.php'; // Chuyển sang trang Admin
            }, 800); // Đợi hiệu ứng chạy xong (800ms)
        });
    </script>
</body>
</html>
