<div class="book-card" data-book-id="<?= $book['id'] ?>">

    <!-- Nút yêu thích -->
    <?php 
        if (isset($_SESSION['user'])) {
            $cardWishlist = $_SESSION['user_wishlist'] ?? [];
        } else {
            $cardWishlist = isset($_COOKIE['wishlist']) ? json_decode($_COOKIE['wishlist'], true) : [];
        }
        $isFav = is_array($cardWishlist) && in_array($book['id'], $cardWishlist); 
    ?>
    <button class="wishlist-toggle-btn <?= $isFav ? 'active' : '' ?>" 
            onclick="toggleWishlist(<?= $book['id'] ?>, event)" 
            title="<?= $isFav ? 'Bỏ yêu thích' : 'Thêm vào yêu thích' ?>">
        <i class="<?= $isFav ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
    </button>

    <!-- Huy hiệu giảm giá đỏ (-10%, -15%) -->
    <?php if (!empty($book['original_price']) && $book['original_price'] > $book['sale_price']): ?>
        <?php $discount = round((($book['original_price'] - $book['sale_price']) / $book['original_price']) * 100); ?>
        <span class="discount-badge">- <?= $discount ?>%</span>
    <?php endif; ?>

    <!-- Ảnh bìa sách -->
    <a href="index.php?controller=book&action=detail&id=<?= $book['id'] ?>" class="book-thumb">
        <img src="<?= htmlspecialchars($book['cover_image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" onerror="this.src='https://placehold.co/240x340?text=No+Cover'">
        <?php if (isset($book['status']) && $book['status'] === 'out_of_stock'): ?>
            <div class="out-of-stock-label">HẾT HÀNG</div>
        <?php endif; ?>
    </a>

    <!-- Tên sách: hiện tooltip đầy đủ tên -->
    <h3 class="book-name">
        <a href="index.php?controller=book&action=detail&id=<?= $book['id'] ?>" title="<?= htmlspecialchars($book['title']) ?>">
            <?= htmlspecialchars($book['title']) ?>
        </a>
    </h3>

    <!-- Giá tiền -->
    <div class="book-price">
        <span class="sale-price"><?= number_format($book['sale_price'], 0, ',', '.') ?>đ</span>
        <?php if (!empty($book['original_price']) && $book['original_price'] > $book['sale_price']): ?>
            <span class="old-price"><?= number_format($book['original_price'], 0, ',', '.') ?>đ</span>
        <?php endif; ?>
    </div>
</div>