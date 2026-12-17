<?php
$tabNames = [
    'categories' => 'Thể loại sách',
    'authors'    => 'Tác giả',
    'publishers' => 'Nhà xuất bản',
    'tags'       => 'Thẻ (Tags)'
];
$currentLabel = $tabNames[$tab] ?? 'Danh mục';
?>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['admin_error'])): ?>
    <div class="admin-alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?></div>
<?php endif; ?>

<!-- 4 TAB CHUYỂN ĐỔI -->
<div class="admin-card" style="margin-bottom: 20px; padding: 15px 20px;">
    <div class="status-filter-tabs">
        <?php foreach ($tabNames as $key => $label): ?>
            <a href="index.php?controller=admin&action=catalog&tab=<?= $key ?>" 
               class="filter-tab <?= ($tab === $key) ? 'active' : '' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- BỐ CỤC 2 CỘT: FORM THÊM/SỬA BÊN TRÁI - BẢNG DANH SÁCH BÊN PHẢI -->
<div class="catalog-2col">
    <!-- CỘT TRÁI: FORM -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 id="catFormTitle">+ Thêm <?= mb_strtolower($currentLabel, 'UTF-8') ?> mới</h3>
        </div>
        <form action="index.php?controller=admin&action=catalog&tab=<?= $tab ?>" method="POST">
            <input type="hidden" name="table_name" value="<?= htmlspecialchars($tab) ?>">
            <input type="hidden" name="item_id" id="catItemId" value="0">

            <div class="af-group">
                <label>Tên <?= $currentLabel ?> <span style="color:#dc2626;">*</span></label>
                <input type="text" name="name" id="catItemName" required placeholder="Nhập tên...">
                <small style="color:#64748b; display:block; margin-top:4px;">Đường dẫn Slug sẽ được hệ thống tự động tạo.</small>
            </div>

            <?php if ($tab === 'authors'): ?>
                <div class="af-group">
                    <label>Tiểu sử tác giả</label>
                    <textarea name="bio" id="catItemBio" rows="4" placeholder="Giới thiệu ngắn về tác giả..."></textarea>
                </div>
            <?php endif; ?>

            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="submit" class="btn-update-order" id="catSubmitBtn">Thêm mới</button>
                <button type="button" class="btn-table-action" id="catCancelBtn" style="display:none;" onclick="resetCatForm()">Hủy sửa</button>
            </div>
        </form>
    </div>

    <!-- CỘT PHẢI: BẢNG DANH SÁCH -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Danh sách <?= $currentLabel ?> (<?= count($items) ?>)</h3>
        </div>
        <div style="max-height: 520px; overflow-y: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th>Tên</th>
                        <th>Slug</th>
                        <?php if ($tab === 'authors'): ?><th>Tiểu sử</th><?php endif; ?>
                        <th style="width: 130px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td>#<?= $it['id'] ?></td>
                                <td><strong><?= htmlspecialchars($it['name']) ?></strong></td>
                                <td><code class="slug-code"><?= htmlspecialchars($it['slug']) ?></code></td>
                                <?php if ($tab === 'authors'): ?>
                                    <td><small style="color:#64748b;"><?= htmlspecialchars(mb_strimwidth($it['bio'] ?? '', 0, 60, '...')) ?></small></td>
                                <?php endif; ?>
                                <td>
                                    <div style="display:flex; gap:6px;">
                                        <button type="button" class="btn-table-action" onclick='editCatItem(<?= json_encode($it) ?>)'>Sửa</button>
                                        <a href="index.php?controller=admin&action=deleteCatalog&tab=<?= $tab ?>&id=<?= $it['id'] ?>" 
                                           class="btn-table-danger" 
                                           onclick="return confirmAdminAction(event, 'Bạn có chắc muốn xóa mục này không?')">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; color:#94a3b8;">Chưa có dữ liệu.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editCatItem(item) {
    document.getElementById('catFormTitle').textContent = 'Đang sửa: ' + item.name;
    document.getElementById('catItemId').value = item.id;
    document.getElementById('catItemName').value = item.name;
    const bioEl = document.getElementById('catItemBio');
    if (bioEl) bioEl.value = item.bio || '';

    document.getElementById('catSubmitBtn').textContent = 'Lưu cập nhật';
    document.getElementById('catCancelBtn').style.display = 'inline-block';
    document.getElementById('catItemName').focus();
}

function resetCatForm() {
    document.getElementById('catFormTitle').textContent = '+ Thêm <?= mb_strtolower($currentLabel, 'UTF-8') ?> mới';
    document.getElementById('catItemId').value = 0;
    document.getElementById('catItemName').value = '';
    const bioEl = document.getElementById('catItemBio');
    if (bioEl) bioEl.value = '';

    document.getElementById('catSubmitBtn').textContent = 'Thêm mới';
    document.getElementById('catCancelBtn').style.display = 'none';
}
</script>