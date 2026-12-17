<main class="container vietqr-page">
    <div class="vietqr-layout">
        <!-- CỘT TRÁI: THÔNG TIN ĐƠN HÀNG & ĐỒNG HỒ ĐẾM NGƯỢC -->
        <div class="vietqr-left">
            <div class="vietqr-brand">
                <span class="v-red">V</span><span class="v-blue">IETQR</span>
            </div>

            <div class="vietqr-info-card">
                <div class="vq-header">Thông tin đơn hàng</div>

                <div class="vq-row">
                    <span>Giá trị đơn hàng</span>
                    <strong><?= number_format($order['total_amount'] + $order['shipping_fee'], 0, ',', '.') ?>đ</strong>
                </div>
                <?php if ($order['discount_amount'] > 0): ?>
                    <div class="vq-row">
                        <span>Giảm giá</span>
                        <strong style="color:#dc2626;">-<?= number_format($order['discount_amount'], 0, ',', '.') ?>đ</strong>
                    </div>
                <?php endif; ?>
                <div class="vq-row">
                    <span>Số tiền thanh toán</span>
                    <strong class="vq-amount-bold"><?= number_format($order['final_amount'], 0, ',', '.') ?>đ</strong>
                </div>

                <div class="vq-block">
                    <div class="vq-lbl">Mã giao dịch</div>
                    <div class="vq-val">TXN<?= substr($order['order_code'], 2) . date('Hi') ?></div>
                </div>

                <div class="vq-block">
                    <div class="vq-lbl">Nội dung</div>
                    <div class="vq-val">nxbivory.com.vn - Thanh toán đơn hàng #<?= htmlspecialchars($order['order_code']) ?></div>
                </div>

                <!-- Đồng hồ đếm ngược 8 phút -->
                <div class="vq-countdown-box">
                    <span>Giao dịch kết thúc trong</span>
                    <div class="vq-timer">
                        <span id="vqMinutes" class="time-digit">08</span> : 
                        <span id="vqSeconds" class="time-digit">00</span>
                    </div>
                </div>
            </div>

            <div class="vq-cancel-wrap">
                <a href="index.php?controller=order&action=paymentFailed&code=<?= urlencode($order['order_code']) ?>" class="vq-cancel-link">
                    <i class="fa-solid fa-xmark"></i> Hủy giao dịch
                </a>
            </div>
        </div>

        <!-- CỘT PHẢI: MÃ QR CODE & NÚT XÁC NHẬN DEMO -->
        <div class="vietqr-right">
            <h2 class="qr-title">QR Code</h2>
            <p class="qr-subtitle">Mở App Ngân hàng bất kỳ để quét mã thanh toán</p>

            <?php
                //Link tạo mã QR động chuẩn VietQR (Tự điền sẵn số tiền & nội dung).
                $qrUrl = "https://img.vietqr.io/image/MB-0328383979-compact2.png?amount=" . (int)$order['final_amount'] . "&addInfo=" . urlencode("Thanh toan " . $order['order_code']);
                //Ảnh dự phòng trường hợp chạy Offline không có mạng.
                $fallbackQr = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23fff' stroke='%23e2e8f0'/%3E%3Cpath d='M10 10h25v25H10zM15 15v15h15V15zM20 20h5v5h-5zM65 10h25v25H65zM70 15v15h15V15zM75 20h5v5h-5zM10 65h25v25H10zM15 70v15h15V70zM20 75h5v5h-5zM45 15h10v10H45zM45 45h15v15H45zM65 55h15v15H65zM45 75h10v15H45zM75 75h15v15H75z' fill='%23111'/%3E%3C/svg%3E";
            ?>
            <div class="qr-image-frame">
                <img src="<?= $qrUrl ?>" alt="VietQR Code" onerror="this.src='<?= $fallbackQr ?>'">
            </div>

            <!-- Nút giả lập xác nhận chuyển khoản thành công khi test trên Localhost -->
            <div class="demo-confirm-wrap">
                <a href="index.php?controller=order&action=confirmVietqr&code=<?= urlencode($order['order_code']) ?>" class="btn-confirm-paid">
                    <i class="fa-solid fa-check"></i> Tôi đã hoàn tất chuyển khoản (Xác nhận)
                </a>
            </div>
        </div>
    </div>
</main>

<script>
//Bộ đếm ngược 8 phút (480 giây) - Hết giờ tự chuyển sang trang Thanh toán thất bại.
let timeLeft = 8 * 60;
const minEl = document.getElementById('vqMinutes');
const secEl = document.getElementById('vqSeconds');

const vqInterval = setInterval(function() {
    timeLeft--;
    if (timeLeft <= 0) {
        clearInterval(vqInterval);
        window.location.href = 'index.php?controller=order&action=paymentFailed&code=<?= urlencode($order['order_code']) ?>';
        return;
    }
    const mins = Math.floor(timeLeft / 60);
    const secs = timeLeft % 60;
    minEl.textContent = mins < 10 ? '0' + mins : mins;
    secEl.textContent = secs < 10 ? '0' + secs : secs;
}, 1000);
</script>