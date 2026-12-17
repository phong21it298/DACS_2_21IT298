<main class="container home-page">
    <!-- 1. BANNER SLIDER CÓ NÚT BẤM QUA LẠI -->
    <section class="banner-slider">
        <div class="slider-wrapper">
            <!-- Banner 1 -->
            <div class="slider-item">
                <img src="<?= htmlspecialchars($siteSettings['banner_1'] ?? 'assets/images/banner1.jpg') ?>" onerror="this.src='https://placehold.co/1200x450/4A148C/ffffff?text=BANNER+1:+SÁCH+MỚI+THÁNG+10'">
            </div>
            <!-- Banner 2 -->
            <div class="slider-item">
                <img src="<?= htmlspecialchars($siteSettings['banner_2'] ?? 'assets/images/banner2.jpg') ?>" onerror="this.src='https://placehold.co/1200x450/008744/ffffff?text=BANNER+2:+KHUYẾN+MÃI+ĐẶC+BIỆT'">
            </div>
            <!-- Banner 3 -->
            <div class="slider-item">
                <img src="<?= htmlspecialchars($siteSettings['banner_3'] ?? 'assets/images/banner3.jpg') ?>" onerror="this.src='https://placehold.co/1200x450/B71C1C/ffffff?text=BANNER+3:+SỰ+KIỆN'">
            </div>
        </div>
        <!-- 2 nút mũi tên qua lại -->
        <button class="slider-arrow prev" onclick="manualMoveSlide(-1)"><i class="fa-solid fa-angle-left"></i></button>
        <button class="slider-arrow next" onclick="manualMoveSlide(1)"><i class="fa-solid fa-angle-right"></i></button>

        <!-- NÚT PLAY/PAUSE HÌNH VUÔNG ĐỘC LẬP -->
        <button id="sliderPlayPauseBtn" class="slider-square-btn" title="Dừng / Tiếp tục">
            <i class="fa-solid fa-pause"></i>
        </button>

        <!-- VẠCH TIẾN TRÌNH TRẢI DÀI SUỐT MÉP ĐÁY BANNER -->
        <div class="slider-progress-bottom-track">
            <div id="sliderProgressBar" class="slider-progress-bottom-fill"></div>
        </div>
    </section>

    <!-- 2. KHU VỰC: SÁCH MỚI -->
    <section class="book-section">
        <div class="section-header">
            <h2 class="section-title">SÁCH MỚI</h2>
            <a href="index.php?controller=book&action=list&filter=new" class="view-more">
                <i class="fa-solid fa-angle-right"></i> VIEW MORE
            </a>
        </div>
        <div class="book-grid">
            <?php if (!empty($newBooks)): ?>
                <?php foreach ($newBooks as $book): ?>
                    <?php include 'views/book/_book_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <!--  Tạm hiển thị demo (vì csdl chưa có sách) -->
                <p>Đang cập nhật sách mới...</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- 3. KHU VỰC: SÁCH NỔI BẬT -->
    <section class="book-section">
        <div class="section-header">
            <h2 class="section-title">SÁCH NỔI BẬT</h2>
            <a href="index.php?controller=book&action=list&filter=featured" class="view-more">
                <i class="fa-solid fa-angle-right"></i> VIEW MORE
            </a>
        </div>
        <div class="book-grid">
            <?php if (!empty($featuredBooks)): ?>
                <?php foreach ($featuredBooks as $book): ?>
                    <?php include 'views/book/_book_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Đang cập nhật sách nổi bật...</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- 4. KHU VỰC: SÁCH BÁN CHẠY -->
    <section class="book-section">
        <div class="section-header">
            <h2 class="section-title">SÁCH BÁN CHẠY</h2>
            <a href="index.php?controller=book&action=list&filter=bestseller" class="view-more">
                <i class="fa-solid fa-angle-right"></i> VIEW MORE
            </a>
        </div>
        <div class="book-grid">
            <?php if (!empty($bestsellerBooks)): ?>
                <?php foreach ($bestsellerBooks as $book): ?>
                    <?php include 'views/book/_book_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Đang cập nhật sách bán chạy...</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- JAVASCRIPT ĐIỀU KHIỂN SLIDER BANNER (TỰ CHUYỂN, TIẾN TRÌNH, DỪNG/PHÁT) -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slider-item');
    const totalSlides = slides.length;
    const slideDuration = 5000; // Thời gian mỗi slide: 5 giây.
    let slideTimer = null;
    let isPaused = false;

    const progressBar = document.getElementById('sliderProgressBar');
    const playPauseBtn = document.getElementById('sliderPlayPauseBtn');

    // Hàm cập nhật vị trí slide
    function updateSlidePosition() {
        document.querySelector('.slider-wrapper').style.transform = `translateX(-${currentSlide * 100}%)`;
        resetProgressBar();
    }

    // Đặt lại và chạy thanh tiến trình trắng
    function resetProgressBar() {
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';
        
        if (!isPaused) {
            // Cho trình duyệt kịp vẽ lại frame 0% rồi mới bắt đầu chuyển động
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    progressBar.style.transition = `width ${slideDuration}ms linear`;
                    progressBar.style.width = '100%';
                });
            });
        }
    }

    // Tự động chuyển tiếp
    function startAutoSlide() {
        clearTimeout(slideTimer);
        resetProgressBar();
        slideTimer = setTimeout(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlidePosition();
            startAutoSlide();
        }, slideDuration);
    }

    // Chuyển slide bằng tay khi bấm mũi tên
    function manualMoveSlide(step) {
        currentSlide = (currentSlide + step + totalSlides) % totalSlides;
        updateSlidePosition();
        if (!isPaused) {
            startAutoSlide();
        }
    }

    // Bấm nút Play / Pause
    playPauseBtn.addEventListener('click', function () {
        isPaused = !isPaused;
        if (isPaused) {
            clearTimeout(slideTimer);
            // Lấy độ dài hiện tại đóng băng lại
            const computedWidth = window.getComputedStyle(progressBar).width;
            progressBar.style.transition = 'none';
            progressBar.style.width = computedWidth;
            playPauseBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
        } else {
            playPauseBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
            startAutoSlide();
        }
    });

    // Bắt đầu chạy ngay khi mở trang
    if (totalSlides > 0) {
        updateSlidePosition();
        startAutoSlide();
    }
</script>