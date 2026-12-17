<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="orders-toolbar">
        <h3 style="font-size:16px; font-weight:700;">Tổng số tài khoản: <?= count($users) ?></h3>

        <form action="index.php" method="GET" class="admin-search-form">
            <input type="hidden" name="controller" value="admin">
            <input type="hidden" name="action" value="users">
            <input type="text" name="keyword" placeholder="Tìm tên, email, SĐT..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ và Tên</th>
                <th>Email & Điện thoại</th>
                <th>Ngày đăng ký</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= $u['id'] ?></td>
                    <td><strong><?= htmlspecialchars($u['last_name'] . ' ' . $u['first_name']) ?></strong></td>
                    <td>
                        <span><?= htmlspecialchars($u['email']) ?></span><br>
                        <small style="color:#64748b;"><?= htmlspecialchars($u['phone'] ?? 'Chưa cập nhật') ?></small>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ($u['role'] === 'admin'): ?>
                            <span class="status-pill badge-blue">Quản trị viên</span>
                        <?php else: ?>
                            <span class="status-pill" style="background:#64748b;">Khách hàng</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($u['is_active'] == 1): ?>
                            <span class="status-pill badge-green">Hoạt động</span>
                        <?php else: ?>
                            <span class="status-pill badge-red">Đã khóa</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($u['id'] == $_SESSION['user']['id']): ?>
                            <small style="color:#64748b; font-style:italic;">Tài khoản hiện tại</small>
                        <?php else: ?>
                            <a href="index.php?controller=admin&action=toggleUser&id=<?= $u['id'] ?>" 
                               class="<?= ($u['is_active'] == 1) ? 'btn-table-danger' : 'btn-table-action' ?>"
                               onclick="return confirmAdminAction(event, 'Bạn có chắc muốn <?= ($u['is_active'] == 1) ? 'KHÓA' : 'MỞ KHÓA' ?> tài khoản này không?')">
                                <?= ($u['is_active'] == 1) ? 'Khóa tài khoản' : 'Mở khóa' ?>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>