<div style="margin-bottom: 18px;">
    <a href="index.php?controller=admin&action=orders" class="btn-back-list">
        <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách đơn hàng
    </a>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success">
        <i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?>
    </div>
<?php endif; ?>

<!-- KHỐI DUYỆT & CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG -->
<div class="admin-card" style="margin-bottom: 20px; border-left: 4px solid #008744;">
    <form action="index.php?controller=admin&action=updateOrder" method="POST" class="order-process-form">
        <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code']) ?>">

        <div class="process-field">
            <label>Trạng thái xử lý & Vận chuyển:</label>
            <select name="order_status">
                <option value="pending" <?= $order['order_status'] === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
                <option value="confirmed" <?= $order['order_status'] === 'confirmed' ? 'selected' : '' ?>>Đang chuẩn bị hàng</option>
                <option value="shipping" <?= $order['order_status'] === 'shipping' ? 'selected' : '' ?>>Đang giao hàng (SPX)</option>
                <option value="completed" <?= $order['order_status'] === 'completed' ? 'selected' : '' ?>>Giao thành công</option>
                <option value="canceled" <?= $order['order_status'] === 'canceled' ? 'selected' : '' ?>>Đã hủy (Hoàn kho)</option>
            </select>
        </div>

        <div class="process-field">
            <label>Trạng thái thanh toán:</label>
            <select name="payment_status">
                <option value="unpaid" <?= $order['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
                <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
                <option value="refunded" <?= $order['payment_status'] === 'refunded' ? 'selected' : '' ?>>Đã hoàn tiền</option>
            </select>
        </div>

        <button type="submit" class="btn-update-order">
            <i class="fa-solid fa-floppy-disk"></i> Lưu cập nhật
        </button>
    </form>
    <p style="font-size: 12.5px; color: #64748b; margin-top: 10px;">
        <i class="fa-solid fa-circle-info"></i> Nếu chuyển đơn sang trạng thái <em>"Đã hủy"</em>, hệ thống sẽ tự động cộng hoàn trả lại số lượng sách vào kho!
    </p>
</div>

<!-- 3 HỘP THÔNG TIN CHI TIẾT -->
<div class="admin-card" style="margin-bottom: 20px;">
    <div class="detail-3-cols">
        <div>
            <h4>THÔNG TIN KHÁCH HÀNG</h4>
            <p><strong>Người nhận:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
            <p><strong>SĐT:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
            <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
        </div>
        <div>
            <h4>VẬN CHUYỂN & THANH TOÁN</h4>
            <p><strong>Mã vận đơn:</strong> <span style="color:#2563eb; font-weight:700;"><?= htmlspecialchars($order['tracking_code']) ?></span></p>
            <p><strong>Đơn vị:</strong> <?= htmlspecialchars($order['shipping_method']) ?></p>
            <p><strong>Thanh toán:</strong> <?= $order['payment_method'] ?></p>
            <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
        </div>
        <div>
            <h4>GHI CHÚ TỪ KHÁCH HÀNG</h4>
            <p style="background:#f8fafc; padding:10px; border-radius:4px; border:1px solid #e2e8f0; min-height:70px;">
                <?= !empty($order['order_note']) ? htmlspecialchars($order['order_note']) : '<em>Không có ghi chú</em>' ?>
            </p>
        </div>
    </div>
</div>

<!-- BẢNG SẢN PHẨM TRONG ĐƠN -->
<div class="admin-card">
    <h3 style="margin-bottom: 15px; font-size: 16px;">Danh sách sản phẩm đặt mua</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>SKU</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td style="display:flex; gap:12px; align-items:center;">
                        <img src="<?= htmlspecialchars($it['book_image'] ?? '') ?>" alt="Book" style="width:50px; height:68px; object-fit:contain; border:1px solid #e2e8f0;" onerror="this.src='https://placehold.co/50x68?text=Book'">
                        <div>
                            <strong><?= htmlspecialchars($it['book_title']) ?></strong><br>
                            <small style="color:#64748b;"><?= htmlspecialchars($it['edition_name']) ?></small>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($it['sku'] ?? '---') ?></td>
                    <td><?= number_format($it['price'], 0, ',', '.') ?>đ</td>
                    <td><strong><?= $it['quantity'] ?></strong></td>
                    <td style="color:#008744; font-weight:700;"><?= number_format($it['subtotal'], 0, ',', '.') ?>đ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="admin-order-summary">
        <div>Tạm tính: <strong><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</strong></div>
        <?php if ($order['discount_amount'] > 0): ?>
            <div>Giảm giá (<?= htmlspecialchars($order['coupon_code']) ?>): <strong style="color:#dc2626;">-<?= number_format($order['discount_amount'], 0, ',', '.') ?>đ</strong></div>
        <?php endif; ?>
        <div>Phí vận chuyển: <strong><?= number_format($order['shipping_fee'], 0, ',', '.') ?>đ</strong></div>
        <div class="aos-final">Tổng thanh toán: <span><?= number_format($order['final_amount'], 0, ',', '.') ?>đ</span></div>
    </div>
</div>