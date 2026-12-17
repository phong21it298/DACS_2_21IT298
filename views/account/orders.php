<main class="container account-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <a href="index.php?controller=account&action=index" class="breadcrumb-cat-link">Trang tài khoản</a> <span>/</span>
        <span class="breadcrumb-current">Trang đơn hàng</span>
    </div>

    <div class="account-layout">
        <?php include __DIR__ . '/_sidebar.php'; ?>

        <section class="account-content">
            <h2 class="account-section-title">ĐƠN HÀNG CỦA BẠN</h2>
            <table class="account-orders-table">
                <thead>
                    <tr>
                        <th>Đơn hàng</th>
                        <th>Ngày</th>
                        <th>Địa chỉ</th>
                        <th>Giá trị đơn hàng</th>
                        <th>TT thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php
                        $payLabels = [
                            'unpaid'   => ['Chưa thanh toán', '#f59e0b'],
                            'paid'     => ['Đã thanh toán', '#008744'],
                            'refunded' => ['Đã hoàn tiền', '#64748b']
                        ];
                        ?>
                        <?php foreach ($orders as $ord): ?>
                            <?php $pm = $payLabels[$ord['payment_status']] ?? ['Chưa thanh toán', '#f59e0b']; ?>
                            <tr>
                                <td>
                                    <a href="index.php?controller=order&action=detail&code=<?= urlencode($ord['order_code']) ?>" style="color: #008744; font-weight: 700; text-decoration: none;">
                                        #<?= htmlspecialchars($ord['order_code']) ?>
                                    </a>
                                </td>
                                <td><?= date('d/m/Y', strtotime($ord['created_at'])) ?></td>
                                <td><?= htmlspecialchars($ord['shipping_address']) ?></td>
                                <td><?= number_format($ord['final_amount'], 0, ',', '.') ?>đ</td>
                                <td style="color: <?= $pm[1] ?>; font-weight: 600;">
                                    <?= $pm[0] ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: left; color: #64748b; padding: 15px;">Không có đơn hàng nào.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
</main>