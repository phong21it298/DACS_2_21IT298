<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Danh sách tin nhắn liên hệ (<?= count($contacts) ?>)</h3>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Người gửi</th>
                <th>Nội dung thắc mắc / góp ý</th>
                <th>Ngày gửi</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($contacts)): ?>
                <?php foreach ($contacts as $ct): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($ct['name']) ?></strong><br>
                            <small style="color:#008744;"><?= htmlspecialchars($ct['email']) ?></small>
                        </td>
                        <td style="max-width: 400px; line-height: 1.5;"><?= nl2br(htmlspecialchars($ct['message'])) ?></td>
                        <td style="white-space: nowrap;"><?= date('d/m/Y H:i', strtotime($ct['created_at'])) ?></td>
                        <td>
                            <?php if ($ct['status'] === 'resolved'): ?>
                                <span class="status-pill badge-green">Đã xử lý</span>
                            <?php else: ?>
                                <span class="status-pill badge-orange">Chờ phản hồi</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <?php if ($ct['status'] === 'pending'): ?>
                                    <a href="index.php?controller=admin&action=resolveContact&id=<?= $ct['id'] ?>" class="btn-table-action">Đã xử lý</a>
                                <?php endif; ?>
                                <a href="index.php?controller=admin&action=deleteContact&id=<?= $ct['id'] ?>" 
                                   class="btn-table-danger" 
                                   onclick="return confirmAdminAction(event, 'Bạn có chắc muốn xóa tin nhắn liên hệ này không?')">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center; padding: 30px; color:#94a3b8;">Chưa có tin nhắn liên hệ nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>