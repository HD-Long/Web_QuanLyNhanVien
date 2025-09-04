<?php

// Xử lý tìm kiếm
$searchResults = [];
$errorMessage = '';  // Biến chứa thông báo lỗi

if (isset($_GET['search']) && $_GET['search'] != '') {
    // Lấy giá trị tìm kiếm và loại tìm kiếm
    $searchBy = $_GET['searchBy'] ?? 'name'; // Mặc định tìm theo tên
    $search = trim($_GET['search']);  // Loại bỏ khoảng trắng thừa

    // Kiểm tra nếu từ khóa tìm kiếm trống
    if (empty($search)) {
        $errorMessage = 'Vui lòng nhập từ khóa tìm kiếm.';
    } else {
        try {
            // Tạo câu lệnh SQL động theo loại tìm kiếm
            $sql = "SELECT s.id, e.name, e.possition, s.basic_salary, s.bonus, s.deductions, s.total_salary, s.salary_date
                    FROM salary s
                    LEFT JOIN employee e ON s.employee_id = e.id
                    WHERE ";

            switch ($searchBy) {
                case 'id':
                    $sql .= "s.id LIKE ?";
                    break;
                case 'possition':
                    $sql .= "e.possition LIKE ?";
                    break;
                default: // 'name'
                    $sql .= "e.name LIKE ?";
                    break;
            }

            $stmt = $conn->prepare($sql);
            $stmt->execute(["%$search%"]);
            $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Kiểm tra nếu không có kết quả
            if (empty($searchResults)) {
                $errorMessage = 'Không tìm thấy kết quả phù hợp với từ khóa của bạn.';
            }
        } catch (Exception $e) {
            // Xử lý lỗi SQL hoặc kết nối cơ sở dữ liệu
            $errorMessage = 'Đã xảy ra lỗi khi tìm kiếm. Vui lòng thử lại sau.';
        }
    }
}
?>

<!-- Form tìm kiếm -->
<form class="mb-4 p-4 bg-light border rounded shadow-sm" method="get" action="search.php">
    <div class="row g-3 align-items-center">
        <!-- Chọn loại tìm kiếm -->
        <div class="col-md-3">
            <label for="searchBy" class="form-label fw-bold text-primary">Tìm kiếm theo:</label>
            <select name="searchBy" class="form-select border-primary" id="searchBy">
                <option value="name" <?= isset($_GET['searchBy']) && $_GET['searchBy'] == 'name' ? 'selected' : ''; ?>>Tên</option>
                <option value="id" <?= isset($_GET['searchBy']) && $_GET['searchBy'] == 'id' ? 'selected' : ''; ?>>ID</option>
                <option value="possition" <?= isset($_GET['searchBy']) && $_GET['searchBy'] == 'possition' ? 'selected' : ''; ?>>Chức vụ</option>
            </select>
        </div>

        <!-- Nhập từ khóa tìm kiếm -->
        <div class="col-md-6">
            <label for="search" class="form-label fw-bold text-primary">Từ khóa:</label>
            <input type="text" class="form-control border-primary" name="search" id="search" 
                   value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>" placeholder="Nhập từ khóa để tìm kiếm...">
        </div>

        <!-- Nút tìm kiếm và nút đóng -->
        <div class="col-md-3 d-flex align-items-end">
            <button style="margin-top: px;" type="submit" class="btn btn-primary me-2 w-50">Tìm kiếm</button>
            <button type="button" class="btn btn-danger w-50" id="toggleSearchResults">Đóng</button>
        </div>
    </div>
</form>

<!-- Thông báo lỗi hoặc kết quả tìm kiếm -->
<?php if ($errorMessage): ?>
    <div id="errorMessage" class="alert alert-danger"><?= $errorMessage; ?></div>
<?php endif; ?>

<!-- Kết quả tìm kiếm -->
<?php if (!empty($searchResults)): ?>
    <div id="searchResults" class="mt-4 p-3 bg-white rounded border shadow-sm">
        <h5 class="text-success">Kết quả tìm kiếm cho từ khóa: "<?= htmlspecialchars($search); ?>"</h5>
        <table class="table table-striped mt-3">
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
                </tr>
            </thead>
            <tbody>
                <?php foreach ($searchResults as $result): ?>
                    <tr>
                        <td><?= htmlspecialchars($result['id']); ?></td>
                        <td><?= htmlspecialchars($result['name']); ?></td>
                        <td><?= htmlspecialchars($result['possition']); ?></td>
                        <td><?= number_format($result['basic_salary'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?= number_format($result['bonus'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?= number_format($result['deductions'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?= number_format($result['total_salary'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?= date('d/m/Y', strtotime($result['salary_date'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<script>
    // JavaScript để toggle giữa Đóng và Hiện
    const toggleButton = document.getElementById('toggleSearchResults');
    const searchResults = document.getElementById('searchResults');
    const errorMessage = document.getElementById('errorMessage');

    toggleButton.addEventListener('click', function () {
        // Kiểm tra trạng thái hiện tại của kết quả tìm kiếm
        if (searchResults.style.display === 'none' || searchResults.style.display === '') {
            // Hiển thị kết quả tìm kiếm và thông báo lỗi nếu có
            searchResults.style.display = 'block';
            if (errorMessage && errorMessage.style.display === 'none') {
                errorMessage.style.display = 'block';
            }
            toggleButton.textContent = 'Đóng';
        } else {
            // Ẩn kết quả tìm kiếm và thông báo lỗi
            searchResults.style.display = 'none';
            if (errorMessage) {
                errorMessage.style.display = 'none';
            }
            toggleButton.textContent = 'Hiện';
        }
    });
</script>
