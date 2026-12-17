<!-- CHÂN TRANG FOOTER -->
    <footer class="main-footer">
        <div class="container footer-wrap">
            <!-- Cột 1: Thông tin kết nối -->
            <div class="footer-col col-contact">
                <h3 class="footer-title">KẾT NỐI VỚI CHÚNG TÔI</h3>
                <div class="contact-box">
                    <p><i class="fa-solid fa-location-dot"></i> Số 128 đường Trần Hưng Đạo, phường Điện Bàn Châu, thành phố Đà Nẵng</p>
                    <p><i class="fa-solid fa-phone"></i> Hotline: 03 xxxx xxxx</p>
                    <p><i class="fa-solid fa-envelope"></i> Email: ivory@gmail.com.vn</p>
                </div>
            </div>

            <!-- Cột 2: Chính sách -->
            <div class="footer-col col-policy">
                <h3 class="footer-title">CHÍNH SÁCH</h3>
                <div class="policy-box">
                    <ul>
                        <li><a href="index.php?controller=home&action=policy&page=privacy">Chính sách bảo mật</a></li>
                        <li><a href="index.php?controller=home&action=policy&page=payment">Chính sách thanh toán</a></li>
                        <li><a href="index.php?controller=home&action=policy&page=shipping">Chính sách vận chuyển</a></li>
                        <li><a href="index.php?controller=home&action=policy&page=return">Chính sách đổi trả</a></li>
                        <li><a href="index.php?controller=home&action=policy&page=cancel">Hướng dẫn hủy đơn</a></li>
                        <li><a href="index.php?controller=home&action=policy&page=terms">Điều khoản dịch vụ</a></li>
                        <li><a href="index.php?controller=home&action=policy&page=faq">Câu hỏi thường gặp</a></li>
                    </ul>
                </div>
            </div>

            <!-- Cột 3: Logo thương hiệu & Mạng xã hội -->
            <div class="footer-col col-brand">
                <div class="footer-logo">
                    <img src="<?= htmlspecialchars($siteLogo) ?>" alt="Logo" onerror="this.src='https://placehold.co/160x60?text=LOGO'">
                </div>
                <div class="social-links">
                    <a href="#" class="social-btn fb"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-btn yt"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- NÚT CUỘN LÊN ĐẦU TRANG NỔI (FLOATING BACK TO TOP) -->
    <button id="backToTopBtn" class="floating-top-btn" title="Lên đầu trang">
        <i class="fa-solid fa-angle-up"></i>
    </button>

    <!-- HỘP THÔNG BÁO TOAST YÊU THÍCH -->
    <div id="toastNotification" class="toast-box">
        <button class="toast-close" onclick="closeToast()">&times;</button>
        <h4 id="toastTitle" class="toast-title">Thông báo</h4>
        <p id="toastMessage" class="toast-msg"></p>
    </div>

    <!-- Script điều khiển Banner & Nút cuộn trang -->
    <script>

        //Script Nút cuộn lên đầu trang: Ẩn khi ở đỉnh, hiện khi cuộn xuống.
        const topBtn = document.getElementById("backToTopBtn");
        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                topBtn.classList.add("show");
            } else {
                topBtn.classList.remove("show");
            }
        });

        topBtn.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>

    <!-- 2. Script AJAX Yêu thích & Toast thông báo -->
    <script>
    function toggleWishlist(bookId, event) {
        if (event) event.preventDefault();

        fetch('index.php?controller=book&action=toggleWishlist', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'book_id=' + bookId
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                //1. Cập nhật số lượng trái tim ở Header.
                const badge = document.querySelector('.wishlist-btn .badge');
                if (badge) badge.textContent = data.count;

                //2. Đổi icon trái tim trên các thẻ sách.
                const btns = document.querySelectorAll(`[data-book-id="${bookId}"] .wishlist-toggle-btn, .detail-heart-btn`);
                btns.forEach(btn => {
                    if (data.action === 'added') {
                        btn.classList.add('active');
                        btn.querySelector('i').className = 'fa-solid fa-heart';
                    } else {
                        btn.classList.remove('active');
                        btn.querySelector('i').className = 'fa-regular fa-heart';
                    }
                });

                //3. NẾU ĐANG Ở TRANG SÁCH YÊU THÍCH -> BIẾN MẤT VÀ TỰ ĐỘNG ĐẨY SÁCH TRANG SAU LÊN.
                if (window.location.search.includes('action=wishlist') && data.action === 'removed') {
                    const card = document.querySelector(`.book-card[data-book-id="${bookId}"]`);
                    if (card) {
                        //Hiệu ứng mờ dần và thu nhỏ.
                        card.style.transition = 'all 0.35s ease';
                        card.style.transform = 'scale(0.8)';
                        card.style.opacity = '0';

                        //Sau 0.35s: Tải lại để PHP tự bốc sách trang sau bù vào và xóa thanh phân trang thừa.
                        setTimeout(() => {
                            window.location.reload();
                        }, 350);
                    }
                }

                //4. Hiện Toast thông báo.
                showToast(data.action);
            }
        });
    }

    function showToast(action) {
        const toast = document.getElementById('toastNotification');
        const title = document.getElementById('toastTitle');
        const msg = document.getElementById('toastMessage');

        if (action === 'added') {
            toast.className = 'toast-box toast-success show';
            title.textContent = 'Tuyệt vời';
            //Thông báo ngắn gọn súc tích.
            msg.textContent = 'Bạn vừa thêm 1 sản phẩm vào mục yêu thích thành công.';
        } else {
            toast.className = 'toast-box toast-info show';
            title.textContent = 'Thông báo';
            msg.textContent = 'Bạn vừa bỏ sản phẩm ra khỏi mục yêu thích.';
        }

        setTimeout(closeToast, 4000);
    }

    function closeToast() {
        document.getElementById('toastNotification').classList.remove('show');
    }
    </script>

    <!-- POPUP MODAL: SẢN PHẨM ĐÃ ĐƯỢC THÊM VÀO GIỎ HÀNG -->
    <div id="addCartSuccessModal" class="custom-modal" onclick="closeAddCartModal(event)">
        <div class="custom-modal-box add-cart-modal-box">
            <div class="add-cart-modal-header">
                <span>SẢN PHẨM ĐÃ ĐƯỢC THÊM VÀO GIỎ HÀNG</span>
                <button type="button" onclick="closeAddCartModal()" class="add-cart-close">&times;</button>
            </div>
            <div class="add-cart-modal-body">
                <div class="add-cart-product-row">
                    <img id="modalCartImg" src="" alt="Book">
                    <div class="add-cart-product-info">
                        <h3 id="modalCartTitle"></h3>
                        <p id="modalCartEdition" class="modal-edition-name"></p>
                        <p class="modal-price-line">
                            <strong id="modalCartSalePrice"></strong>
                            <span id="modalCartOldPrice" class="modal-old-price"></span>
                        </p>
                        <p><strong>Số lượng:</strong> <span id="modalCartQty"></span></p>
                    </div>
                </div>
                <div class="add-cart-summary-info">
                    <p class="summary-green">GIỎ HÀNG CỦA BẠN ĐANG CÓ <span id="modalTotalCartQty" class="num-orange">0</span> SẢN PHẨM</p>
                    <p class="summary-val-line">Giá trị đơn hàng: <span id="modalTotalCartAmount" class="num-orange">0đ</span></p>
                </div>
                <div class="add-cart-modal-footer">
                    <button type="button" class="btn-continue-modal" onclick="closeAddCartModal()">
                        <i class="fa-solid fa-reply"></i> Tiếp tục mua hàng
                    </button>
                    <a href="index.php?controller=cart&action=index" class="btn-view-cart-modal">Xem giỏ hàng</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL THÔNG BÁO CHUNG THƯƠNG HIỆU IVORY BOOKSTORE -->
    <div id="ivoryAlertModal" class="custom-modal" onclick="if(event.target === this) closeIvoryAlert()">
        <div class="custom-modal-box confirm-modal-box">
            <div class="confirm-modal-header">IVORY Bookstore</div>
            <div class="confirm-modal-body" id="ivoryAlertMessage">Thông báo</div>
            <div class="confirm-modal-footer">
                <button type="button" class="btn-confirm-ok" onclick="closeIvoryAlert()">OK</button>
            </div>
        </div>
    </div>

    <script>

    //Hàm bật/tắt thông báo IVORY Bookstore.
    function showIvoryAlert(message) {
        document.getElementById('ivoryAlertMessage').textContent = message;
        document.getElementById('ivoryAlertModal').classList.add('show');
    }

    function closeIvoryAlert() {
        document.getElementById('ivoryAlertModal').classList.remove('show');
    }

    //1. Gọi AJAX Thêm vào giỏ hàng.
    function addToCartAjax(editionId, qty) {
        fetch('index.php?controller=cart&action=add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `edition_id=${editionId}&quantity=${qty}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                //Cập nhật Mini-Cart & Badge Header.
                refreshHeaderMiniCart(data.cart);
                //Hiển thị Popup.
                showAddCartModal(data.added_item, data.cart);
            } else {
                showIvoryAlert(data.message || 'Không thể thêm vào giỏ hàng.');
            }
        });
    }

    //2. Xóa nhanh từ Mini-Cart trên Header.
    function removeCartItem(editionId) {
        fetch('index.php?controller=cart&action=remove', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `edition_id=${editionId}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                if (window.location.search.includes('controller=cart')) {
                    window.location.reload();
                } else {
                    refreshHeaderMiniCart(data.cart);
                }
            }
        });
    }

    //3. Cập nhật lại giao diện Mini-Cart & Badge Header không cần tải lại trang.
    function refreshHeaderMiniCart(cart) {
        document.getElementById('headerCartBadge').textContent = cart.total_qty;
        document.getElementById('headerCartCountText').textContent = cart.total_qty + ' sản phẩm';
        document.getElementById('miniCartCount').textContent = cart.total_qty;

        const body = document.getElementById('miniCartBody');
        if (cart.items.length === 0) {
            body.innerHTML = `
                <div class="mini-cart-empty">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <p>Không có sản phẩm nào trong giỏ hàng!</p>
                    <a href="index.php?controller=book&action=list" class="btn-continue-mini"><i class="fa-solid fa-reply"></i> Tiếp tục mua hàng</a>
                </div>`;
            return;
        }

        let itemsHtml = '<div class="mini-cart-items-scroll">';
        cart.items.forEach(item => {
            itemsHtml += `
                <div class="mini-cart-item">
                    <img src="${item.image}" alt="Book" onerror="this.src='https://placehold.co/60x85?text=Book'">
                    <div class="mini-cart-item-info">
                        <a href="index.php?controller=book&action=detail&id=${item.book_id}" class="mini-cart-title">${item.title}</a>
                        <div class="mini-cart-meta">${item.edition_name}</div>
                        <div class="mini-cart-meta">Số lượng: ${item.quantity}</div>
                        <div class="mini-cart-price">Giá/sp: <span>${Number(item.sale_price).toLocaleString('vi-VN')}đ</span></div>
                    </div>
                    <button type="button" class="mini-cart-remove" onclick="removeCartItem(${item.edition_id})" title="Xóa khỏi giỏ">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                </div>`;
        });
        itemsHtml += '</div>';
        itemsHtml += `
            <div class="mini-cart-footer">
                <div class="mini-cart-total">Tổng tiền: <span id="miniCartTotal">${Number(cart.total_amount).toLocaleString('vi-VN')}đ</span></div>
                <div class="mini-cart-actions">
                    <a href="index.php?controller=cart&action=index" class="btn-mini-view">XEM GIỎ HÀNG</a>
                    <a href="index.php?controller=cart&action=proceedCheckout" class="btn-mini-checkout">THANH TOÁN</a>
                </div>
            </div>`;
        body.innerHTML = itemsHtml;
    }

    //4. Mở / Đóng Modal Popup Thêm giỏ hàng.
    function showAddCartModal(item, cart) {
        if (!item) return;
        document.getElementById('modalCartImg').src = item.image;
        document.getElementById('modalCartTitle').textContent = item.title;
        document.getElementById('modalCartEdition').textContent = item.edition_name.toUpperCase();
        document.getElementById('modalCartSalePrice').textContent = Number(item.sale_price).toLocaleString('vi-VN') + 'đ';
        
        const oldEl = document.getElementById('modalCartOldPrice');
        if (item.original_price > item.sale_price) {
            oldEl.style.display = 'inline';
            oldEl.textContent = Number(item.original_price).toLocaleString('vi-VN') + 'đ';
        } else {
            oldEl.style.display = 'none';
        }

        document.getElementById('modalCartQty').textContent = item.just_added_qty;
        document.getElementById('modalTotalCartQty').textContent = cart.total_qty;
        document.getElementById('modalTotalCartAmount').textContent = Number(cart.total_amount).toLocaleString('vi-VN') + 'đ';

        document.getElementById('addCartSuccessModal').classList.add('show');
    }

    function closeAddCartModal(e) {
        if (!e || e.target.id === 'addCartSuccessModal' || e.target.classList.contains('add-cart-close') || e.target.closest('.btn-continue-modal')) {
            document.getElementById('addCartSuccessModal').classList.remove('show');
        }
    }
    </script>
</body>
</html>