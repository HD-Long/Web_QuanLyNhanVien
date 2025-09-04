<?php
// Kết nối đến cơ sở dữ liệu
include 'C:\xampp\htdocs\quan-ly-nhan-vien-master\db.php';

// Kiểm tra xem form có được gửi hay không
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Nhận dữ liệu từ form
    $attendance_id = $_POST['attendance_id'];
    $check_in_time = $_POST['check_in'] ?? NULL;
    $check_out_time = $_POST['check_out'] ?? NULL;
    $break_hours = $_POST['break_hours'] ?? 0;
    $attendance_status = $_POST['status'];
    $note = $_POST['note'] ?? ''; // Trường ghi chú, mặc định là chuỗi rỗng nếu không có giá trị

    // Tính thời gian làm việc
    // Kiểm tra và tạo đối tượng DateTime nếu có giờ vào và giờ ra
    $check_in_datetime = !empty($check_in_time) ? new DateTime($check_in_time) : null;
    $check_out_datetime = !empty($check_out_time) ? new DateTime($check_out_time) : null;
    $break_hours = floatval($break_hours); // Ép kiểu giờ nghỉ thành số thực

    if ($check_out_datetime <= $check_in_datetime) {
        $_SESSION['message'] = 'Bạn nhập sai thời gian rồi!';
        header('Location: index.php');
        exit;
    }

    else{
        // Tính toán nếu cả giờ vào và giờ ra đều hợp lệ
        if ($check_in_datetime && $check_out_datetime) {
            $work_duration = $check_in_datetime->diff($check_out_datetime);
            $work_hours = $work_duration->h + ($work_duration->i / 60); // Thời gian làm việc (tính theo giờ)
            $total_hours = $work_hours - $break_hours; // Tính tổng giờ làm việc
        } else {
            $work_hours = $total_hours = 0; // Nếu không có giờ vào/ra thì giờ làm = 0
        }

        // Đảm bảo tổng giờ làm không âm và không vượt quá 24 giờ
        $total_hours = max(0, min($total_hours, 24));
    }

    // Mặc định giá trị thời gian muộn là 0
    $late_hours = 0;

    // Kiểm tra nếu có giờ vào
    if (!empty($check_in_time)) {
        $standard_time = new DateTime('08:00:00');
        $check_in_datetime = new DateTime($check_in_time);

        // Tính thời gian muộn nếu giờ vào sau 8h sáng
        if ($check_in_datetime > $standard_time) {
            $late_duration = $check_in_datetime->diff($standard_time);
            $late_hours = $late_duration->format('%H:%I:%S'); // Tính giờ muộn
        }
    }
    // Cập nhật thông tin vào cơ sở dữ liệu sử dụng PDO
    $query = "UPDATE attendance SET 
                check_in = :check_in, 
                check_out = :check_out, 
                break_hours = :break_hours, 
                status = :status, 
                total_hours = :total_hours, 
                work_hours = :work_hours, 
                timelate = :timelate, 
                note = :note 
              WHERE id = :id";
    $stmt = $conn->prepare($query);

    // Gắn giá trị vào các tham số của câu truy vấn
    $stmt->bindParam(':check_in', $check_in_time);
    $stmt->bindParam(':check_out', $check_out_time);
    $stmt->bindParam(':break_hours', $break_hours);
    $stmt->bindParam(':status', $attendance_status);
    $stmt->bindParam(':total_hours', $total_hours);
    $stmt->bindParam(':work_hours', $work_hours);
    $stmt->bindParam(':timelate', $late_hours);
    $stmt->bindParam(':note', $note);
    $stmt->bindParam(':id', $attendance_id);

    // Thực thi câu truy vấn và kiểm tra nếu thành công
    if ($stmt->execute()) {
        // Chuyển hướng về trang index.php và thông báo thành công
        $_SESSION['message'] = 'Chấm công đã được cập nhật thành công!';
        header("Location: index.php?success=1");
        exit;
    } else {
        // Thông báo lỗi nếu cập nhật thất bại
        $_SESSION['message'] = 'Có lỗi xảy ra trong quá trình cập nhật dữ liệu.';
        header("Location: index.php?error=1");
        exit;
    }
}

// Đóng kết nối
$conn = null;
?>
