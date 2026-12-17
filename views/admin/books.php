<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="orders-toolbar">
        <a href="index.php?controller=admin&action=bookForm" class="btn-update-order" style="text-decoration: none;">
            <i class="fa-solid fa-plus"></i> Thêm sách mới
        </a>

        <form action="index.php" method="GET" class="admin-search-form">
            <input type="hidden" name="controller" value="admin">
            <input type="hidden" name="action" value="books">
            <input type="text" name="keyword" placeholder="Tìm tên sách, tác giả..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Ảnh bìa</th>
                <th>Tên sách</th>
                <th>Tác giả / NXB</th>
                <th>Giá thấp nhất</th>
                <th>Tổng kho</th>
                <th>Hiển thị</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($books)): ?>
                <?php foreach ($books as $b): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($b['cover_image']) ?>" alt="Cover" style="width:48px; height:68px; object-fit:contain; border:1px solid #e2e8f0;" onerror="this.src='https://placehold.co/48x68?text=Book'">
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($b['title']) ?></strong><br>
                            <small style="color:#64748b;"><?= $b['edition_count'] ?> phiên bản &bull; Đã bán <?= $b['sold_quantity'] ?></small>
                        </td>
                        <!-- 1. Tác giả & NXB luôn nằm gọn trên 1 hàng -->
                        <td style="white-space: nowrap;">
                            <span><?= htmlspecialchars($b['author_name']) ?></span><br>
                            <small style="color:#64748b;">NXB <?= htmlspecialchars($b['publisher_name']) ?></small>
                        </td>
                        <td style="color:#008744; font-weight:700; white-space: nowrap;">
                            <?= $b['min_price'] ? number_format($b['min_price'], 0, ',', '.') . 'đ' : 'Chưa có giá' ?>
                        </td>
                        <!-- 2. Tổng kho đồng nhất 1 hàng (510 cuốn, 0 cuốn) -->
                        <td>
                            <span class="stock-pill <?= ($b['total_stock'] <= 5) ? ($b['total_stock'] == 0 ? 'zero' : 'low') : 'ok' ?>">
                                <?= $b['total_stock'] ?> cuốn
                            </span>
                        </td>
                        <!-- 3. Hiển thị: Dùng flex + gap để Mới và Nổi bật không dính vào nhau -->
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                                <?php if ($b['is_new']): ?><span class="status-pill badge-green" style="font-size:11px;">Mới</span><?php endif; ?>
                                <?php if ($b['is_featured']): ?><span class="status-pill badge-orange" style="font-size:11px;">Nổi bật</span><?php endif; ?>
                            </div>
                        </td>
                        <!-- 4. Thao tác: Căn giữa dọc, nút Sửa ở trên & Phiên bản ở dưới cân đối -->
                        <td>
                            <div style="display:flex; gap:8px; align-items:center;">
                                <a href="index.php?controller=admin&action=bookForm&id=<?= $b['id'] ?>" class="btn-table-action" style="text-align:center; line-height:1.35;">
                                    Sửa &amp;<br>Phiên bản
                                </a>
                                <a href="index.php?controller=admin&action=deleteBook&id=<?= $b['id'] ?>" class="btn-table-danger" onclick="return confirmAdminAction(event, 'Xóa sách này sẽ xóa toàn bộ các phiên bản liên quan. Bạn có chắc muốn xóa không?')">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center; padding:30px; color:#94a3b8;">Không tìm thấy cuốn sách nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- 5. PHÂN TRANG (CÓ TRANG TRƯỚC / TRANG SAU & TOOLTIP PAGE X) -->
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