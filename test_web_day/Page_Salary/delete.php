<?php
// Đảm bảo rằng đường dẫn đúng để bao gồm file db.php
include('../db.php'); // Nếu db.php nằm trong thư mục cha của Page_Salary

// Khởi tạo session
session_start();

// Kiểm tra nếu có id xóa
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    
    try {
        // Thực hiện xóa dữ liệu từ bảng salary
        $stmt = $conn->prepare("DELETE FROM salary WHERE id = ?");
        $stmt->execute([$deleteId]);

        // Lưu thông báo thành công vào session
        $_SESSION['success_message'] = 'Đã Xóa Lương Thành Công!';
    } catch (Exception $e) {
        // Lưu thông báo lỗi vào session nếu có lỗi
        $_SESSION['error_message'] = 'Lỗi khi xóa lương. Vui lòng thử lại.';
    }
}

// Sử dụng đường dẫn tuyệt đối từ thư mục gốc để chuyển hướng
header('Location: /QuanLyNhanVien/page_salary.php');
exit;
?>

<!-- SweetAlert Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Kiểm tra nếu có thông báo thành công hoặc lỗi
    <?php if (isset($_SESSION['success_message'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Thành Công!',
            text: '<?php echo $_SESSION['success_message']; ?>',
            confirmButtonText: 'Đóng'
        });
        <?php unset($_SESSION['success_message']); ?>
    <?php elseif (isset($_SESSION['error_message'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Đã Xảy Ra Lỗi!',
            text: '<?php echo $_SESSION['error_message']; ?>',
            confirmButtonText: 'Đóng'
        });
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
</script>
