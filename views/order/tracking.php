<main class="container tracking-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Kiểm tra đơn hàng</span>
    </div>

    <div class="tracking-box">
        <h1 class="tracking-title">KIỂM TRA ĐƠN HÀNG</h1>
        <p class="tracking-desc">Nhập Mã đơn hàng và Số điện thoại đặt hàng để tra cứu tình trạng xử lý & vận chuyển.</p>

        <form action="index.php" method="GET" class="tracking-form">
            <input type="hidden" name="controller" value="order">
            <input type="hidden" name="action" value="tracking">
            <input type="text" name="order_code" placeholder="Nhập Mã đơn hàng (VD: SP261210...)" value="<?= htmlspecialchars($_GET['order_code'] ?? '') ?>" required>
            <input type="text" name="phone" placeholder="Nhập Số điện thoại đặt hàng" maxlength="10" value="<?= htmlspecialchars($_GET['phone'] ?? '') ?>" required>
            <button type="submit">Kiểm tra đơn hàng</button>
        </form>

        <?php if (!empty($error)): ?>
            <div class="auth-alert-error" style="margin-top: 20px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($order): ?>
            <?php
                $statusMap = [
                    'pending'   => ['text' => 'Chờ xác nhận', 'color' => '#ea580c'],
                    'confirmed' => ['text' => 'Đang chuẩn bị hàng', 'color' => '#0284c7'],
                    'shipping'  => ['text' => 'Đang giao hàng', 'color' => '#2563eb'],
                    'completed' => ['text' => 'Giao thành công', 'color' => '#008744'],
                    'canceled'  => ['text' => 'Đã hủy', 'color' => '#dc2626']
                ];
                $st = $statusMap[$order['order_status']] ?? ['text' => 'Chờ xử lý', 'color' => '#475569'];
                $payMap = [
                  'unpaid'   => ['text' => 'Chưa thanh toán', 'color' => '#f59e0b'],
                  'paid'     => ['text' => 'Đã thanh toán', 'color' => '#008744'],
                  'refunded' => ['text' => 'Đã hoàn tiền', 'color' => '#64748b']
                ];
                $pm = $payMap[$order['payment_status']] ?? ['text' => 'Chưa thanh toán', 'color' => '#f59e0b'];
            ?>
            <div class="tracking-result-card">
                <div class="tr-header">
                    <div>
                        <strong>Đơn hàng #<?= htmlspecialchars($order['order_code']) ?></strong>
                        <span class="tr-date">Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                    </div>
                    <span class="tr-badge" style="background: <?= $st['color'] ?>;"><?= $st['text'] ?></span>
                </div>

                <div class="tr-meta-grid">
                    <div><strong>Người nhận:</strong> <?= htmlspecialchars($order['customer_name']) ?> (<?= htmlspecialchars($order['customer_phone']) ?>)</div>
                    <div><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['shipping_address']) ?></div>
                    <div><strong>Mã vận đơn (SPX):</strong> <span style="color:#2563eb; font-weight:700;"><?= htmlspecialchars($order['tracking_code']) ?></span></div>
                    <div><strong>Thanh toán:</strong> <?= $order['payment_method'] ?> - <span style="color: <?= $pm['color'] ?>; font-weight:700;"><?= $pm['text'] ?></span></div>
                </div>

                <table class="order-detail-table" style="margin-top: 15px;">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="od-col-product">
                                    <img src="<?= htmlspecialchars($item['book_image'] ?? '') ?>" alt="Book" onerror="this.src='https://placehold.co/55x75?text=Book'">
                                    <div>
                                        <div class="od-title"><?= htmlspecialchars($item['book_title']) ?></div>
                                        <div class="od-edition"><?= htmlspecialchars($item['edition_name']) ?></div>
                                    </div>
                                </td>
                                <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="text-align: right; margin-top: 15px; font-size: 16px;">
                    <strong>Tổng thanh toán: </strong>
                    <span style="color: #f97316; font-weight: 800; font-size: 18px;"><?= number_format($order['final_amount'], 0, ',', '.') ?>đ</span>
                </div>
            </div>
        <?php endif; ?>

        <div class="tracking-policy-note">
            <p style="color:#d0021b; font-weight:700; margin-bottom:6px;">Để hủy đơn hàng tại Website, quý khách vui lòng liên hệ Hotline: 03 xxxx xxxx hoặc Email: ivory@gmail.com.vn và cung cấp:</p>
            <p>- Mã đơn hàng</p>
            <p>- Số điện thoại đặt hàng</p>
            <p style="margin-top:8px; color:#64748b; font-size:13px;"><strong>Lưu ý:</strong> Đơn hàng chỉ có thể hủy khi chưa được đơn vị vận chuyển tiếp nhận.</p>
        </div>
    </div>
</main>