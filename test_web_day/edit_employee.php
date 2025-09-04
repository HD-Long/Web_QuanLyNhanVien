<?php 
include('db.php');

// Kiểm tra nếu có ID nhân viên
if (!isset($_GET['id'])) {
    die("Không tìm thấy nhân viên.");
}

$employeeId = $_GET['id'];
$employee = null;

// Lấy thông tin nhân viên từ cơ sở dữ liệu
$stmt = $conn->prepare("SELECT * FROM employee WHERE id = ?");
$stmt->execute([$employeeId]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

// Kiểm tra xem có dữ liệu nhân viên không
if (!$employee) {
    die("Không tìm thấy nhân viên với ID này.");
}

// Kiểm tra xem form đã được submit chưa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $name = $_POST['name'];
    $sex = $_POST['sex'];
    $birthday = $_POST['birthday'];
    $address = $_POST['address'];
    $possition = $_POST['possition'];

    // Xử lý ảnh nếu có
    $photo = $employee['photo']; // Giữ ảnh cũ mặc định
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        // Nếu có ảnh mới, lưu ảnh mới
        $photo = 'images/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    // Cập nhật thông tin nhân viên
    $stmt = $conn->prepare("UPDATE employee SET name = ?, sex = ?, birthday = ?, address = ?, possition = ?, photo = ? WHERE id = ?");
    $stmt->execute([$name, $sex, $birthday, $address, $possition, $photo, $employeeId]);

    // Lưu thông báo vào session và chuyển hướng về trang nhanvien.php
    $_SESSION['message'] = 'Cập nhật thông tin nhân viên thành công!';
    header("Location: nhanvien.php");  // Chuyển hướng về trang danh sách nhân viên
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Thêm SweetAlert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.6/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.6/dist/sweetalert2.min.js"></script>
    <title>Sửa Nhân Viên</title>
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
            background-color: #FFCC99;
        }
        h2 {
            color: #343a40;
            font-weight: 700;
        }
        .image-center {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 200px; /* Kích thước ảnh có thể thay đổi */
            height: 150px; /* Kích thước ảnh có thể thay đổi */
        }

    </style>
</head>
<body>
<div class="container">
    <div class="card-a1 mx-auto col-md-8">
        <h2 class="mb-4 text-center">Sửa thông tin nhân viên</h2>

            <form action="edit_employee.php?id=<?= $employee['id'] ?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                 <!-- Thêm trường sửa ảnh -->
                <div class="col-md-12 text-center">
                    <label for="photo" class="form-label">Ảnh</label><br>
                    <?php if ($employee['photo']): ?>
                        <img src="<?= $employee['photo'] ?>" alt="Ảnh nhân viên" class="image-center"><br>
                        <small>Ảnh hiện tại</small><br>
                    <?php endif; ?>
                <input type="file" class="form-control" id="photo" name="photo" accept=".jpg, .jpeg, .png, .gif">
            </div>
                <!-- Trường Tên -->
                <div class="col-md-4">
                    <label for="name" class="form-label">Tên</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($employee['name']) ?>" required>
                </div>
                
                <!-- Trường Giới tính -->
                <div class="col-md-4">
                    <label class="form-label">Giới tính</label><br>
                    <input type="radio" id="male" name="sex" value="1" <?= $employee['sex'] == 1 ? 'checked' : '' ?> required> Nam
                    <input type="radio" id="female" name="sex" value="0" <?= $employee['sex'] == 0 ? 'checked' : '' ?> required> Nữ
                </div>

                <!-- Trường Ngày sinh -->
                <div class="col-md-4">
                    <label for="birthday" class="form-label">Ngày sinh</label>
                    <input type="date" class="form-control" id="birthday" name="birthday" value="<?= htmlspecialchars($employee['birthday']) ?>" required>
                </div>
            </div>

            <div class="col-md-12">
                <label for="address" class="form-label">Địa chỉ</label>
                <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($employee['address']) ?>" required>
            </div>
            <div class="col-md-12">
                <label for="possition" class="form-label">Chức vụ</label>
                <input type="text" class="form-control" id="possition" name="possition" value="<?= htmlspecialchars($employee['possition']) ?>" required>
            </div>

           

            <button type="submit" class="btn btn-primary mt-3">Cập nhật Nhân Viên</button>
        </form>


    </div>
</div>
</body>
</html>
