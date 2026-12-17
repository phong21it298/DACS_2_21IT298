<?php
//Chuẩn bị danh sách ảnh cho thư viện Gallery.
$galleryList = [];
//1. Ảnh bìa chính trên cùng (Luôn là Index 0).
if (!empty($book['cover_image'])) {
    $galleryList[] = [
        'url' => $book['cover_image'],
        'edition_id' => 0,
        'title' => 'Ảnh bìa chính'
    ];
}
//2. Ảnh các phiên bản (nếu có).
foreach ($editions as $ed) {
    if (!empty($ed['image_url'])) {
        if (!in_array($ed['image_url'], array_column($galleryList, 'url'))) {
            $galleryList[] = [
                'url' => $ed['image_url'],
                'edition_id' => $ed['id'],
                'title' => $ed['edition_name']
            ];
        }
    }
}
$totalGallery = count($galleryList);
?>
<main class="container product-detail-page">
    <!-- 1. BREADCRUMB ĐIỀU HƯỚNG -->
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <?php if (!empty($categories)): ?>
            <a href="index.php?controller=book&action=list&category_id=<?= $categories[0]['id'] ?>" class="breadcrumb-cat-link">
                <?= htmlspecialchars($categories[0]['name']) ?>
            </a> <span>/</span>
        <?php endif; ?>
        <span class="breadcrumb-current"><?= htmlspecialchars($book['title']) ?></span>
    </div>

    <!-- 2. KHU VỰC THÔNG TIN CHÍNH -->
    <div class="product-main-wrap">
        
        <!-- CỘT 1: THUMBNAIL (ẨN MŨI TÊN NẾU ÍT ẢNH, HIỆN KHI RÊ CHUỘT NẾU LIST DÀI) -->
        <div class="product-gallery-thumbs-wrapper <?= ($totalGallery > 4) ? 'can-scroll' : '' ?>">
            <?php if ($totalGallery > 4): ?>
                <button type="button" class="thumb-nav-btn up-btn" onclick="scrollThumbs(-1)">
                    <i class="fa-solid fa-angle-up"></i>
                </button>
            <?php endif; ?>

            <div class="product-gallery-thumbs" id="thumbContainer">
                <?php foreach ($galleryList as $index => $item): ?>
                    <div class="thumb-item <?= ($index === 0) ? 'active' : '' ?>" 
                         id="thumb-item-<?= $index ?>"
                         data-index="<?= $index ?>" 
                         data-url="<?= htmlspecialchars($item['url']) ?>" 
                         data-edition-id="<?= $item['edition_id'] ?>"
                         onclick="selectGalleryImage(<?= $index ?>, true)">
                        <img src="<?= htmlspecialchars($item['url']) ?>" alt="Thumb" onerror="this.src='https://placehold.co/75x100?text=No+Img'">
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalGallery > 4): ?>
                <button type="button" class="thumb-nav-btn down-btn" onclick="scrollThumbs(1)">
                    <i class="fa-solid fa-angle-down"></i>
                </button>
            <?php endif; ?>
        </div>

        <!-- CỘT 2: ẢNH LỚN + KÍNH LÚP NGOÀI -->
        <div class="product-image-container">
            <div class="main-image-box" id="zoomImageBox">
                <img id="mainDisplayImg" src="<?= htmlspecialchars($book['cover_image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" onclick="openLightbox()">
                <!-- Kính lúp rê chuột -->
                <div id="zoomLens" class="zoom-lens"></div>
                <!-- Tem giảm giá răng cưa -->
                <span id="detailDiscountBadge" class="discount-badge" style="display: none;"></span>
            </div>

            <!-- Khung zoom lớn nổi bên phải khi rê chuột -->
            <div id="zoomResultBox" class="zoom-result-window"></div>

            <!-- Thanh trạng thái Còn hàng / Hết hàng -->
            <div id="stockStatusBanner" class="stock-banner in-stock">CÒN HÀNG</div>
        </div>

        <!-- CỘT 3: THÔNG TIN CHI TIẾT SÁCH -->
        <div class="product-info-container">
            <div class="detail-title-row">
                <h1 class="detail-book-title"><?= htmlspecialchars($book['title']) ?></h1>
                <?php 
                    if (isset($_SESSION['user'])) {
                        $detailWishlist = $_SESSION['user_wishlist'] ?? [];
                    } else {
                        $detailWishlist = isset($_COOKIE['wishlist']) ? json_decode($_COOKIE['wishlist'], true) : [];
                    }
                    $isFav = is_array($detailWishlist) && in_array($book['id'], $detailWishlist); 
                ?>
                <button class="detail-heart-btn <?= $isFav ? 'active' : '' ?>" onclick="toggleWishlist(<?= $book['id'] ?>, event)">
                    <i class="<?= $isFav ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                </button>
            </div>

            <!-- Giá tiền & Tiết kiệm -->
            <div class="detail-price-box">
                <span id="detailSalePrice" class="detail-sale-price">0đ</span>
                <span id="detailOriginalPrice" class="detail-old-price">0đ</span>
                <span id="detailSavingText" class="detail-saving"></span>
            </div>

            <!-- 1. BẢNG THÔNG SỐ CĂN THẲNG HÀNG CHUẨN XÁC -->
            <div class="detail-specs-table">
                <div class="spec-row">
                    <!-- Cột 1: Tác giả, Năm xuất bản, Kích thước -->
                    <div class="spec-col">
                        <div class="spec-line">
                            <span class="spec-lbl">Tác giả</span>
                            <span class="spec-val">
                                <a href="index.php?controller=book&action=list&author_id=<?= $book['author_id'] ?>" class="spec-link" title="Xem tất cả sách của tác giả này">
                                    <?= htmlspecialchars($book['author_name']) ?>
                                </a>
                            </span>
                        </div>
                        <div class="spec-line">
                            <span class="spec-lbl">Năm xuất bản</span>
                            <span class="spec-val"><?= htmlspecialchars($book['publication_year'] ?? '2026') ?></span>
                        </div>
                        <div class="spec-line">
                            <span class="spec-lbl">Kích thước</span>
                            <span class="spec-val"><?= htmlspecialchars($book['dimensions'] ?? '13 x 18 cm') ?></span>
                        </div>
                    </div>

                    <!-- Cột 2: Nhà xuất bản, Hình thức -->
                    <div class="spec-col">
                        <div class="spec-line">
                            <span class="spec-lbl">Nhà xuất bản</span>
                            <span class="spec-val"><?= htmlspecialchars($book['publisher_name']) ?></span>
                        </div>
                        <div class="spec-line">
                            <span class="spec-lbl">Hình thức</span>
                            <span class="spec-val"><?= htmlspecialchars($book['cover_type'] ?? 'Bìa mềm') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tóm tắt nội dung -->
            <div class="detail-desc-box">
                <strong>Nội dung:</strong>
                <p><?= nl2br(htmlspecialchars($book['description'])) ?></p>
            </div>

            <!-- Dropdown chọn phiên bản -->
            <?php if (!empty($editions)): ?>
                <div class="detail-edition-select-wrap">
                    <label>Phiên Bản:</label>
                    <select id="editionSelector" onchange="onEditionChange(true)">
                        <?php foreach ($editions as $ed): ?>
                            <option value="<?= $ed['id'] ?>" 
                                    data-price="<?= $ed['sale_price'] ?>" 
                                    data-original="<?= $ed['original_price'] ?>" 
                                    data-status="<?= $ed['status'] ?>"
                                    data-stock="<?= $ed['stock_quantity'] ?>"
                                    data-img="<?= htmlspecialchars($ed['image_url'] ?? '') ?>">
                                <?= htmlspecialchars($ed['edition_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Chọn số lượng & Nút Thêm vào giỏ -->
            <div class="detail-action-row">
                <div class="quantity-control">
                    <button type="button" onclick="changeQty(-1)">-</button>
                    <input type="number" id="buyQuantity" value="1" min="1" readonly>
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
                <button type="button" id="addToCartBtn" class="add-to-cart-btn" onclick="handleAddToCart()">
                    THÊM VÀO GIỎ
                </button>
            </div>

            <!-- Danh mục & Tag -->
            <div class="detail-taxonomies">
                <p><strong>DANH MỤC:</strong> 
                    <?php foreach ($categories as $idx => $cat): ?>
                        <a href="index.php?controller=book&action=list&category_id=<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></a><?= ($idx < count($categories) - 1) ? ', ' : '' ?>
                    <?php endforeach; ?>
                </p>
                <p><strong>TAGS:</strong> 
                    <?php if (!empty($tags)): ?>
                        <?php foreach ($tags as $t): ?>
                            <a href="index.php?controller=book&action=list&tag_id=<?= $t['id'] ?>" class="tag-link"><?= htmlspecialchars($t['name']) ?></a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span>Đang cập nhật tag...</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- 3. SÁCH CÙNG TÁC GIẢ -->
    <section class="book-section">
        <div class="section-divider-title"><span>SÁCH CÙNG TÁC GIẢ</span></div>
        <?php if (!empty($authorBooks)): ?>
            <div class="book-carousel-wrapper">
                <button type="button" class="carousel-btn prev" onclick="slideCarousel(this, -1)" title="Trước"><i class="fa-solid fa-angle-left"></i></button>
                <div class="book-carousel-track">
                    <?php foreach ($authorBooks as $book): ?>
                        <div class="carousel-item">
                            <?php include 'views/book/_book_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="carousel-btn next" onclick="slideCarousel(this, 1)" title="Sau"><i class="fa-solid fa-angle-right"></i></button>
            </div>
        <?php else: ?>
            <p class="updating-text">Chúng tôi đang cập nhật</p>
        <?php endif; ?>
    </section>

    <!-- 4. SẢN PHẨM LIÊN QUAN -->
    <section class="book-section">
        <div class="section-divider-title"><span>SẢN PHẨM LIÊN QUAN</span></div>
        <?php if (!empty($relatedBooks)): ?>
            <div class="book-carousel-wrapper">
                <button type="button" class="carousel-btn prev" onclick="slideCarousel(this, -1)" title="Trước"><i class="fa-solid fa-angle-left"></i></button>
                <div class="book-carousel-track">
                    <?php foreach ($relatedBooks as $book): ?>
                        <div class="carousel-item">
                            <?php include 'views/book/_book_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="carousel-btn next" onclick="slideCarousel(this, 1)" title="Sau"><i class="fa-solid fa-angle-right"></i></button>
            </div>
        <?php else: ?>
            <p class="updating-text">Chúng tôi đang cập nhật</p>
        <?php endif; ?>
    </section>

    <!-- 5. SẢN PHẨM ĐÃ XEM GẦN ĐÂY -->
    <?php if (!empty($recentBooks)): ?>
        <section class="book-section">
            <div class="section-divider-title"><span>SẢN PHẨM ĐÃ XEM GẦN ĐÂY</span></div>
            <div class="book-carousel-wrapper">
                <button type="button" class="carousel-btn prev" onclick="slideCarousel(this, -1)" title="Trước"><i class="fa-solid fa-angle-left"></i></button>
                <div class="book-carousel-track">
                    <?php foreach ($recentBooks as $book): ?>
                        <div class="carousel-item">
                            <?php include 'views/book/_book_card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="carousel-btn next" onclick="slideCarousel(this, 1)" title="Sau"><i class="fa-solid fa-angle-right"></i></button>
            </div>
        </section>
    <?php endif; ?>
</main>

<!-- 6. POPUP LIGHTBOX PHÓNG TO TOÀN MÀN HÌNH -->
<div id="imageLightboxModal" class="lightbox-modal">
    <div class="lightbox-top-bar">
        <div class="lightbox-counter">Gallery (<span id="lightboxIndex">1</span> of <?= $totalGallery ?>)</div>
        <button class="lightbox-close-icon" onclick="closeLightbox()">&times;</button>
    </div>
    <div class="lightbox-main-viewer">
        <button class="lightbox-nav-arrow prev" onclick="navigateLightbox(-1)"><i class="fa-solid fa-angle-left"></i></button>
        <div class="lightbox-image-pan-box" id="lightboxPanBox" onclick="toggleLightboxZoom(event)">
            <img id="lightboxImg" src="" alt="Zoomable Image">
        </div>
        <button class="lightbox-nav-arrow next" onclick="navigateLightbox(1)"><i class="fa-solid fa-angle-right"></i></button>
    </div>
</div>

<!-- JAVASCRIPT XỬ LÝ LOGIC -->
<script>
const galleryData = <?= json_encode($galleryList) ?>;
let currentGalleryIndex = 0;
let isLightboxZoomed = false;

//1. CHỌN ẢNH TỪ CỘT THUMBNAIL (ĐỒNG BỘ 2 CHIỀU).
function selectGalleryImage(index, syncDropdown = false) {
    if (!galleryData[index]) return;
    currentGalleryIndex = index;
    document.getElementById('mainDisplayImg').src = galleryData[index].url;
    
    //Cập nhật viền xanh.
    document.querySelectorAll('.thumb-item').forEach((el, idx) => {
        el.classList.toggle('active', idx === index);
    });

    //Nếu người dùng chủ động click vào thumbnail phiên bản -> Đồng bộ dropdown.
    if (syncDropdown && galleryData[index].edition_id > 0) {
        const sel = document.getElementById('editionSelector');
        if (sel) {
            sel.value = galleryData[index].edition_id;
            onEditionChange(false); //Cập nhật giá nhưng không nhảy lại ảnh.
        }
    }
}

//2. KHI ĐỔI PHIÊN BẢN (XỬ LÝ MẶC ĐỊNH & CHUYỂN VIỀN XANH).
function onEditionChange(isUserAction = false) {
    const sel = document.getElementById('editionSelector');
    if (!sel) return;
    const opt = sel.options[sel.selectedIndex];

    const price = parseFloat(opt.dataset.price || 0);
    const original = parseFloat(opt.dataset.original || 0);
    const status = opt.dataset.status;
    const editionImg = opt.dataset.img;
    const selectedEdId = parseInt(opt.value);

    //Cập nhật giá bán & tiết kiệm.
    document.getElementById('detailSalePrice').textContent = price.toLocaleString('vi-VN') + 'đ';
    const oldPriceEl = document.getElementById('detailOriginalPrice');
    const savingEl = document.getElementById('detailSavingText');
    const badgeEl = document.getElementById('detailDiscountBadge');

    if (original > price) {
        oldPriceEl.style.display = 'inline-block';
        oldPriceEl.textContent = original.toLocaleString('vi-VN') + 'đ';
        savingEl.textContent = `(Bạn đã tiết kiệm được: ${(original - price).toLocaleString('vi-VN')}đ)`;
        badgeEl.style.display = 'flex';
        badgeEl.textContent = `- ${Math.round(((original - price) / original) * 100)}%`;
    } else {
        oldPriceEl.style.display = 'none';
        savingEl.textContent = '';
        badgeEl.style.display = 'none';
    }

    //Cập nhật trạng thái Còn hàng / Hết hàng.
    const banner = document.getElementById('stockStatusBanner');
    const addBtn = document.getElementById('addToCartBtn');
    const maxStock = parseInt(opt.dataset.stock || 0);
    const qtyInput = document.getElementById('buyQuantity');
    qtyInput.value = 1;
    qtyInput.setAttribute('max', maxStock);

    if (status === 'out_of_stock' || maxStock <= 0) {
        banner.textContent = 'HẾT HÀNG';
        banner.className = 'stock-banner out-of-stock';
        addBtn.disabled = true;
        addBtn.textContent = 'HẾT HÀNG';
    } else {
        banner.textContent = (status === 'pre_order' ? 'ĐẶT TRƯỚC' : 'CÒN HÀNG') + ` (Còn ${maxStock} sản phẩm)`;
        banner.className = 'stock-banner in-stock';
        addBtn.disabled = false;
        addBtn.textContent = 'THÊM VÀO GIỎ';
    }

    //CHỈ ĐỔI ẢNH KHI NGƯỜI DÙNG THỰC SỰ CHỦ ĐỘNG BẤM CHỌN MENU (Không đổi lúc vừa tải trang).
    if (isUserAction) {
        if (editionImg) {
            const foundIdx = galleryData.findIndex(item => item.url === editionImg || item.edition_id === selectedEdId);
            if (foundIdx !== -1) {
                selectGalleryImage(foundIdx, false);
            } else {
                document.getElementById('mainDisplayImg').src = editionImg;
            }
        } else {
            //Nếu phiên bản này null ảnh -> Về lại ảnh bìa chính trên cùng (Index 0).
            selectGalleryImage(0, false);
        }
    }
}

//Cho phép người dùng bấm lại chính phiên bản hiện tại mà vẫn kích hoạt đổi ảnh.
const editionSel = document.getElementById('editionSelector');
if (editionSel) {
    editionSel.addEventListener('click', function() {
        if (currentGalleryIndex === 0 && this.options[this.selectedIndex].dataset.img) {
            onEditionChange(true);
        }
    });
}

//3. CUỘN THUMBNAIL LÊN/XUỐNG.
function scrollThumbs(direction) {
    const container = document.getElementById('thumbContainer');
    container.scrollBy({ top: direction * 110, behavior: 'smooth' });
}

//4. KÍNH LÚP NGOÀI TRANG CHI TIẾT.
const zoomBox = document.getElementById('zoomImageBox');
const lens = document.getElementById('zoomLens');
const zoomResult = document.getElementById('zoomResultBox');
const mainImg = document.getElementById('mainDisplayImg');

zoomBox.addEventListener('mouseenter', function() {
    zoomResult.style.display = 'block';
    zoomResult.style.backgroundImage = `url('${mainImg.src}')`;
    zoomResult.style.backgroundSize = `${mainImg.width * 2.2}px ${mainImg.height * 2.2}px`;
});
zoomBox.addEventListener('mouseleave', function() {
    zoomResult.style.display = 'none';
    lens.style.display = 'none';
});
zoomBox.addEventListener('mousemove', function(e) {
    lens.style.display = 'block';
    const rect = zoomBox.getBoundingClientRect();
    let x = e.clientX - rect.left - (lens.offsetWidth / 2);
    let y = e.clientY - rect.top - (lens.offsetHeight / 2);
    if (x > zoomBox.offsetWidth - lens.offsetWidth) x = zoomBox.offsetWidth - lens.offsetWidth;
    if (x < 0) x = 0;
    if (y > zoomBox.offsetHeight - lens.offsetHeight) y = zoomBox.offsetHeight - lens.offsetHeight;
    if (y < 0) y = 0;
    lens.style.left = x + 'px';
    lens.style.top = y + 'px';
    zoomResult.style.backgroundPosition = `-${x * 2.2}px -${y * 2.2}px`;
});

//5. LIGHTBOX MODAL PHÓNG TO.
function openLightbox() {
    const modal = document.getElementById('imageLightboxModal');
    updateLightboxView();
    modal.classList.add('show');
}

function closeLightbox() {
    document.getElementById('imageLightboxModal').classList.remove('show');
    resetLightboxZoom();
}

function updateLightboxView() {
    const lbImg = document.getElementById('lightboxImg');
    lbImg.src = galleryData[currentGalleryIndex].url;
    document.getElementById('lightboxIndex').textContent = currentGalleryIndex + 1;
    resetLightboxZoom();
}

function navigateLightbox(direction) {
    currentGalleryIndex = (currentGalleryIndex + direction + galleryData.length) % galleryData.length;
    updateLightboxView();
    selectGalleryImage(currentGalleryIndex, false);
}

function toggleLightboxZoom(e) {
    const panBox = document.getElementById('lightboxPanBox');
    const lbImg = document.getElementById('lightboxImg');
    isLightboxZoomed = !isLightboxZoomed;

    if (isLightboxZoomed) {
        panBox.classList.add('zoomed');
        movePanZoom(e);
    } else {
        resetLightboxZoom();
    }
}

function resetLightboxZoom() {
    const panBox = document.getElementById('lightboxPanBox');
    const lbImg = document.getElementById('lightboxImg');
    isLightboxZoomed = false;
    panBox.classList.remove('zoomed');
    lbImg.style.transform = 'none';
}

document.getElementById('lightboxPanBox').addEventListener('mousemove', function(e) {
    if (isLightboxZoomed) {
        movePanZoom(e);
    }
});

function movePanZoom(e) {
    const box = document.getElementById('lightboxPanBox');
    const img = document.getElementById('lightboxImg');
    const rect = box.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;
    img.style.transformOrigin = `${x}% ${y}%`;
    img.style.transform = 'scale(2.2)';
}

function changeQty(delta) {
    const input = document.getElementById('buyQuantity');
    const max = parseInt(input.getAttribute('max')) || 999;
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) {
        val = max;
        showIvoryAlert('Phiên bản này hiện chỉ còn tối đa ' + max + ' sản phẩm trong kho!');
    }
    input.value = val;
}

//Khởi tạo trang: Mặc định luôn hiển thị ảnh bìa chính trên cùng (Index 0).
document.addEventListener('DOMContentLoaded', function() {
    onEditionChange(false); //Cập nhật giá của bản thường nhưng Không nhảy ảnh.
    selectGalleryImage(0, false); //Cố định ảnh bìa chính trên cùng lúc vừa vào trang.
});

// ===============================
// ĐIỀU KHIỂN THANH TRƯỢT CAROUSEL
// ===============================
function slideCarousel(btn, direction) {
    const wrapper = btn.closest('.book-carousel-wrapper');
    const track = wrapper.querySelector('.book-carousel-track');
    const firstItem = track.querySelector('.carousel-item');
    if (!firstItem) return;

    //Tính chính xác bước nhảy của 4 cuốn sách (kèm khoảng cách 20px giữa các cuốn).
    const itemWidth = firstItem.offsetWidth;
    const gap = 20; 
    const scrollAmount = (itemWidth + gap) * 4; //Nhảy đúng 4 cuốn mỗi lần bấm.

    track.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
}

function updateCarouselState(track) {
    const wrapper = track.closest('.book-carousel-wrapper');
    const prevBtn = wrapper.querySelector('.carousel-btn.prev');
    const nextBtn = wrapper.querySelector('.carousel-btn.next');

    if (!prevBtn || !nextBtn) return;

    //Nếu không có thanh cuộn (<= 4 cuốn) -> Ẩn hoàn toàn 2 nút.
    if (track.scrollWidth <= track.clientWidth + 10) {
        prevBtn.style.display = 'none';
        nextBtn.style.display = 'none';
        return;
    } else {
        prevBtn.style.display = 'flex';
        nextBtn.style.display = 'flex';
    }

    //Kịch bên trái -> Làm mờ và khóa nút Prev.
    if (track.scrollLeft <= 15) {
        prevBtn.classList.add('disabled');
    } else {
        prevBtn.classList.remove('disabled');
    }

    //Kịch bên phải -> Làm mờ và khóa nút Next.
    if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 15) {
        nextBtn.classList.add('disabled');
    } else {
        nextBtn.classList.remove('disabled');
    }
}

//Khởi chạy kiểm tra vị trí cuộn cho toàn bộ các thanh trượt.
document.querySelectorAll('.book-carousel-track').forEach(track => {
    track.addEventListener('scroll', () => updateCarouselState(track));
    setTimeout(() => updateCarouselState(track), 250);
});
window.addEventListener('resize', () => {
    document.querySelectorAll('.book-carousel-track').forEach(track => updateCarouselState(track));
});

//Xử lý thêm giỏ hàng.
function handleAddToCart() {
    const sel = document.getElementById('editionSelector');
    if (!sel) return;
    const editionId = sel.value;
    const qty = document.getElementById('buyQuantity').value;
    addToCartAjax(editionId, qty);
}
</script>