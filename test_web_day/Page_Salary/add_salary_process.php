<?php

if (isset($_POST['addSalary'])) {
    $employee_id = $_POST['employee_id'];
    $basic_salary = $_POST['basic_salary'];
    $bonus = $_POST['bonus'];
    $deductions = $_POST['deductions'];
    $salary_date = $_POST['salary_date'];

    try {
        // Thêm vào cơ sở dữ liệu
        $stmt = $conn->prepare("INSERT INTO salary (employee_id, basic_salary, bonus, deductions, salary_date) 
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$employee_id, $basic_salary, $bonus, $deductions, $salary_date]);

        // Lưu thông báo thành công vào session
        $_SESSION['success_message'] = 'Thêm Lương Thành Công!';
    } catch (Exception $e) {
        // Lưu thông báo lỗi vào session
        $_SESSION['error_message'] = 'Lỗi khi thêm lương. Vui lòng thử lại.';
    }
}

// Sau khi xử lý, bạn có thể load modal từ file `add_salary_modal.php` hoặc include nó
include 'add_salary_modal.php';
?>
