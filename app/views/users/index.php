<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-10 mx-auto">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH TÀI KHOẢN NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm tài khoản</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Quyền hạn</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Chưa có tài khoản nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge bg-danger">admin</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">user</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($u['username'] !== $_SESSION['user']['username']): ?>
                                    <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>