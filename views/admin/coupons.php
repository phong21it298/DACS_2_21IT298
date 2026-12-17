<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['admin_error'])): ?>
    <div class="admin-alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?></div>
<?php endif; ?>

<!-- FORM TẠO MÃ GIẢM GIÁ MỚI -->
<div class="admin-card" style="margin-bottom: 20px;">
    <div class="admin-card-header">
        <h3><i class="fa-solid fa-ticket" style="color:#008744;"></i> Tạo mã giảm giá mới</h3>
    </div>

    <form action="index.php?controller=admin&action=coupons" method="POST" class="coupon-create-form">
        <div class="af-group">
            <label>Mã Code (Viết hoa) *</label>
            <input type="text" name="code" required placeholder="VD: SALE20" style="text-transform: uppercase;">
        </div>

        <div class="af-group">
            <label>Loại khuyến mãi *</label>
            <select name="discount_type" id="cpTypeSelect" onchange="toggleCouponValInput(this.value)">
                <option value="percent">Giảm theo Phần trăm (%)</option>
                <option value="fixed">Giảm Tiền mặt (VNĐ)</option>
                <option value="freeship">Miễn phí vận chuyển (Freeship)</option>
            </select>
        </div>

        <div class="af-group">
            <label id="cpValueLabel">Mức giảm (%) *</label>
            <input type="number" name="discount_value" id="cpValueInput" value="10" min="0" required>
        </div>

        <div class="af-group">
            <label>Đơn tối thiểu (VNĐ)</label>
            <input type="number" name="min_order_amount" value="100000" min="0" required>
        </div>

        <button type="submit" class="btn-update-order" style="height: 39px; margin-bottom: 14px;">+ Tạo mã</button>
    </form>
</div>

<!-- BẢNG DANH SÁCH MÃ GIẢM GIÁ -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Danh sách mã giảm giá hiện có</h3>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Mã Code</th>
                <th>Loại giảm</th>
                <th>Giá trị giảm</th>
                <th>Đơn tối thiểu</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($coupons)): ?>
                <?php foreach ($coupons as $c): ?>
                    <tr>
                        <td><span class="coupon-code-badge"><?= htmlspecialchars($c['code']) ?></span></td>
                        <td>
                            <?php
                                if ($c['discount_type'] === 'percent') echo 'Theo phần trăm (%)';
                                elseif ($c['discount_type'] === 'fixed') echo 'Tiền mặt trực tiếp';
                                else echo 'Miễn phí vận chuyển';
                            ?>
                        </td>
                        <td style="font-weight:700; color:#008744;">
                            <?php
                                if ($c['discount_type'] === 'percent') echo (int)$c['discount_value'] . '%';
                                elseif ($c['discount_type'] === 'fixed') echo number_format($c['discount_value'], 0, ',', '.') . 'đ';
                                else echo '100% Phí ship';
                            ?>
                        </td>
                        <td><?= number_format($c['min_order_amount'], 0, ',', '.') ?>đ</td>
                        <td>
                            <?php if ($c['is_active'] == 1): ?>
                                <span class="status-pill badge-green">Đang hoạt động</span>
                            <?php else: ?>
                                <span class="status-pill badge-red">Đã khóa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <a href="index.php?controller=admin&action=toggleCoupon&id=<?= $c['id'] ?>" class="btn-table-action">
                                    <?= ($c['is_active'] == 1) ? 'Tạm khóa' : 'Kích hoạt' ?>
                                </a>
                                <a href="index.php?controller=admin&action=deleteCoupon&id=<?= $c['id'] ?>" 
                                   class="btn-table-danger" 
                                   onclick="return confirmAdminAction(event, 'Bạn có chắc muốn xóa mã giảm giá này không?')">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center; color:#94a3b8;">Chưa có mã giảm giá nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function toggleCouponValInput(type) {
    const lbl = document.getElementById('cpValueLabel');
    const inp = document.getElementById('cpValueInput');
    if (type === 'percent') {
        lbl.textContent = 'Mức giảm (%) *';
        inp.disabled = false;
        inp.value = 10;
    } else if (type === 'fixed') {
        lbl.textContent = 'Số tiền giảm (VNĐ) *';
        inp.disabled = false;
        inp.value = 20000;
    } else {
        lbl.textContent = 'Mức giảm (Freeship)';
        inp.value = 0;
        inp.disabled = true;
    }
}
</script>