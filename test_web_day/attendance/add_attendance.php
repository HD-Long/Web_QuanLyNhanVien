<?php

include 'C:\xampp\htdocs\quan-ly-nhan-vien-master\db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy thông tin từ form
    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $check_in = $_POST['check_in'] ?? null;
    $check_out = $_POST['check_out'] ?? null;
    $break_hours = $_POST['break_hours'] ?? 0;
    $status = $_POST['status'];
    $note = $_POST['note'];

    // Kiểm tra xem employee_id có tồn tại trong bảng employee không
    $stmt = $conn->prepare("SELECT id FROM employee WHERE id = :employee_id");
    $stmt->bindParam(':employee_id', $employee_id);
    $stmt->execute();
    $employee = $stmt->fetch();

    if (!$employee) {
        $_SESSION['message'] = 'Nhân viên với ID không tồn tại trong hệ thống!';
        header('Location: index.php');
        exit;
    }

    // Kiểm tra xem đã có bản ghi chấm công cho ngày này chưa
    $stmt = $conn->prepare("SELECT COUNT(*) FROM attendance WHERE employee_id = :employee_id AND date = :date");
    $stmt->bindParam(':employee_id', $employee_id);
    $stmt->bindParam(':date', $date);
    $stmt->execute();
    $attendanceCount = $stmt->fetchColumn();

    if ($attendanceCount > 0) {
        $_SESSION['message'] = 'Nhân viên đã có chấm công cho ngày hôm nay!';
        header('Location: index.php');
        exit;
    }

    // Tính thời gian làm việc
    // Kiểm tra và tạo đối tượng DateTime nếu có giờ vào và giờ ra
    $check_in_datetime = !empty($check_in) ? new DateTime($check_in) : null;
    $check_out_datetime = !empty($check_out) ? new DateTime($check_out) : null;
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

        // Tính giờ muộn (nếu có)
        $late_hours = 0;
        if (!empty($check_in)) {
            $standard_time = new DateTime('08:00');
            $check_in_time = new DateTime($check_in);

            if ($check_in_time > $standard_time) {
                $late_interval = $check_in_time->diff($standard_time);
                $late_hours = $late_interval->format('%H:%I:%S'); // Tính giờ muộn
            }
        }

    // Thêm dữ liệu vào bảng attendance
    $query = "INSERT INTO attendance (employee_id, check_in, check_out, work_hours, break_hours, total_hours, date, status, timelate, note) 
              VALUES (:employee_id, :check_in, :check_out, :work_hours, :break_hours, :total_hours, :date, :status, :timelate, :note)";
    
    $stmt = $conn->prepare($query);
    
    // Bind các giá trị
    $stmt->bindParam(':employee_id', $employee_id);
    $stmt->bindParam(':check_in', $check_in);
    $stmt->bindParam(':check_out', $check_out);
    $stmt->bindParam(':work_hours', $work_hours);
    $stmt->bindParam(':break_hours', $break_hours);
    $stmt->bindParam(':total_hours', $total_hours);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':timelate', $late_hours);
    $stmt->bindParam(':note', $note);

    // Thực thi câu lệnh
    if ($stmt->execute()) {
        $_SESSION['message'] = 'Chấm công đã được thêm thành công!';
    } else {
        $_SESSION['message'] = 'Có lỗi khi thêm chấm công!';
    }

    // Chuyển hướng về trang index
    header('Location: index.php');
    exit;
}
?>
