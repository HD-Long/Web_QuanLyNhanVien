<?php
// Kết nối đến cơ sở dữ liệu
include 'C:\xampp\htdocs\quan-ly-nhan-vien-master\db.php';

// Kiểm tra nếu có tham số id trong URL
if (isset($_GET['id'])) {
    $attendanceId = $_GET['id'];

    // Truy vấn cơ sở dữ liệu để lấy thông tin chi tiết của chấm công
    $query = "SELECT * FROM attendance WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $attendanceId);
    $stmt->execute();

    // Kiểm tra nếu có kết quả
    if ($stmt->rowCount() > 0) {
        $attendance = $stmt->fetch(PDO::FETCH_ASSOC);
        // Trả dữ liệu dưới dạng JSON
        echo json_encode($attendance);
    } else {
        // Nếu không có kết quả, trả về lỗi
        echo json_encode(['error' => 'Không tìm thấy dữ liệu']);
    }
} else {
    echo json_encode(['error' => 'ID không hợp lệ']);
}

// Đóng kết nối
$conn = null;
?>
