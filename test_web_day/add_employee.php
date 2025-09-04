<?php 
// Kết nối database
include('db.php');

// Kiểm tra xem form đã được submit hay chưa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $name = $_POST['name'];
    $sex = $_POST['sex'];
    $birthday = $_POST['birthday'];
    $address = $_POST['address'];
    $possition = $_POST['possition'];

    // Xử lý upload ảnh
    $photo = null; // Biến lưu tên file ảnh
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $targetDir = "uploads/"; // Thư mục lưu ảnh
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Tạo thư mục nếu chưa tồn tại
        }
        $fileName = time() . '_' . uniqid() . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION); // Tên file duy nhất
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Kiểm tra định dạng file
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($fileType), $allowedTypes)) {
            // Di chuyển file vào thư mục đích
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFilePath)) {
                $photo = $fileName; // Lưu tên file ảnh
            } else {
                $_SESSION['message'] = 'Không thể upload ảnh. Hãy thử lại!';
            }
        } else {
            $_SESSION['message'] = 'Chỉ chấp nhận các định dạng JPG, JPEG, PNG, GIF!';
        }
    }

    // Thêm dữ liệu vào database
    try {
        $stmt = $conn->prepare("INSERT INTO employee (photo, name, sex, birthday, address, possition) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$photo, $name, $sex, $birthday, $address, $possition]);

        // Lưu thông báo vào session
        $_SESSION['message'] = 'Thêm nhân viên thành công!';
        header("Location: nhanvien.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['message'] = 'Lỗi: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Thêm Nhân Viên</title>
    <style>
        .card-a1 {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            background-color: #fff;
            padding: 20px;
            margin-top: 50px;
        }
        .form-label {
            font-weight: bold;
        }
        body {
            background-color: #f8f9fa;
        }
        h2 {
            color: #343a40;
            font-weight: 700;
        }
        .row {
            display: flex;
            justify-content: space-between;
        }
        .col-md-4 {
            flex: 1;
            margin-right: 10px;
        }
        .col-md-4:last-child {
            margin-right: 0;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.6/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.6/dist/sweetalert2.min.js"></script>
</head>
<body>
<div class="container">
    <div class="card-a1 mx-auto col-md-8">
        <h2 class="mb-4 text-center">Thêm nhân viên</h2>

        <?php
        // Hiển thị thông báo nếu có (dùng SweetAlert)
        if (isset($_SESSION['message'])) {
            echo "<script>
                    Swal.fire({
                        title: 'Thông Báo',
                        text: '{$_SESSION['message']}',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                  </script>";
            unset($_SESSION['message']);
        }
        ?>

        <form action="add_employee.php" method="POST" enctype="multipart/form-data">
            <div class="col-md-12 mb-3">
                <label for="photo" class="form-label">Ảnh</label>
                <input type="file" class="form-control" id="photo" name="photo" accept=".jpg, .jpeg, .png, .gif" required>
            </div>
            
            <!-- Tên, Giới tính và Ngày sinh trên cùng một dòng -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="name" class="form-label">Tên</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Giới tính</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="male" name="sex" value="1" required>
                        <label class="form-check-label" for="male">Nam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="female" name="sex" value="0" required>
                        <label class="form-check-label" for="female">Nữ</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="birthday" class="form-label">Ngày sinh</label>
                    <input type="date" class="form-control" id="birthday" name="birthday" required>
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="address" class="form-label">Địa chỉ</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="col-md-12 mb-3">
                <label for="possition" class="form-label">Chức vụ</label>
                <input type="text" class="form-control" id="possition" name="possition" required>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">Thêm Nhân Viên</button>
                <a href="nhanvien.php" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
