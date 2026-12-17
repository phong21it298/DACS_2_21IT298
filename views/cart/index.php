<main class="container cart-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Giỏ hàng</span>
    </div>

    <h1 class="cart-page-title">GIỎ HÀNG CỦA BẠN</h1>

        <!-- HIỂN THỊ THÔNG BÁO LỖI (VÍ DỤ: CHẶN ADMIN THANH TOÁN) -->
        <?php if (isset($_SESSION['error_flash'])): ?>
            <div class="auth-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> 
                <?= $_SESSION['error_flash']; unset($_SESSION['error_flash']); ?>
            </div>
        <?php endif; ?>

    <div id="mainCartContainer">
        <?php if (!empty($cart['items'])): ?>
            <div class="cart-table-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Thông tin sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Tổng giá</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart['items'] as $item): ?>
                            <tr class="cart-row" data-edition-id="<?= $item['edition_id'] ?>">
                                <!-- Thông tin sản phẩm -->
                                <td class="col-product">
                                    <a href="index.php?controller=book&action=detail&id=<?= $item['book_id'] ?>" class="cart-item-img">
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="Book" onerror="this.src='https://placehold.co/85x115?text=Book'">
                                    </a>
                                    <div class="cart-item-details">
                                        <a href="index.php?controller=book&action=detail&id=<?= $item['book_id'] ?>" class="cart-item-title">
                                            <?= htmlspecialchars($item['title']) ?>
                                        </a>
                                        <div class="cart-item-edition"><?= htmlspecialchars($item['edition_name']) ?></div>
                                        <button type="button" class="cart-item-delete" onclick="removeCartPageItem(<?= $item['edition_id'] ?>)">Xóa</button>
                                    </div>
                                </td>

                                <!-- Đơn giá -->
                                <td class="col-unit-price">
                                    <div class="unit-sale-price"><?= number_format($item['sale_price'], 0, ',', '.') ?>đ</div>
                                    <?php if ($item['original_price'] > $item['sale_price']): ?>
                                        <div class="unit-old-price"><?= number_format($item['original_price'], 0, ',', '.') ?>đ</div>
                                        <span class="unit-discount-tag">-<?= $item['discount'] ?>%</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Số lượng -->
                                <td class="col-qty">
                                    <div class="cart-qty-box">
                                        <button type="button" onclick="updateCartPageQty(<?= $item['edition_id'] ?>, <?= $item['quantity'] - 1 ?>)">-</button>
                                        <input type="text" value="<?= $item['quantity'] ?>" readonly>
                                        <button type="button" onclick="updateCartPageQty(<?= $item['edition_id'] ?>, <?= $item['quantity'] + 1 ?>, <?= $item['stock_quantity'] ?>)">+</button>
                                    </div>
                                </td>

                                <!-- Tổng giá món -->
                                <td class="col-subtotal">
                                    <?= number_format($item['subtotal'], 0, ',', '.') ?>đ
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Khối Ghi chú & Tổng tiền -->
            <div class="cart-bottom-wrap">
                <div class="cart-note-box">
                    <label for="cartNoteInput"><strong>Ghi chú</strong></label>
                    <textarea id="cartNoteInput" placeholder="Ghi chú thêm cho đơn hàng (nếu có)..." oninput="saveCartNote(this.value)"><?= htmlspecialchars($cartNote) ?></textarea>
                    <a href="<?= htmlspecialchars($continueUrl) ?>" class="btn-continue-shopping">
                        <i class="fa-solid fa-reply"></i> Tiếp tục mua hàng
                    </a>
                </div>

                <div class="cart-summary-box">
                    <div class="summary-total-row">
                        Tổng tiền: <span class="summary-total-val" id="pageCartTotal"><?= number_format($cart['total_amount'], 0, ',', '.') ?>đ</span>
                    </div>
                    <?php if ($cart['total_savings'] > 0): ?>
                        <div class="summary-saving-row">
                            Tiết kiệm: <span id="pageCartSavings"><?= number_format($cart['total_savings'], 0, ',', '.') ?>đ</span>
                        </div>
                    <?php endif; ?>
                    <a href="index.php?controller=cart&action=proceedCheckout" class="btn-proceed-checkout">THANH TOÁN</a>
                </div>
            </div>

        <?php else: ?>
            <!-- Giỏ hàng trống -->
            <div class="cart-empty-state">
                <i class="fa-solid fa-bag-shopping"></i>
                <p>Không có sản phẩm nào trong giỏ hàng!</p>
                <a href="<?= htmlspecialchars($continueUrl) ?>" class="btn-continue-shopping">
                    <i class="fa-solid fa-reply"></i> Tiếp tục mua hàng
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function updateCartPageQty(editionId, newQty, maxStock = 999) {
    if (newQty <= 0) {
        removeCartPageItem(editionId);
        return;
    }
    if (newQty > maxStock) {
        showIvoryAlert('Số lượng đã đạt giới hạn tồn kho (chỉ còn ' + maxStock + ' sản phẩm)!');
        return;
    }
    fetch('index.php?controller=cart&action=update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `edition_id=${editionId}&quantity=${newQty}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.reload();
        }
    });
}

function removeCartPageItem(editionId) {
    fetch('index.php?controller=cart&action=remove', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `edition_id=${editionId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.reload();
        }
    });
}

let noteTimeout = null;
function saveCartNote(noteText) {
    clearTimeout(noteTimeout);
    noteTimeout = setTimeout(() => {
        fetch('index.php?controller=cart&action=saveNote', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'note=' + encodeURIComponent(noteText)
        });
    }, 300);
}
</script>