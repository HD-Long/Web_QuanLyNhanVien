
<div class="modal fade" id="editSalaryModal<?= $salary['id'] ?>" tabindex="-1" aria-labelledby="editSalaryModalLabel<?= $salary['id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form method="POST">
                <!-- Header -->
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="editSalaryModalLabel<?= $salary['id'] ?>">
                        <i class="fas fa-edit"></i> Sửa Lương
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $salary['id'] ?>">
                    <div class="row g-3">
                        <!-- Lương Cơ Bản -->
                        <div class="col-md-6">
                            <label for="basic_salary_<?= $salary['id'] ?>" class="form-label fw-bold">Lương Cơ Bản</label>
                            <input type="number" class="form-control" id="basic_salary_<?= $salary['id'] ?>" name="basic_salary" value="<?= $salary['basic_salary'] ?>" required>
                        </div>

                        <!-- Thưởng -->
                        <div class="col-md-6">
                            <label for="bonus_<?= $salary['id'] ?>" class="form-label fw-bold">Thưởng</label>
                            <input type="number" class="form-control" id="bonus_<?= $salary['id'] ?>" name="bonus" value="<?= $salary['bonus'] ?>" required>
                        </div>

                        <!-- Khấu Trừ -->
                        <div class="col-md-6">
                            <label for="deductions_<?= $salary['id'] ?>" class="form-label fw-bold">Khấu Trừ</label>
                            <input type="number" class="form-control" id="deductions_<?= $salary['id'] ?>" name="deductions" value="<?= $salary['deductions'] ?>" required>
                        </div>

                        <!-- Ngày Lương -->
                        <div class="col-md-6">
                            <label for="salary_date_<?= $salary['id'] ?>" class="form-label fw-bold">Ngày Lương</label>
                            <input type="date" class="form-control" id="salary_date_<?= $salary['id'] ?>" name="salary_date" value="<?= $salary['salary_date'] ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Đóng
                    </button>
                    <button type="submit" name="updateSalary" class="btn btn-warning">
                        <i class="fas fa-save"></i> Cập Nhật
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
            title: 'Cập Nhật Lương Thành Công!',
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
