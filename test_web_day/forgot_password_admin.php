<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên Mật Khẩu</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="forgot-box">
            <form method="POST" action="send_admin.php">
                <h2>Quên Mật Khẩu</h2>
                <?php if (isset($_GET['message'])): ?>
                    <div class="message"><?php echo htmlspecialchars($_GET['message']); ?></div>
                <?php endif; ?>
                <div class="textbox">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <button type="submit" class="btn">Gửi mã xác nhận</button>
            </form>
        </div>
    </div>
</body>
</html>
