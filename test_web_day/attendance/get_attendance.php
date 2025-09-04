<?php
include 'C:\xampp\htdocs\quan-ly-nhan-vien-master\db.php';

$employee_id = $_GET['id'];
$month = $_GET['month'];
$year = $_GET['year'];

// Truy vấn lấy dữ liệu chấm công theo tháng và năm
$stmt = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND MONTH(date) = ? AND YEAR(date) = ?");
$stmt->execute([$employee_id, $month, $year]);
$attendanceRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tạo bảng dữ liệu chấm công
if ($attendanceRecords) {
    echo '<table class="table">';
    echo '<thead>
    <tr>
    <th>Ngày</th>
    <th>Trạng thái</th>
    <th>Giờ vào</th>
    <th>Giờ ra</th>
    <th>Giờ nghỉ</th>
    <th>Tổng số giờ</th>
    <th>Thời gian làm việc</th>
    <th>Thời gian muộn</th>
    <th>Ghi chú</th>
    <th>Hành động</th>
    </tr>
    </thead>
    <tbody>';

    foreach ($attendanceRecords as $record) {
        echo '<tr>';
        echo '<td>' . date('d-m-Y', strtotime($record['date'])) . '</td>';
        echo '<td>' . $record['status'] . '</td>';
        echo '<td>' . $record['check_in'] . '</td>';
        echo '<td>' . $record['check_out'] . '</td>';
        echo '<td>' . $record['break_hours'] . ' giờ</td>';
        echo '<td>' . $record['total_hours'] . '</td>';
        echo '<td>' . $record['work_hours'] . '</td>';
        echo '<td>' . $record['timelate'] . '</td>';
        echo '<td>' . $record['note'] . '</td>';
        echo '<td><button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editAttendanceModal" onclick="prepareEditAttendance(' . $record['id'] . ')">Sửa</button></td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
} else {
    echo '<p>Không có dữ liệu chấm công trong tháng này.</p>';
}
?>
