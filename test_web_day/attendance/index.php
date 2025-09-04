<?php
    include 'C:\xampp\htdocs\quan-ly-nhan-vien-master\db.php';

    // Lấy danh sách nhân viên
    $employees = $conn->query("SELECT * FROM employee")->fetchAll(PDO::FETCH_ASSOC);
    $today = date('Y-m-d');

    // Truy vấn để lấy danh sách các nhân viên đã chấm công trong ngày hôm nay
    $attendedEmployees = $conn->query("SELECT employee_id FROM attendance WHERE DATE(date) = '$today'")->fetchAll(PDO::FETCH_ASSOC);

    // Lưu ID các nhân viên đã chấm công hôm nay vào mảng
    $attendedEmployeeIds = array_column($attendedEmployees, 'employee_id');

    // Tính số lượng nhân viên đã chấm công
    $attendedCount = count($attendedEmployeeIds);
    $totalEmployees = count($employees); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.9/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.9/dist/sweetalert2.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <title>Quản lý nhân viên và chấm công</title>
    <?php include('C:\xampp\htdocs\quan-ly-nhan-vien-master\navbar.php'); ?>
    <style>
       body { 
            background-color: #758694;
            font-family: 'Open Sans', sans-serif;
        }

        .card img { 
            border-radius: 8px; 
            height: 150px; 
            width: 100px; 
            object-fit: cover; 
            margin: 0 auto; 
            display: block; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
        }

        .main-container {
            max-width: 1200px;
            margin: 30px auto;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            background-color:#FFFFFF;
            padding: 20px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease, margin-top 0.3s ease, margin-bottom 0.3s ease;
            margin-top: 10px;
            margin-bottom: 10px;
            background-color: #FFEAC5;
        }

        .card:hover {
            cursor: pointer;
            transform: scale(1.05); /* Phóng to card khi hover */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Hiệu ứng đổ bóng khi hover */
        }

        /* Dấu tích khi đã chấm công */
        .checkmark {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #161D6F;
            color: white;
            font-size: 20px;
            padding: 5px;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

    </style>
</head>
<body>

    <!-- Hiển thị thông báo từ session -->
<?php if (isset($_SESSION['message'])): ?>
    <script>
        // Sử dụng SweetAlert để hiển thị thông báo
        Swal.fire({
            icon: 'success', // 'success' có thể thay bằng 'error' nếu muốn thông báo lỗi
            title: 'Thông báo',
            text: '<?= $_SESSION['message']; ?>',
            confirmButtonText: 'Đóng'
        });
    </script>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="container">
    <!-- Khung chính -->
    <div class="main-container">
        <h1 class="text-center mb-4" style="color:#1E2A5E; font-weight: bold;">Danh sách chấm công nhân viên</h1>
        <div class="d-flex justify-content-between">
            <!-- Hiển thị ngày giờ hiện tại, bên phải -->
            <h5 style="color: #330000;">
                <?php echo 'Thứ ' . date('N') . ', ' . date('d-m-Y'); ?>
            </h5>

            <!-- Hiển thị số lượng nhân viên đã chấm công trong ngày hôm nay, bên trái -->
            <h5 style="color: #330000;">
                Đã chấm công hôm nay: <?= $attendedCount ?> / <?= $totalEmployees ?> nhân viên
            </h5>
        </div>

        <!-- Danh sách nhân viên -->
        <div class="row" id="employeeList">
            <?php foreach ($employees as $employee): ?>
                <div class="col-md-4 mb-3">
                    <div class="card" data-employee-id="<?= htmlspecialchars($employee['id']) ?>" data-employee-name="<?= htmlspecialchars($employee['name']) ?>">
                        <!-- Dấu tích nếu đã chấm công -->
                        <?php if (in_array($employee['id'], $attendedEmployeeIds)): ?>
                            <div class="checkmark">✔</div>
                        <?php endif; ?>

                        <!-- Nội dung trong card -->
                        <div class="card-body text-center">
                            <?php if (!empty($employee['photo'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($employee['photo']); ?>" alt="Ảnh nhân viên" style="width: 50%; height: 200px; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <span>Chưa có ảnh</span>
                            <?php endif; ?>

                            <!-- Thông tin nhân viên -->
                            <div style="margin-top: 10px;"> 
                                <h4 class="card-title" style="margin-bottom: 5px;"><?= htmlspecialchars($employee['name']) ?></h4>
                                <p class="card-text text-muted" style="margin-bottom: 5px; font-size: 1rem;">ID nhân viên: <?= htmlspecialchars($employee['id']) ?></p>
                                <p class="card-text" style="margin-bottom: 5px; font-size: 1rem;">Chức vụ: <?= htmlspecialchars($employee['possition']) ?></p>
                            </div>

                            <!-- Các nút -->
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAttendanceModal" onclick="prepareAddAttendance('<?= $employee['id'] ?>')">
                                    Thêm chấm công
                                </button>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailsModal" onclick="loadEmployeeDetails(this)">
                                    Chi tiết
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal thêm chấm công -->
<div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-labelledby="addAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAttendanceModalLabel">Thêm chấm công</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="add_attendance.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="employee_id" class="form-label">ID nhân viên</label>
                        <input type="text" class="form-control" name="employee_id" id="employee_id" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Ngày</label>
                        <input type="text" class="form-control" name="date" id="date" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái</label>
                        <select class="form-control" name="status" required>
                            <option value="Normal">Bình thường</option>
                            <option value="Late">Muộn</option>
                            <option value="Leave">Nghỉ</option>
                            <option value="Holiday">Ngày lễ</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="check_in" class="form-label">Giờ vào</label>
                        <input type="time" class="form-control" name="check_in" id="check_in">
                    </div>
                    <div class="mb-3">
                        <label for="check_out" class="form-label">Giờ ra</label>
                        <input type="time" class="form-control" name="check_out" id="check_out">
                    </div>
                    <div class="mb-3">
                        <label for="break_hours" class="form-label">Giờ nghỉ</label>
                        <input type="number" class="form-control" name="break_hours" id="break_hours" step="0.5" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="note" id="note" rows="3" placeholder="Nhập ghi chú"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Lưu chấm công</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal hiển thị chi tiết nhân viên -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h2 class="modal-title" id="detailsModalLabel">Chi tiết chấm công</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h3 id="employeeName"></h3>
                
                <!-- Chọn tháng để xem chấm công -->
                <label for="monthSelect">Chọn tháng:</label>
                <select id="monthSelect" class="form-select mb-3">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= "Tháng $m" ?></option>
                    <?php endfor; ?>
                </select>
                
                <div id="attendanceTable">
                    <p>Chọn tháng để xem dữ liệu chấm công.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal sửa chấm công -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAttendanceModalLabel">Sửa thông tin chấm công</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="edit_attendance.php">
                <div class="modal-body">
                    <input type="hidden" name="attendance_id" id="attendanceId">
                    <div class="mb-3">
                        <label for="attendanceDate" class="form-label">Ngày</label>
                        <input type="text" class="form-control" name="date" id="attendanceDate" readonly>  <!-- Không cho sửa -->
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái</label>
                        <select class="form-control" name="status" id="status" required>
                            <option value="Normal">Bình thường</option>
                            <option value="Late">Muộn</option>
                            <option value="Leave">Nghỉ</option>
                            <option value="Holiday">Ngày lễ</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="check_in" class="form-label">Giờ vào</label>
                        <input type="time" class="form-control" name="check_in" id="check_in">
                    </div>
                    <div class="mb-3">
                        <label for="check_out" class="form-label">Giờ ra</label>
                        <input type="time" class="form-control" name="check_out" id="check_out">
                    </div>
                    <div class="mb-3">
                        <label for="break_hours" class="form-label">Giờ nghỉ</label>
                        <input type="number" class="form-control" name="break_hours" id="break_hours" step="0.5" min="0" >
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="note" id="note" rows="3" placeholder="Nhập lý do nếu nghỉ phép hoặc nghỉ lễ"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Hàm chuẩn bị thông tin khi mở modal
    function prepareAddAttendance(employeeId) {
        // Gán ID nhân viên vào input
        document.getElementById('employee_id').value = employeeId;

        // Lấy ngày hiện tại (định dạng yyyy-mm-dd)
        const today = new Date();
        const formattedDate = today.toISOString().split('T')[0];

        // Gán ngày vào input
        document.getElementById('date').value = formattedDate;

        // Mở modal (nếu chưa được kích hoạt tự động)
        const addAttendanceModal = new bootstrap.Modal(document.getElementById('addAttendanceModal'));
        addAttendanceModal.show();
}

    // JavaScript để mở modal chi tiết nhân viên
    function loadEmployeeDetails(button) {
        // Lấy thẻ card chứa thông tin nhân viên
        var card = button.closest('.card');
        
        // Lấy thông tin nhân viên từ các thuộc tính data-* trong thẻ card
        var employeeId = card.getAttribute('data-employee-id');
        var employeeName = card.getAttribute('data-employee-name');
        
        // Cập nhật tên nhân viên trong modal
        document.getElementById('employeeName').innerText = employeeName;

        // Gửi yêu cầu Ajax để lấy bảng chấm công của nhân viên theo tháng
        document.getElementById('monthSelect').addEventListener('change', function() {
            var month = this.value; // Tháng người dùng chọn
            var year = new Date().getFullYear(); // Lấy năm hiện tại

            // Gửi yêu cầu để lấy dữ liệu chấm công của nhân viên theo tháng và năm
            fetch('get_attendance.php?id=' + employeeId + '&month=' + month + '&year=' + year)
            .then(response => response.text())
            .then(data => {
                document.getElementById('attendanceTable').innerHTML = data;
            })
            .catch(error => {
                console.error('Có lỗi khi tải chi tiết nhân viên:', error);
            });
    });
}

// JavaScript để mở modal và điền thông tin vào form khi sửa
function prepareEditAttendance(attendanceId) {
    // Gửi yêu cầu Ajax để lấy dữ liệu chấm công theo ID
    fetch('get_attendance_details.php?id=' + attendanceId)
        .then(response => response.json())
        .then(data => {
            // Gán giá trị vào các trường trong modal
            document.getElementById('attendanceId').value = data.id;
            document.getElementById('attendanceDate').value = data.date; 
            document.getElementById('check_in').value = data.check_in;
            document.getElementById('check_out').value = data.check_out;
            document.getElementById('break_hours').value = data.break_hours;
            document.getElementById('status').value = data.status;
        })
        .catch(error => console.error('Lỗi khi tải dữ liệu chấm công:', error));
}

    // Kiểm tra khi modal đóng
    var myModal = document.getElementById('editAttendanceModal');
    myModal.addEventListener('hidden.bs.modal', function () {
        // Sau khi modal đóng, xóa lớp phủ
        document.querySelector('.modal-backdrop').remove();
    });
    var myModal = document.getElementById('addAttendanceModal');
    myModal.addEventListener('hidden.bs.modal', function () {
        // Sau khi modal đóng, xóa lớp phủ
        document.querySelector('.modal-backdrop').remove();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
