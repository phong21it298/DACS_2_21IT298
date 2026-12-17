<main class="container catalog-page">
    <!-- 1. BREADCRUMB (Bấm "Danh mục" sẽ hiện lại tất cả sản phẩm) -->
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span> 
        <a href="index.php?controller=book&action=list" class="breadcrumb-cat-link">Danh mục</a> <span>/</span> 
        <span class="breadcrumb-current"><?= htmlspecialchars($pageTitle) ?></span>
    </div>

    <div class="catalog-layout">
        <!-- 2. CỘT TRÁI: DANH MỤC THỂ LOẠI (SIDEBAR) -->
        <aside class="catalog-sidebar">
            <h3 class="sidebar-title">DANH MỤC</h3>
            <ul class="category-menu">
                <li class="<?= empty($categoryId) ? 'active' : '' ?>">
                    <a href="index.php?controller=book&action=list">Tất cả sản phẩm</a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li class="<?= ($categoryId == $cat['id']) ? 'active' : '' ?>">
                        <a href="index.php?controller=book&action=list&category_id=<?= $cat['id'] ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <!-- 3. CỘT PHẢI: TIÊU ĐỀ, BỘ LỌC VÀ LƯỚI SÁCH -->
        <section class="catalog-content">
            <div class="catalog-header">
                <h1 class="catalog-title"><?= htmlspecialchars($pageTitle) ?></h1>

                <!-- Dropdown sắp xếp -->
                <div class="sort-box">
                    <label for="sortSelect">Sắp xếp theo:</label>
                    <select id="sortSelect" onchange="changeSort(this.value)">
                        <option value="default" <?= ($sort === 'default' || empty($sort)) ? 'selected' : '' ?>>Mặc định</option>
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Tên: A-Z</option>
                        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Tên: Z-A</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Cũ nhất</option>
                    </select>
                </div>
            </div>

            <!-- Lưới sách: Mỗi trang đúng 2 hàng x 4 cột = 8 cuốn -->
            <?php if (!empty($books)): ?>
                <div class="book-grid">
                    <?php foreach ($books as $book): ?>
                        <?php include 'views/book/_book_card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <!-- 4. PHÂN TRANG (Chỉ hiện khi tổng số sách > 8) -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php
                            $queryParams = $_GET;
                            
                            //Nút Trang trước (< Trang trước).
                            if ($page > 1) {
                                $queryParams['page'] = $page - 1;
                                echo '<a href="index.php?' . http_build_query($queryParams) . '" class="page-btn prev-btn"><i class="fa-solid fa-angle-left"></i> Trang trước</a>';
                            }
                        ?>

                        <!-- Các số trang có Tooltip "Page 1", "Page 2"... khi rê chuột -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php
                                $queryParams['page'] = $i;
                                $pageUrl = 'index.php?' . http_build_query($queryParams);
                            ?>
                            <a href="<?= $pageUrl ?>" 
                               class="page-num <?= ($page == $i) ? 'active' : '' ?>" 
                               title="Page <?= $i ?>"><?= $i ?></a>
                        <?php endfor; ?>

                        <?php
                            //Nút Trang sau (Trang sau >).
                            if ($page < $totalPages) {
                                $queryParams['page'] = $page + 1;
                                echo '<a href="index.php?' . http_build_query($queryParams) . '" class="page-btn next-btn">Trang sau <i class="fa-solid fa-angle-right"></i></a>';
                            }
                        ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <p>Không có cuốn sách nào thuộc danh mục này.</p>
                    <a href="index.php?controller=book&action=list" class="btn-back">Xem tất cả sách</a>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<script>
function changeSort(sortVal) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}
</script>