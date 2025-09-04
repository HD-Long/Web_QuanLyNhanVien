<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Lại Mật Khẩu</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="reset-box">
            <form method="POST" action="process_reset.php">
                <h2>Đặt Lại Mật Khẩu</h2>
                <?php if (isset($_GET['message'])): ?>
                    <div class="message"><?php echo htmlspecialchars($_GET['message']); ?></div>
                <?php endif; ?>
                <div class="textbox">
                    <input type="text" name="reset_code" placeholder="Mã xác nhận" required>
                </div>
                <div class="textbox">
                    <input type="password" name="new_password" placeholder="Mật khẩu mới" required>
                </div>
                <div class="textbox">
                    <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required>
                </div>
                <button type="submit" class="btn">Đặt lại mật khẩu</button>
            </form>
        </div>
    </div>
</body>
</html>
