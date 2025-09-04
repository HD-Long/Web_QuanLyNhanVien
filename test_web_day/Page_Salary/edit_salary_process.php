<?php
$id = $_POST['id'];
$basicSalary = $_POST['basic_salary'];
$bonus = $_POST['bonus'];
$deductions = $_POST['deductions'];
$totalSalary = $basicSalary + $bonus - $deductions;
$salaryDate = $_POST['salary_date'];

try {
    // Cập nhật lương vào cơ sở dữ liệu
    $stmt = $conn->prepare("
        UPDATE salary 
        SET basic_salary = ?, bonus = ?, deductions = ?, total_salary = ?, salary_date = ? 
        WHERE id = ?
    ");
    $stmt->execute([$basicSalary, $bonus, $deductions, $totalSalary, $salaryDate, $id]);

    // Lưu thông báo thành công vào session
    $_SESSION['success_message'] = 'Cập Nhật Lương Thành Công!';
} catch (Exception $e) {
    // Lưu thông báo lỗi vào session nếu có lỗi
    $_SESSION['error_message'] = 'Lỗi khi cập nhật lương. Vui lòng thử lại.';
}

header('Location: page_salary.php');  // Chuyển hướng về trang lương
exit;
?>
