<main class="container catalog-page wishlist-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Sách yêu thích</span>
    </div>

    <div class="catalog-header" style="border-bottom: 2px solid #008744; padding-bottom: 10px;">
        <h1 class="catalog-title"><i class="fa-solid fa-heart" style="color: #d0021b;"></i> SÁCH YÊU THÍCH CỦA BẠN</h1>
        <span id="wishlistTotalText" style="color: #64748b; font-weight: 600;"><?= $totalBooks ?> cuốn sách</span>
    </div>

    <?php if (!empty($books)): ?>
        <div class="book-grid" style="margin-top: 30px;">
            <?php foreach ($books as $book): ?>
                <?php include 'views/book/_book_card.php'; ?>
            <?php endforeach; ?>
        </div>

        <!-- THANH PHÂN TRANG YÊU THÍCH -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php
                    $queryParams = $_GET;

                    //Nút Trang trước (< Trang trước).
                    if ($page > 1) {
                        $queryParams['page'] = $page - 1;
                        echo '<a href="index.php?' . http_build_query($queryParams) . '" class="page-btn"><i class="fa-solid fa-angle-left"></i> Trang trước</a>';
                    }
                ?>

                <!-- Các số trang có Tooltip Page 1, Page 2... -->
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
                        echo '<a href="index.php?' . http_build_query($queryParams) . '" class="page-btn">Trang sau <i class="fa-solid fa-angle-right"></i></a>';
                    }
                ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state">
            <i class="fa-regular fa-heart" style="color: #d0021b; font-size: 55px;"></i>
            <p style="margin-top: 15px;">Danh sách yêu thích của bạn đang trống.</p>
            <a href="index.php?controller=book&action=list" class="btn-back">Khám phá sách ngay</a>
        </div>
    <?php endif; ?>
</main>