<!-- 4 THẺ THỐNG KÊ NHANH -->
<div class="stats-grid-4">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-sack-dollar"></i></div>
        <div class="stat-info">
            <span class="stat-label">Doanh thu ghi nhận</span>
            <h3 class="stat-value"><?= number_format($stats['revenue'], 0, ',', '.') ?>đ</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa-solid fa-clock-rotate-left"></i></div>
        <div class="stat-info">
            <span class="stat-label">Đơn chờ xác nhận</span>
            <h3 class="stat-value"><?= $stats['pending'] ?> đơn</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-book"></i></div>
        <div class="stat-info">
            <span class="stat-label">Tổng số đầu sách</span>
            <h3 class="stat-value"><?= $stats['books'] ?> cuốn</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa-solid fa-user-group"></i></div>
        <div class="stat-info">
            <span class="stat-label">Khách hàng đăng ký</span>
            <h3 class="stat-value"><?= $stats['customers'] ?> người</h3>
        </div>
    </div>
</div>

<!-- 2 CỘT DỮ LIỆU CHÍNH -->
<div class="dashboard-2col">
    <!-- CỘT TRÁI: 5 ĐƠN HÀNG MỚI NHẤT -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Đơn hàng mới nhất</h3>
            <a href="index.php?controller=admin&action=orders" class="card-more-link">Xem tất cả &rarr;</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stLabels = [
                    'pending'   => ['Chờ xác nhận', 'badge-orange'],
                    'confirmed' => ['Đang chuẩn bị', 'badge-sky'],
                    'shipping'  => ['Đang giao', 'badge-blue'],
                    'completed' => ['Hoàn thành', 'badge-green'],
                    'canceled'  => ['Đã hủy', 'badge-red']
                ];
                ?>
                <?php if (!empty($recentOrders)): ?>
                    <?php foreach ($recentOrders as $ord): ?>
                        <?php $st = $stLabels[$ord['order_status']] ?? ['Khác', 'badge-gray']; ?>
                        <tr>
                            <td>
                                <a href="index.php?controller=admin&action=orderDetail&code=<?= urlencode($ord['order_code']) ?>" class="link-code">
                                    #<?= htmlspecialchars($ord['order_code']) ?>
                                </a>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($ord['customer_name']) ?></strong><br>
                                <small style="color:#64748b;"><?= htmlspecialchars($ord['customer_phone']) ?></small>
                            </td>
                            <td style="color:#008744; font-weight:700;"><?= number_format($ord['final_amount'], 0, ',', '.') ?>đ</td>
                            <td><span class="status-pill <?= $st[1] ?>"><?= $st[0] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center; color:#94a3b8;">Chưa có đơn hàng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- CỘT PHẢI: CẢNH BÁO TỒN KHO & TOP BÁN CHẠY -->
    <div class="dashboard-right-stack">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fa-solid fa-triangle-exclamation" style="color:#d0021b;"></i> Sắp hết hàng (&le; 5 cuốn)</h3>
            </div>
            <ul class="mini-list scrollable-stock-list">
            <ul class="mini-list">
                <?php if (!empty($lowStockBooks)): ?>
                    <?php foreach ($lowStockBooks as $lb): ?>
                        <li>
                            <div class="ml-info">
                                <strong><?= htmlspecialchars($lb['title']) ?></strong>
                                <small><?= htmlspecialchars($lb['edition_name']) ?></small>
                            </div>
                            <span class="stock-pill <?= $lb['stock_quantity'] == 0 ? 'zero' : 'low' ?>">
                                Còn <?= $lb['stock_quantity'] ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li style="color:#64748b;">Tất cả sách đều còn dồi dào trong kho.</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="admin-card" style="margin-top: 20px;">
            <div class="admin-card-header">
                <h3><i class="fa-solid fa-fire" style="color:#f97316;"></i> Top 5 Sách bán chạy</h3>
            </div>
            <ul class="mini-list">
                <?php foreach ($topSelling as $tb): ?>
                    <li>
                        <span class="ml-title"><?= htmlspecialchars($tb['title']) ?></span>
                        <strong style="color:#008744; font-size:13px;"><?= number_format($tb['sold_quantity']) ?> đã bán</strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>