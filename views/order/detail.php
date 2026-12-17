<?php
$statusMap = [
    'pending'   => ['text' => 'Chờ xác nhận', 'color' => '#ea580c'],
    'confirmed' => ['text' => 'Đang chuẩn bị hàng', 'color' => '#0284c7'],
    'shipping'  => ['text' => 'Đang giao hàng', 'color' => '#2563eb'],
    'completed' => ['text' => 'Giao thành công', 'color' => '#008744'],
    'canceled'  => ['text' => 'Đã hủy', 'color' => '#dc2626']
];
$shipStatus = $statusMap[$order['order_status']] ?? ['text' => 'Chờ xử lý', 'color' => '#475569'];
$payStatusMap = [
    'unpaid'   => ['text' => 'Chưa thanh toán', 'color' => '#f59e0b'],
    'paid'     => ['text' => 'Đã thanh toán', 'color' => '#008744'],
    'refunded' => ['text' => 'Đã hoàn tiền', 'color' => '#64748b']
];
$payInfo = $payStatusMap[$order['payment_status']] ?? ['text' => 'Chưa thanh toán', 'color' => '#f59e0b'];
?>
<main class="container account-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <a href="index.php?controller=account&action=index" class="breadcrumb-cat-link">Trang tài khoản</a> <span>/</span>
        <a href="index.php?controller=account&action=orders" class="breadcrumb-cat-link">Trang đơn hàng</a> <span>/</span>
        <span class="breadcrumb-current">#<?= htmlspecialchars($order['order_code']) ?></span>
    </div>

    <div class="account-layout">
        <?php include __DIR__ . '/../account/_sidebar.php'; ?>

        <section class="account-content">
            <div class="order-detail-top">
                <h2 class="account-section-title" style="margin:0;">Chi tiết đơn hàng #<?= htmlspecialchars($order['order_code']) ?></h2>
                <span class="order-created-date">Ngày tạo: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
            </div>

            <div class="order-status-meta">
                <div>
                    <span>Trạng thái thanh toán: </span>
                    <strong style="color: <?= $payInfo['color'] ?>;">
                      <?= $payInfo['text'] ?>
                    </strong>
                    <?php if ($order['payment_method'] === 'VIETQR' && $order['payment_status'] === 'unpaid' && $order['order_status'] !== 'canceled'): ?>
                        <a href="index.php?controller=order&action=retryPayment&code=<?= urlencode($order['order_code']) ?>" class="btn-retry-inline">Thanh toán ngay</a>
                    <?php endif; ?>
                </div>
                <div>
                    <span>Trạng thái vận chuyển: </span>
                    <strong style="color: <?= $shipStatus['color'] ?>; font-style: italic;"><?= $shipStatus['text'] ?></strong>
                </div>
                <div style="width: 100%; margin-top: 6px;">
                    <span>Mã vận đơn: </span>
                    <strong style="color: #2563eb;"><?= htmlspecialchars($order['tracking_code'] ?? 'Đang cập nhật') ?></strong>
                </div>
            </div>

            <!-- 3 Hộp thông tin: Địa chỉ, Thanh toán, Ghi chú -->
            <div class="order-3-boxes">
                <div class="o-box">
                    <div class="o-box-title">ĐỊA CHỈ GIAO HÀNG</div>
                    <div class="o-box-content">
                        <p><strong><?= htmlspecialchars(mb_strtoupper($order['customer_name'], 'UTF-8')) ?></strong></p>
                        <p>Địa chỉ: <?= htmlspecialchars($order['shipping_address']) ?></p>
                        <p>Số điện thoại: <?= htmlspecialchars($order['customer_phone']) ?></p>
                    </div>
                </div>
                <div class="o-box">
                    <div class="o-box-title">THANH TOÁN</div>
                    <div class="o-box-content">
                        <p><?= ($order['payment_method'] === 'VIETQR') ? 'Chuyển khoản VietQR' : 'Thu hộ (COD)' ?></p>
                    </div>
                </div>
                <div class="o-box">
                    <div class="o-box-title">GHI CHÚ</div>
                    <div class="o-box-content">
                        <p><?= !empty($order['order_note']) ? htmlspecialchars($order['order_note']) : 'Không có ghi chú' ?></p>
                    </div>
                </div>
            </div>

            <!-- Bảng danh sách sách trong đơn -->
            <table class="order-detail-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Tổng giá</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="od-col-product">
                                <img src="<?= htmlspecialchars($item['book_image'] ?? '') ?>" alt="Book" onerror="this.src='https://placehold.co/65x90?text=Book'">
                                <div>
                                    <div class="od-title"><?= htmlspecialchars($item['book_title']) ?></div>
                                    <div class="od-edition"><?= htmlspecialchars($item['edition_name']) ?></div>
                                    <?php if (!empty($item['sku'])): ?>
                                        <div class="od-sku">Mã sản phẩm: <?= htmlspecialchars($item['sku']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="od-totals-wrap">
                <?php if ($order['discount_amount'] > 0): ?>
                    <div class="od-total-line">
                        <span>Giảm giá (<?= htmlspecialchars($order['coupon_code']) ?>)</span>
                        <span style="color:#dc2626;">-<?= number_format($order['discount_amount'], 0, ',', '.') ?>đ</span>
                    </div>
                <?php endif; ?>
                <div class="od-total-line">
                    <span>Phí vận chuyển</span>
                    <span><?= number_format($order['shipping_fee'], 0, ',', '.') ?>đ (<?= htmlspecialchars($order['shipping_method']) ?>)</span>
                </div>
                <div class="od-total-line final">
                    <span>Tổng tiền</span>
                    <span class="od-final-orange"><?= number_format($order['final_amount'], 0, ',', '.') ?>đ</span>
                </div>
            </div>
        </section>
    </div>
</main>