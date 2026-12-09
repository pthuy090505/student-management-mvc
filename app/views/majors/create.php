<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-6 mx-auto">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">THÊM CHUYÊN NGÀNH MỚI</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=major-create">
                <div class="mb-3">
                    <label class="form-label">Mã chuyên ngành</label>
                    <input type="text" name="major_code" class="form-control" maxlength="5" placeholder="VD: CNTT" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên chuyên ngành</label>
                    <input type="text" name="major_name" class="form-control" maxlength="100" placeholder="VD: Công nghệ Thông tin" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?action=majors" class="btn btn-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-success">Lưu chuyên ngành</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>