<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-6 mx-auto">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h5 class="mb-0">CHỈNH SỬA LỚP HỌC</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($class['class_code']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" maxlength="100" value="<?= htmlspecialchars($class['class_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chuyên ngành</label>
                    <select name="major_code" class="form-select" required>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= ($m['major_code'] === $class['major_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?> (<?= htmlspecialchars($m['major_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?action=classes" class="btn btn-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>