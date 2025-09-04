
<div class="modal fade" id="addSalaryModal" tabindex="-1" aria-labelledby="addSalaryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST">
                <!-- Header -->
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addSalaryModalLabel">
                        <i class="fas fa-plus-circle"></i> Thêm Lương
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Nhân viên -->
                        <div class="col-md-12">
                            <label for="employee_id" class="form-label fw-bold">Chọn Nhân Viên</label>
                            <select class="form-select" id="employee_id" name="employee_id" required>
                                <option value="">Chọn Nhân Viên</option>
                                <?php
                                    // Lấy danh sách nhân viên chưa có lương
                                    $stmt = $conn->prepare("SELECT e.id, e.name FROM employee e LEFT JOIN salary s ON e.id = s.employee_id WHERE s.employee_id IS NULL");
                                    $stmt->execute();
                                    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($employees as $employee): 
                                ?>
                                    <option value="<?= $employee['id'] ?>"><?= htmlspecialchars($employee['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Lương Cơ Bản -->
                        <div class="col-md-6">
                            <label for="basic_salary" class="form-label fw-bold">Lương Cơ Bản</label>
                            <input type="number" class="form-control" id="basic_salary" name="basic_salary" placeholder="Nhập lương cơ bản" required>
                        </div>

                        <!-- Thưởng -->
                        <div class="col-md-6">
                            <label for="bonus" class="form-label fw-bold">Thưởng</label>
                            <input type="number" class="form-control" id="bonus" name="bonus" placeholder="Nhập tiền thưởng" required>
                        </div>

                        <!-- Khấu Trừ -->
                        <div class="col-md-6">
                            <label for="deductions" class="form-label fw-bold">Khấu Trừ</label>
                            <input type="number" class="form-control" id="deductions" name="deductions" placeholder="Nhập khoản khấu trừ" required>
                        </div>

                        <!-- Ngày Lương -->
                        <div class="col-md-6">
                            <label for="salary_date" class="form-label fw-bold">Ngày Lương</label>
                            <input type="date" class="form-control" id="salary_date" name="salary_date" required>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Đóng
                    </button>
                    <button type="submit" name="addSalary" class="btn btn-primary">
                        <i class="fas fa-save"></i> Thêm Lương
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if (isset($_SESSION['success_message'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Thêm Lương Thành Công!',
            text: '<?php echo $_SESSION['success_message']; ?>',
            confirmButtonText: 'Đóng'
        });
        <?php unset($_SESSION['success_message']); ?> // Xóa thông báo sau khi hiển thị
    <?php elseif (isset($_SESSION['error_message'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Đã Xảy Ra Lỗi!',
            text: '<?php echo $_SESSION['error_message']; ?>',
            confirmButtonText: 'Đóng'
        });
        <?php unset($_SESSION['error_message']); ?> // Xóa thông báo sau khi hiển thị
    <?php endif; ?>
</script>
