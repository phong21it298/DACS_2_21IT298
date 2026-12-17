<div class="admin-card">
    <!-- THANH LỌC TRẠNG THÁI & TÌM KIẾM -->
    <div class="orders-toolbar">
        <div class="status-filter-tabs">
            <?php
            $tabs = [
                ''          => 'Tất cả',
                'pending'   => 'Chờ xác nhận',
                'confirmed' => 'Đang chuẩn bị',
                'shipping'  => 'Đang giao',
                'completed' => 'Hoàn thành',
                'canceled'  => 'Đã hủy'
            ];
            foreach ($tabs as $key => $label):
            ?>
                <a href="index.php?controller=admin&action=orders&status=<?= $key ?>" 
                   class="filter-tab <?= ($status === $key) ? 'active' : '' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form action="index.php" method="GET" class="admin-search-form">
            <input type="hidden" name="controller" value="admin">
            <input type="hidden" name="action" value="orders">
            <?php if (!empty($status)): ?><input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>"><?php endif; ?>
            <input type="text" name="keyword" placeholder="Tìm Mã đơn, SĐT, Tên..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <!-- BẢNG DANH SÁCH ĐƠN HÀNG -->
    <table class="admin-table">
        <thead>
            <tr>
                <th>Mã đơn hàng</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Thanh toán</th>
                <th>Tổng cộng</th>
                <th>Trạng thái đơn</th>
                <th>Thao tác</th>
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
            $payLabels = [
              'unpaid'   => ['Chưa thanh toán', '#f59e0b'],
              'paid'     => ['Đã thanh toán', '#008744'],
              'refunded' => ['Đã hoàn tiền', '#64748b']
            ];
            ?>
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $ord): ?>
                    <?php $st = $stLabels[$ord['order_status']] ?? ['Khác', 'badge-gray']; ?>
                    <tr>
                        <td>
                            <strong style="color:#008744;">#<?= htmlspecialchars($ord['order_code']) ?></strong><br>
                            <small style="color:#64748b;"><?= htmlspecialchars($ord['tracking_code'] ?? '') ?></small>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($ord['customer_name']) ?></strong><br>
                            <small><?= htmlspecialchars($ord['customer_phone']) ?></small>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?></td>
                        <?php $pm = $payLabels[$ord['payment_status']] ?? ['Chưa thanh toán', '#f59e0b']; ?>
                        <td>
                            <span style="font-weight:600;"><?= $ord['payment_method'] ?></span><br>
                            <small style="color: <?= $pm[1] ?>; font-weight:700;">
                                <?= $pm[0] ?>
                            </small>
                        </td>
                        <td style="font-weight:700; color:#111;"><?= number_format($ord['final_amount'], 0, ',', '.') ?>đ</td>
                        <td><span class="status-pill <?= $st[1] ?>"><?= $st[0] ?></span></td>
                        <td>
                            <a href="index.php?controller=admin&action=orderDetail&code=<?= urlencode($ord['order_code']) ?>" class="btn-table-action">
                                Xem & Xử lý
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center; padding: 30px; color:#94a3b8;">Không tìm thấy đơn hàng nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- PHÂN TRANG (CÓ TRANG TRƯỚC / TRANG SAU & TOOLTIP PAGE X) -->
    <?php if ($totalPages > 1): ?>
        <div class="admin-pagination">
            <?php if ($page > 1): ?>
                <?php $qp = $_GET; $qp['page'] = $page - 1; ?>
                <a href="index.php?<?= http_build_query($qp) ?>" class="page-nav-btn"><i class="fa-solid fa-angle-left"></i> Trang trước</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php $qp = $_GET; $qp['page'] = $i; ?>
                <a href="index.php?<?= http_build_query($qp) ?>" class="page-num-btn <?= ($page == $i) ? 'active' : '' ?>" title="Page <?= $i ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <?php $qp = $_GET; $qp['page'] = $page + 1; ?>
                <a href="index.php?<?= http_build_query($qp) ?>" class="page-nav-btn">Trang sau <i class="fa-solid fa-angle-right"></i></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>