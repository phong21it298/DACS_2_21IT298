<main class="container checkout-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <a href="index.php?controller=cart&action=index">Giỏ hàng</a> <span>/</span>
        <span class="breadcrumb-current">Thanh toán</span>
    </div>

    <form action="index.php?controller=order&action=placeOrder" method="POST" id="checkoutForm" onsubmit="return validateCheckout()">
        <input type="hidden" name="applied_coupon" id="appliedCouponHidden" value="">
        <input type="hidden" name="customer_name" id="checkoutNameHidden" value="<?= htmlspecialchars($user['last_name'] . ' ' . $user['first_name']) ?>">

        <div class="checkout-layout-3col">
            <!-- CỘT 1: THÔNG TIN MUA HÀNG -->
            <div class="checkout-col col-info">
                <h3 class="checkout-heading"><i class="fa-regular fa-id-card"></i> Thông tin mua hàng</h3>

                <!-- Dropdown chọn từ Sổ địa chỉ -->
                <div class="floating-input-box select-box">
                    <label>Sổ địa chỉ</label>
                    <select id="addressBookSelector" onchange="fillAddressFromBook(this)">
                        <option value="new">-- Nhập địa chỉ khác --</option>
                        <?php foreach ($addresses as $idx => $addr): ?>
                            <option value="<?= $addr['id'] ?>" 
                                    data-name="<?= htmlspecialchars($addr['receiver_name']) ?>"
                                    data-phone="<?= htmlspecialchars($addr['receiver_phone']) ?>"
                                    data-detail="<?= htmlspecialchars($addr['address_detail']) ?>"
                                    data-province="<?= htmlspecialchars($addr['province']) ?>"
                                    data-ward="<?= htmlspecialchars($addr['ward']) ?>"
                                    <?= ($addr['is_default'] == 1) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($addr['receiver_name'] . ', ' . $addr['address_detail']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Email -->
                <div class="floating-input-box">
                    <label>Email</label>
                    <input type="email" name="customer_email" id="chkEmail" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <!-- Số điện thoại -->
                <div class="floating-input-box">
                    <label>Số điện thoại</label>
                    <input type="text" name="customer_phone" id="chkPhone" maxlength="10" value="<?= htmlspecialchars($user['phone']) ?>" required>
                </div>

                <!-- Địa chỉ chi tiết -->
                <div class="floating-input-box">
                    <label>Địa chỉ chi tiết</label>
                    <input type="text" name="address_detail" id="chkDetail" placeholder="Số nhà, tên đường..." required>
                </div>

                <!-- Tỉnh thành -->
                <div class="floating-input-box select-box">
                    <label>Tỉnh thành</label>
                    <select name="province" id="chkProvince" onchange="onCheckoutProvinceChange(this.value)" required>
                        <option value="" disabled selected hidden style="display:none;">Chọn Tỉnh/Thành</option>
                    </select>
                </div>

                <!-- Phường xã -->
                <div class="floating-input-box select-box">
                    <label>Phường xã</label>
                    <select name="ward" id="chkWard" required>
                        <option value="" disabled selected hidden style="display:none;">Chọn Phường/Xã</option>
                    </select>
                </div>

                <!-- Ghi chú (Đồng bộ từ Giỏ hàng sang) -->
                <div class="floating-input-box">
                    <label>Ghi chú</label>
                    <textarea name="order_note" rows="3" placeholder="Ghi chú giao hàng..."><?= htmlspecialchars($cartNote) ?></textarea>
                </div>
            </div>

            <!-- CỘT 2: VẬN CHUYỂN & PHƯƠNG THỨC THANH TOÁN -->
            <div class="checkout-col col-shipping-payment">
                <h3 class="checkout-heading"><i class="fa-solid fa-truck"></i> Vận chuyển</h3>
                <div class="shipping-option-box">
                    <label class="radio-card-option active">
                        <div class="radio-left">
                            <input type="radio" checked readonly>
                            <span>SPX - Chuẩn</span>
                        </div>
                        <strong id="chkShippingFeeText">0đ</strong>
                    </label>
                </div>

                <h3 class="checkout-heading" style="margin-top: 30px;"><i class="fa-regular fa-credit-card"></i> Phương thức thanh toán</h3>
                <div class="payment-options-list">
                    <label class="radio-card-option">
                        <div class="radio-left">
                            <input type="radio" name="payment_method" value="VIETQR">
                            <span>Thanh toán qua Viet QR</span>
                        </div>
                        <span class="vietqr-badge">VIET<span style="color:#d0021b;">QR</span></span>
                    </label>

                    <label class="radio-card-option">
                        <div class="radio-left">
                            <input type="radio" name="payment_method" value="COD" checked>
                            <span>Thu hộ (COD)</span>
                        </div>
                        <i class="fa-solid fa-money-bill-wave" style="color: #334155; font-size: 18px;"></i>
                    </label>
                </div>
            </div>

            <!-- CỘT 3: ĐƠN HÀNG & MÃ GIẢM GIÁ & TỔNG TIỀN -->
            <div class="checkout-col col-order-summary">
                <div class="summary-card-box">
                    <div class="summary-card-header">
                        Đơn hàng (<?= $cart['total_qty'] ?>) sản phẩm
                    </div>

                    <!-- Danh sách sản phẩm có thanh cuộn -->
                    <div class="summary-items-scroll">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="summary-item-row">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="Book">
                                <div class="summary-item-info">
                                    <div class="summary-item-title"><?= htmlspecialchars($item['title']) ?></div>
                                    <div class="summary-item-meta"><?= htmlspecialchars($item['edition_name']) ?></div>
                                    <div class="summary-item-meta">Số lượng: <?= $item['quantity'] ?></div>
                                </div>
                                <div class="summary-item-price"><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Ô Nhập mã giảm giá -->
                    <div class="coupon-apply-wrap">
                        <input type="text" id="couponCodeInput" placeholder="Nhập mã giảm giá (VD: IVORY10)">
                        <button type="button" onclick="applyCouponCode()">Áp dụng</button>
                    </div>
                    <div id="couponMessage" class="coupon-msg"></div>

                    <!-- Tính toán tiền -->
                    <div class="summary-calc-rows">
                        <div class="calc-row">
                            <span>Tạm tính</span>
                            <span class="calc-green"><?= number_format($cart['total_amount'], 0, ',', '.') ?>đ</span>
                        </div>
                        <div class="calc-row" id="discountRow" style="display: none;">
                            <span>Giảm giá (<span id="discountCodeLabel"></span>)</span>
                            <span class="calc-red" id="discountValText">-0đ</span>
                        </div>
                        <div class="calc-row">
                            <span>Phí vận chuyển</span>
                            <span class="calc-green" id="summaryShipText">0đ</span>
                        </div>
                    </div>

                    <div class="summary-final-row">
                        <div>
                            <div class="final-label">Tổng cộng</div>
                            <div class="tax-note">Đã bao gồm thuế <?= number_format(round($cart['total_amount'] - ($cart['total_amount'] / 1.05)), 0, ',', '.') ?>đ</div>
                        </div>
                        <div class="final-amount" id="summaryFinalTotal"><?= number_format($cart['total_amount'], 0, ',', '.') ?>đ</div>
                    </div>

                    <div class="summary-bottom-actions">
                        <a href="index.php?controller=cart&action=index" class="btn-back-cart"><i class="fa-solid fa-reply"></i> Quay về giỏ hàng</a>
                        <button type="submit" class="btn-place-order">ĐẶT HÀNG</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<script src="assets/js/vietnam_addresses.js?v=2"></script>
<script>
const subtotalAmount = <?= $cart['total_amount'] ?>;
let currentShippingFee = 0;
let currentDiscountAmount = 0;

const chkProvince = document.getElementById('chkProvince');
const chkWard     = document.getElementById('chkWard');

// Nạp 34 Tỉnh/Thành
Object.keys(vietnamAddresses).forEach(prov => {
    const opt = document.createElement('option');
    opt.value = prov;
    opt.textContent = prov;
    chkProvince.appendChild(opt);
});

function loadCheckoutWards(prov, selectedWard = '') {
    chkWard.innerHTML = '<option value="" disabled selected hidden style="display:none;">Chọn Phường/Xã</option>';
    if (prov && vietnamAddresses[prov]) {
        vietnamAddresses[prov].forEach(w => {
            const opt = document.createElement('option');
            opt.value = w;
            opt.textContent = w;
            if (w === selectedWard) opt.selected = true;
            chkWard.appendChild(opt);
        });
    }
}

// Tính phí ship SPX theo Tỉnh/Thành (Kho ở Đà Nẵng)
function calculateSpxFee(province) {
    if (!province) return 0;
    if (province.includes('Đà Nẵng')) return 13000;
    const nearby = ['Huế', 'Quảng Trị', 'Quảng Ngãi', 'Gia Lai', 'Khánh Hòa'];
    for (let p of nearby) {
        if (province.includes(p)) return 22000;
    }
    return 32000;
}

function onCheckoutProvinceChange(prov) {
    loadCheckoutWards(prov);
    currentShippingFee = calculateSpxFee(prov);
    updateCheckoutTotals();
}

function updateCheckoutTotals() {
    document.getElementById('chkShippingFeeText').textContent = currentShippingFee.toLocaleString('vi-VN') + 'đ';
    document.getElementById('summaryShipText').textContent    = currentShippingFee.toLocaleString('vi-VN') + 'đ';

    const final = Math.max(0, subtotalAmount + currentShippingFee - currentDiscountAmount);
    document.getElementById('summaryFinalTotal').textContent = final.toLocaleString('vi-VN') + 'đ';
}

// Tự động điền khi chọn từ Sổ địa chỉ
function fillAddressFromBook(selectEl) {
    const opt = selectEl.options[selectEl.selectedIndex];
    if (opt.value === 'new') {
        document.getElementById('chkPhone').value = '';
        document.getElementById('chkDetail').value = '';
        chkProvince.selectedIndex = 0;
        loadCheckoutWards('');
        currentShippingFee = 0;
        updateCheckoutTotals();
        return;
    }

    document.getElementById('checkoutNameHidden').value = opt.dataset.name;
    document.getElementById('chkPhone').value  = opt.dataset.phone;
    document.getElementById('chkDetail').value = opt.dataset.detail;
    
    chkProvince.value = opt.dataset.province;
    loadCheckoutWards(opt.dataset.province, opt.dataset.ward);
    currentShippingFee = calculateSpxFee(opt.dataset.province);
    updateCheckoutTotals();
}

// Áp dụng mã giảm giá qua AJAX
function applyCouponCode() {
    const code = document.getElementById('couponCodeInput').value.trim();
    const prov = chkProvince.value;
    const msgEl = document.getElementById('couponMessage');

    fetch('index.php?controller=order&action=applyCoupon', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `coupon_code=${encodeURIComponent(code)}&province=${encodeURIComponent(prov)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.valid) {
            currentDiscountAmount = parseFloat(data.discount);
            document.getElementById('appliedCouponHidden').value = data.code;
            document.getElementById('discountCodeLabel').textContent = data.code;
            document.getElementById('discountValText').textContent = '-' + currentDiscountAmount.toLocaleString('vi-VN') + 'đ';
            document.getElementById('discountRow').style.display = 'flex';
            msgEl.style.color = '#008744';
            msgEl.textContent = data.message;
        } else {
            currentDiscountAmount = 0;
            document.getElementById('appliedCouponHidden').value = '';
            document.getElementById('discountRow').style.display = 'none';
            msgEl.style.color = '#dc2626';
            msgEl.textContent = data.message;
        }
        updateCheckoutTotals();
    });
}

document.getElementById('chkPhone').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});

function validateCheckout() {
    const phone = document.getElementById('chkPhone').value.trim();
    if (!/^0[0-9]{9}$/.test(phone)) {
        showIvoryAlert('Vui lòng nhập số điện thoại hợp lệ (10 chữ số, bắt đầu bằng 0).');
        return false;
    }
    if (!chkProvince.value || !chkWard.value) {
        showIvoryAlert('Vui lòng chọn đầy đủ Tỉnh/Thành và Phường/Xã.');
        return false;
    }
    return true;
}

// Tự động điền sẵn địa chỉ mặc định khi mở trang
document.addEventListener('DOMContentLoaded', function() {
    const bookSel = document.getElementById('addressBookSelector');
    if (bookSel && bookSel.value !== 'new') {
        fillAddressFromBook(bookSel);
    }
});
</script>