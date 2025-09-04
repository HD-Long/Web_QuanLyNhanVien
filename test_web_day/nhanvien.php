<?php include('db.php'); ?>

<?php
$uploadDir = 'uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); // Tạo thư mục với quyền ghi
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Thêm SweetAlert CSS và JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.9/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.9/dist/sweetalert2.min.js"></script>
    <title>Danh sách nhân viên</title>
    <?php include('navbar.php'); ?>
    <style>
        .card-a1 {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            background-color: #fff;
            padding: 20px;
            margin-top: 50px;
            width: 1200px;
            margin-left: auto;  
            margin-right: auto;
        }
        .form-label {
            font-weight: bold;
        }
        body {
            background-color: #FFFF99;
        }
        h2 {
            color: #343a40;
            font-weight: 700;
            padding: 10px;            /* Khoảng cách giữa nội dung và viền */
            border-radius: 5px;
        }
        /* css cho số trang */
        .pg-normal {
        margin: 0 5px;
        cursor: pointer;
        padding: 5px 10px; /* Thêm khoảng cách cho các nút */
        border-radius: 8px; /* Làm tròn góc */
        transition: all 0.3s ease-in-out; /* Thêm hiệu ứng chuyển tiếp cho mọi thuộc tính */
        font-weight: bold;
        }
        .pg-normal:hover {
            background-color: #28a745; /* Màu nền khi hover */
            color: white; /* Màu chữ khi hover */
            transform: scale(1.1); /* Tăng kích thước nút */
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.4); /* Thêm bóng đổ nhẹ */
        }

        .pg-selected {
            font-weight: bold;
            color: #dc3545; /* Màu sắc cho nút hiện tại */
            background-color: #f8f9fa; /* Màu nền cho nút được chọn */
        }

    </style>
</head>
<body>
<div class="container mt-5">
    <!-- Hiển thị thông báo từ session -->
    <?php if (isset($_SESSION['message'])): ?>
        <script>
            // Sử dụng SweetAlert để hiển thị thông báo
            Swal.fire({
                icon: 'success', // 'success' có thể thay bằng 'error' nếu muốn thông báo lỗi
                title: 'Thông báo',
                text: '<?= $_SESSION['message']; ?>',
                confirmButtonText: 'Đóng'
            });
        </script>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="card-a1 mx-auto col-md-8">
        <h1 class="mb-4 text-center">Danh sách nhân viên</h1>

        <!-- Form sắp xếp -->
        <form class="mb-3" method="get" action="nhanvien.php">
            <div class="d-flex align-items-center">
                <!-- Cột Sắp xếp theo -->
                <div class="me-3">
                    <label for="sortBy" class="form-label">Sắp xếp theo:</label>
                    <select name="sortBy" class="form-select">
                        <option value="id" <?= isset($_GET['sortBy']) && $_GET['sortBy'] == 'id' ? 'selected' : ''; ?>>ID</option>
                        <option value="name" <?= isset($_GET['sortBy']) && $_GET['sortBy'] == 'name' ? 'selected' : ''; ?>>Tên</option>
                        <option value="sex" <?= isset($_GET['sortBy']) && $_GET['sortBy'] == 'sex' ? 'selected' : ''; ?>>Giới tính</option>
                    </select>
                </div>

                <!-- Cột Thứ tự -->
                <div class="me-3">
                    <label for="sortOrder" class="form-label">Thứ tự:</label>
                    <select name="sortOrder" class="form-select">
                        <option value="asc" <?= isset($_GET['sortOrder']) && $_GET['sortOrder'] == 'asc' ? 'selected' : ''; ?>>Tăng dần</option>
                        <option value="desc" <?= isset($_GET['sortOrder']) && $_GET['sortOrder'] == 'desc' ? 'selected' : ''; ?>>Giảm dần</option>
                    </select>
                </div>

                <!-- Nút sắp xếp -->
                <button type="submit" class="btn btn-primary">Sắp xếp</button>
            </div>
        </form>

        <!-- Form tìm kiếm -->
        <form class="mb-3" method="get" action="nhanvien.php">
            <div class="d-flex align-items-center">
                <!-- Chọn loại tìm kiếm -->
                <div class="me-3">
                    <label for="searchBy" class="form-label">Tìm kiếm theo:</label>
                    <select name="searchBy" class="form-select" id="searchBy">
                        <option value="name" <?= isset($_GET['searchBy']) && $_GET['searchBy'] == 'name' ? 'selected' : ''; ?>>Tên</option>
                        <option value="id" <?= isset($_GET['searchBy']) && $_GET['searchBy'] == 'id' ? 'selected' : ''; ?>>ID</option>
                        <option value="possition" <?= isset($_GET['searchBy']) && $_GET['searchBy'] == 'possition' ? 'selected' : ''; ?>>Chức vụ</option>
                    </select>
                </div>

                <!-- Nhập từ khóa tìm kiếm -->
                <div class="me-3">
                    <label for="search" class="form-label">Từ khóa:</label>
                    <input type="text" class="form-control" name="search" id="search" value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>" placeholder="Nhập từ khóa để tìm kiếm">
                </div>

                <!-- Nút tìm kiếm -->
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            </div>
        </form>

        <!-- Hiển thị thông báo tìm kiếm -->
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

        <!-- Bảng danh sách nhân viên -->
        <div id="employee-list">
            <table id="employeeTable" class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên</th>
                        <th>Giới tính</th>
                        <th>Ngày sinh</th>
                        <th>Địa chỉ</th>
                        <th>Chức vụ</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Lấy giá trị sắp xếp và tìm kiếm từ URL
                    $sortBy = isset($_GET['sortBy']) ? $_GET['sortBy'] : 'id';
                    $sortOrder = isset($_GET['sortOrder']) && $_GET['sortOrder'] == 'desc' ? 'desc' : 'asc';
                    $searchBy = isset($_GET['searchBy']) ? $_GET['searchBy'] : 'name';
                    $search = isset($_GET['search']) ? $_GET['search'] : '';

                    // Truy vấn dữ liệu từ cơ sở dữ liệu với sắp xếp và tìm kiếm
                    $stmt = $conn->prepare("SELECT * FROM employee WHERE $searchBy LIKE :search ORDER BY $sortBy $sortOrder");
                    $stmt->bindValue(':search', "%$search%");
                    $stmt->execute();

                    // Thông báo sắp xếp
                    if (isset($_GET['sortBy'])): ?>
                        <script>
                            Swal.fire({
                                icon: 'info',
                                title: 'Đã sắp xếp!',
                                text: 'Danh sách nhân viên đã được sắp xếp theo <?= $_GET['sortBy']; ?> và thứ tự <?= $_GET['sortOrder']; ?>.',
                                confirmButtonText: 'Đóng'
                            });
                        </script>
                    <?php endif; ?>

                    <!-- Hiển thị dữ liệu -->
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td>
                                <?php if (!empty($row['photo'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['photo']); ?>" alt="Ảnh nhân viên" style="width: 100px; height: 150px; border-radius: 8px;">
                                <?php else: ?>
                                    <span>Chưa có ảnh</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= ($row['sex'] == 1) ? 'Nam' : 'Nữ'; ?></td>
                            <td><?= $row['birthday']; ?></td>
                            <td><?= htmlspecialchars($row['address']); ?></td>
                            <td><?= htmlspecialchars($row['possition']); ?></td>
                            <td>
                                <a href="edit_employee.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="delete_employee.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <a href="add_employee.php" class="btn btn-primary mb-3" >Thêm Nhân viên</a>
            <a href="nhanvien.php" class="btn btn-primary mb-3" >Quay lại</a>
        </div>
        <div id="pager" class="d-flex justify-content-center mt-3"></div>
    </div>
</div>
<script type="text/javascript">
    function Pager(tableName, itemsPerPage) {
        this.tableName = tableName;
        this.itemsPerPage = itemsPerPage;
        this.currentPage = 1;
        this.pages = 0;
        this.inited = false;

        this.showRecords = function (from, to) {
            var rows = document.getElementById(tableName).rows;
            for (var i = 1; i < rows.length; i++) {
                if (i < from || i > to) rows[i].style.display = "none";
                else rows[i].style.display = "";
            }
        };

        this.showPage = function (pageNumber) {
            if (!this.inited) {
                alert("not inited");
                return;
            }
            var oldPageAnchor = document.getElementById("pg" + this.currentPage);
            oldPageAnchor.className = "pg-normal";

            this.currentPage = pageNumber;
            var newPageAnchor = document.getElementById("pg" + this.currentPage);
            newPageAnchor.className = "pg-selected";

            var from = (pageNumber - 1) * this.itemsPerPage + 1;
            var to = from + this.itemsPerPage - 1;
            this.showRecords(from, to);
        };

        this.prev = function () {
            if (this.currentPage > 1) this.showPage(this.currentPage - 1);
        };

        this.next = function () {
            if (this.currentPage < this.pages) {
                this.showPage(this.currentPage + 1);
            }
        };

        this.init = function () {
            var rows = document.getElementById(tableName).rows;
            var records = rows.length - 1;
            this.pages = Math.ceil(records / this.itemsPerPage);
            this.inited = true;
        };

        this.showPageNav = function (pagerName, positionId) {
            if (!this.inited) { 
                alert("not inited");
                return;
            }
            var element = document.getElementById(positionId);

            var pagerHtml = '<span onclick="' + pagerName + '.prev();" class="pg-normal">&#171</span> | ';
            for (var page = 1; page <= this.pages; page++)
                pagerHtml += '<span id="pg' + page + '" class="pg-normal" onclick="' + pagerName + ".showPage(" + page + ');">' + page + "</span> | "; 
                pagerHtml += '<span onclick="' + pagerName + '.next();" class="pg-normal">&#187;</span>';
            element.innerHTML = pagerHtml;
        };
    }

    var pager = new Pager('employeeTable', 5);
    pager.init();
    pager.showPageNav('pager', 'pager');
    pager.showPage(1);
</script>
</body>
</html>
