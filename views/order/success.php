<?php if ($order['payment_method'] === 'VIETQR' && $order['payment_status'] === 'paid'): ?>
    <!-- TRƯỜNG HỢP 1: THANH TOÁN VIETQR THÀNH CÔNG -->
    <main class="container status-center-page">
        <div class="status-icon-circle success">
            <i class="fa-solid fa-check"></i>
        </div>
        <h1 class="status-heading">THANH TOÁN THÀNH CÔNG</h1>
        <p class="status-subtext">Giao dịch thành công.</p>
        <p class="status-order-code">
            Mã đơn hàng 
            <a href="index.php?controller=order&action=detail&code=<?= urlencode($order['order_code']) ?>" class="link-order-code">
                <strong><?= htmlspecialchars($order['order_code']) ?></strong>
            </a>
        </p>

        <a href="index.php" class="btn-status-action">Tiếp tục mua hàng</a>
    </main>

<?php else: ?>
    <!-- TRƯỜNG HỢP 2: ĐẶT HÀNG COD THÀNH CÔNG -->
    <main class="container success-cod-page">
        <div class="success-cod-layout">
            <!-- CỘT TRÁI -->
            <div class="success-cod-left">
                <div class="cod-thank-header">
                    <div class="cod-check-icon"><i class="fa-solid fa-check"></i></div>
                    <div>
                        <h2>Cảm ơn bạn đã đặt hàng</h2>
                        <p style="font-size: 13.5px; color: #475569; margin-top: 4px;">
                            Mã đơn hàng: 
                            <a href="index.php?controller=order&action=detail&code=<?= urlencode($order['order_code']) ?>" class="link-order-code">
                                <strong>#<?= htmlspecialchars($order['order_code']) ?></strong>
                            </a>
                        </p>
                    </div>
                </div>

                <div class="cod-info-card">
                    <div class="cod-info-grid">
                        <div class="cod-grid-item">
                            <h4>Thông tin mua hàng</h4>
                            <p><?= htmlspecialchars($order['customer_name']) ?></p>
                            <p><?= htmlspecialchars($order['customer_email']) ?></p>
                            <p><?= htmlspecialchars($order['customer_phone']) ?></p>
                        </div>

                        <div class="cod-grid-item">
                            <h4>Địa chỉ nhận hàng</h4>
                            <p><?= htmlspecialchars($order['customer_name']) ?></p>
                            <p><?= htmlspecialchars($order['shipping_address']) ?></p>
                            <p><?= htmlspecialchars($order['customer_phone']) ?></p>
                        </div>

                        <div class="cod-grid-item">
                            <h4>Phương thức thanh toán</h4>
                            <p>Thu hộ (COD)</p>
                        </div>

                        <div class="cod-grid-item">
                            <h4>Phương thức vận chuyển</h4>
                            <p><?= htmlspecialchars($order['shipping_method']) ?></p>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 25px;">
                    <a href="index.php" class="btn-status-action">Tiếp tục mua hàng</a>
                </div>
            </div>

            <!-- CỘT PHẢI: CHI TIẾT ĐƠN -->
            <div class="success-cod-right">
                <div class="summary-card-box">
                    <div class="summary-card-header">
                        Đơn hàng 
                        <a href="index.php?controller=order&action=detail&code=<?= urlencode($order['order_code']) ?>" style="color: #008744;">
                            #<?= htmlspecialchars($order['order_code']) ?>
                        </a> (<?= array_sum(array_column($items, 'quantity')) ?> sản phẩm)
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
<?php endif; ?>