<?php
// Kết nối cơ sở dữ liệu
include('db.php');

// Xử lý thêm mới lương
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addSalary'])) {
    include('Page_Salary/add_salary_process.php');
}

// Xử lý sửa lương
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateSalary'])) {
    include('Page_Salary/edit_salary_process.php');
}

// Xử lý xóa lương
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM salary WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: page_salary.php');
    exit;
}

// Lấy thông tin lương từ cơ sở dữ liệu
$stmt = $conn->prepare("SELECT s.id, e.name, e.possition, s.basic_salary, s.bonus, s.deductions, s.total_salary, s.salary_date
                        FROM salary s
                        LEFT JOIN employee e ON s.employee_id = e.id
                        ORDER BY s.salary_date DESC");
$stmt->execute();
$salaries = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php if (isset($_GET['search']) && $_GET['search'] != ''): ?>
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Tìm kiếm',
            text: 'Kết quả tìm kiếm cho từ khóa: "<?= htmlspecialchars($_GET['search']); ?>"',
            confirmButtonText: 'Đóng'
        });
    </script>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Lương Nhân Viên</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #87CEEB;
            font-family: 'Arial', sans-serif;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table thead {
            background-color: #007bff;
            color: white;
        }

        table tbody tr:hover {
            background-color:rgb(54, 38, 176);
            transition: background-color 0.2s;
        }

        .btn-action {
            margin-right: 5px;
        }

        .pagination-container {
            display: flex;
            justify-content: end;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }

        .modal-body .form-label {
            color: #333;
        }

        .modal-body .form-control,
        .modal-body .form-select {
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
    <?php include('navbar.php'); ?>
</head>

<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h2 class="text-center mb-4">Quản Lý Lương Nhân Viên</h2>
                <!-- Gọi form tìm kiếm -->
                <?php include('Page_Salary/search.php'); ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="#addSalaryModal" class="btn btn-primary" data-bs-toggle="modal">
                        <i class="fas fa-plus"></i> Thêm Lương
                    </a>
                </div>
                <table class="table table-hover table-bordered text-center" id="salaryTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên Nhân Viên</th>
                            <th>Chức Vụ</th>
                            <th>Lương Cơ Bản</th>
                            <th>Thưởng</th>
                            <th>Khấu Trừ</th>
                            <th>Tổng Lương</th>
                            <th>Ngày Lương</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salaries as $salary): ?>
                            <tr>
                                <td><?= htmlspecialchars($salary['id']) ?></td>
                                <td><?= htmlspecialchars($salary['name']) ?></td>
                                <td><?= htmlspecialchars($salary['possition']) ?></td>
                                <td><?= number_format($salary['basic_salary'], 0, ',', '.') ?> VNĐ</td>
                                <td><?= number_format($salary['bonus'], 0, ',', '.') ?> VNĐ</td>
                                <td><?= number_format($salary['deductions'], 0, ',', '.') ?> VNĐ</td>
                                <td><?= number_format($salary['total_salary'], 0, ',', '.') ?> VNĐ</td>
                                <td><?= date('d/m/Y', strtotime($salary['salary_date'])) ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm btn-action" data-bs-toggle="modal" data-bs-target="#editSalaryModal<?= $salary['id'] ?>">
                                        <i class="fas fa-edit"></i> Sửa
                                    </button>
                                    <!-- Thay đổi liên kết xóa để gọi file delete.php -->
                                    <a href="Page_Salary/delete.php?delete_id=<?= $salary['id'] ?>" class="btn btn-danger btn-sm btn-action">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>

                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <!-- Pagination -->
                <div class="pagination-container" id="pagination"></div>
            </div>
        </div>
    </div>

    <!-- Modal thêm lương -->
    <?php include('Page_Salary/add_salary_modal.php'); ?>

    <!-- Modal sửa lương -->
    <?php foreach ($salaries as $salary): ?>
        <?php include('Page_Salary/edit_salary_modal.php'); ?>
    <?php endforeach; ?>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="pager.js"></script>
    <script>
        // Initialize pagination
        const pager = new Pager('salaryTable', 5);
        pager.init();
        pager.showPageNav('pager', 'pagination');
        pager.showPage(1);
    </script>

</body>

</html>
