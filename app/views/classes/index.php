<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH LỚP HỌC</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp</a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Chuyên ngành</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Chưa có lớp học nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $cl): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($cl['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($cl['class_name']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($cl['major_name']) ?></span></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center">
                                    <a href="index.php?action=class-edit&id=<?= urlencode($cl['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=class-delete&id=<?= urlencode($cl['class_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa lớp sẽ xóa các sinh viên thuộc lớp này. Bạn có chắc muốn xóa?')">Xóa</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>