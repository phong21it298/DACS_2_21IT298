<main class="container retry-page">
    <div class="retry-layout-2col">
        <!-- CỘT TRÁI: THÔNG TIN ĐƠN & CHỌN LẠI PHƯƠNG THỨC THANH TOÁN -->
        <div class="retry-left">
            <div class="retry-info-box">
                <div class="retry-info-block">
                    <h3>Thông tin mua hàng</h3>
                    <p><?= htmlspecialchars($order['customer_name']) ?></p>
                    <p><?= htmlspecialchars($order['customer_email']) ?></p>
                    <p><?= htmlspecialchars($order['customer_phone']) ?></p>
                </div>

                <div class="retry-info-block">
                    <h3>Địa chỉ nhận hàng</h3>
                    <p><?= htmlspecialchars($order['customer_name']) ?></p>
                    <p><?= htmlspecialchars($order['shipping_address']) ?></p>
                    <p><?= htmlspecialchars($order['customer_phone']) ?></p>
                </div>

                <div class="retry-info-block" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
                    <h3>Phương thức vận chuyển</h3>
                    <p><?= htmlspecialchars($order['shipping_method']) ?> &bull; <?= number_format($order['shipping_fee'], 0, ',', '.') ?>đ</p>
                </div>
            </div>

            <form action="index.php?controller=order&action=processRetry" method="POST" class="retry-method-form">
                <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code']) ?>">
                <h3 class="retry-sub-title">Chọn phương thức thanh toán khác</h3>

                <div class="payment-options-list">
                    <label class="radio-card-option">
                        <div class="radio-left">
                            <input type="radio" name="payment_method" value="VIETQR" checked>
                            <span>Thanh toán qua Viet QR</span>
                        </div>
                        <span class="vietqr-badge">VIET<span style="color:#d0021b;">QR</span></span>
                    </label>

                    <label class="radio-card-option">
                        <div class="radio-left">
                            <input type="radio" name="payment_method" value="COD">
                            <span>Thu hộ (COD)</span>
                        </div>
                        <i class="fa-solid fa-money-bill-wave" style="color: #334155; font-size: 18px;"></i>
                    </label>
                </div>

                <div style="text-align: center; margin-top: 25px;">
                    <button type="submit" class="btn-retry-submit">THANH TOÁN</button>
                </div>
            </form>
        </div>

        <!-- CỘT PHẢI: TÓM TẮT ĐƠN HÀNG -->
        <div class="retry-right">
            <div class="summary-card-box">
                <div class="summary-card-header">
                    Đơn hàng (<?= array_sum(array_column($items, 'quantity')) ?>) sản phẩm
                </div>

                <div class="summary-items-scroll">
                    <?php foreach ($items as $item): ?>
                        <div class="summary-item-row">
                            <img src="<?= htmlspecialchars($item['book_image'] ?? '') ?>" alt="Book" onerror="this.src='https://placehold.co/55x75?text=Book'">
                            <div class="summary-item-info">
                                <div class="summary-item-title"><?= htmlspecialchars($item['book_title']) ?></div>
                                <div class="summary-item-meta"><?= htmlspecialchars($item['edition_name']) ?></div>
                                <div class="summary-item-meta">Số lượng: <?= $item['quantity'] ?></div>
                            </div>
                            <div class="summary-item-price"><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-calc-rows">
                    <div class="calc-row">
                        <span>Tạm tính</span>
                        <span class="calc-green"><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</span>
                    </div>
                    <?php if ($order['discount_amount'] > 0): ?>
                        <div class="calc-row">
                            <span>Giảm giá</span>
                            <span class="calc-red">-<?= number_format($order['discount_amount'], 0, ',', '.') ?>đ</span>
                        </div>
                    <?php endif; ?>
                    <div class="calc-row">
                        <span>Phí vận chuyển</span>
                        <span class="calc-green"><?= number_format($order['shipping_fee'], 0, ',', '.') ?>đ</span>
                    </div>
                </div>

                <div class="summary-final-row">
                    <div>
                        <div class="final-label">Tổng cộng</div>
                        <div class="tax-note">Đã bao gồm thuế <?= number_format(round($order['total_amount'] - ($order['total_amount'] / 1.05)), 0, ',', '.') ?>đ</div>
                    </div>
                    <div class="final-amount"><?= number_format($order['final_amount'], 0, ',', '.') ?>đ</div>
                </div>
            </div>
        </div>
    </div>
</main>