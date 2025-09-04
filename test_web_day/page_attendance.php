<?php
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Danh Sách Chấm Công</title>
    <?php include('navbar.php'); ?>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #343a40;
            font-weight: 700;
        }
        .btn-primary, .btn-danger {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Danh Sách Chấm Công Nhân Viên</h2>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Mã Nhân Viên</th>
                    <th>Ngày</th>
                    <th>Giờ Vào</th>
                    <th>Giờ Ra</th>
                    <th>Giờ Làm</th>
                    <th>Giờ Nghỉ</th>
                    <th>Tổng Giờ</th>
                    <th>Trễ</th>
                    <th>Trạng Thái</th>
                    <th>Ghi Chú</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Câu truy vấn lấy tất cả các cột cần thiết
            $stmt = $conn->query("SELECT id, employee_id, check_in, check_out, work_hours, break_hours, total_hours, date, timelate, status, note FROM attendance");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['employee_id']}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['check_in']}</td>
                        <td>{$row['check_out']}</td>
                        <td>{$row['work_hours']}</td>
                        <td>{$row['break_hours']}</td>
                        <td>{$row['total_hours']}</td>
                        <td>{$row['timelate']}</td>
                        <td>{$row['status']}</td>
                        <td>{$row['note']}</td>
                        <td>
                            <a href='attendance/edit_attendance.php?id={$row['id']}' class='btn btn-primary btn-sm'>Sửa</a>
                            <a href='attendance/delete_attendance.php?id={$row['id']}' class='btn btn-danger btn-sm'>Xóa</a>
                        </td>
                    </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</body>
</html>
