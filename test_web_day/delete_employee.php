<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM employee WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['message'] = "Nhân viên đã được xóa thành công!";
    header("Location: nhanvien.php");
    exit();
}
?>