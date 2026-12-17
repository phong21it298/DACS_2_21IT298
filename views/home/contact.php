<main class="container contact-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Liên hệ</span>
    </div>

    <!-- 1. BẢN ĐỒ KHU VỰC CÔNG CỘNG (Đường Trần Hưng Đạo, Đà Nẵng - Không chỉ đích danh vị trí cụ thể) -->
    <div class="contact-map-box">
        <iframe 
            src="https://maps.google.com/maps?q=Đường+Trần+Hưng+Đạo,+Thành+phố+Đà+Nẵng&t=&z=15&ie=UTF8&iwloc=&output=embed" 
            width="100%" height="360" style="border:0; display:block;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>

    <!-- 2. BỐ CỤC 2 CỘT -->
    <div class="contact-2col-layout">
        <!-- CỘT TRÁI: FORM GỬI LIÊN HỆ -->
        <div class="contact-form-col">
            <p class="contact-intro-text">
                Nếu bạn có thắc mắc gì, có thể gửi yêu cầu cho chúng tôi, và chúng tôi sẽ liên lạc lại với bạn sớm nhất có thể.
            </p>

            <?php if (!empty($successMsg)): ?>
                <div class="auth-alert-success" style="text-align: left; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($successMsg) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?controller=home&action=contact" method="POST" class="contact-form" novalidate>
                <div class="form-input-wrap" style="margin-bottom: 16px;">
                    <input type="text" name="name" id="cntName" placeholder="Tên của bạn" value="<?= htmlspecialchars($old['name']) ?>" class="<?= isset($errors['name']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['name'] ?? '' ?></span>
                </div>

                <div class="form-input-wrap" style="margin-bottom: 16px;">
                    <input type="email" name="email" id="cntEmail" placeholder="Email của bạn" value="<?= htmlspecialchars($old['email']) ?>" class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['email'] ?? '' ?></span>
                </div>

                <div class="form-input-wrap" style="margin-bottom: 20px;">
                    <textarea name="message" id="cntMessage" rows="5" placeholder="Viết nội dung thắc mắc hoặc góp ý của bạn..." class="<?= isset($errors['message']) ? 'has-error' : '' ?>"><?= htmlspecialchars($old['message']) ?></textarea>
                    <span class="field-error-msg"><?= $errors['message'] ?? '' ?></span>
                </div>

                <button type="submit" class="btn-send-contact">Gửi liên hệ</button>
            </form>
        </div>

        <!-- CỘT PHẢI: CHÚNG TÔI Ở ĐÂY (Logo + Thông tin) -->
        <div class="contact-info-col">
            <h2 class="contact-heading-right">Chúng tôi ở đây</h2>
            
            <div class="contact-brand-logo">
                <img src="<?= htmlspecialchars($siteLogo) ?>" alt="IVORY Bookstore" onerror="this.src='https://placehold.co/180x65?text=LOGO'">
            </div>

            <ul class="contact-details-list">
                <li>
                    <span class="c-icon-box"><i class="fa-solid fa-location-dot"></i></span>
                    <span>Số 128 đường Trần Hưng Đạo, phường Điện Bàn Châu, thành phố Đà Nẵng</span>
                </li>
                <li>
                    <span class="c-icon-box"><i class="fa-solid fa-envelope"></i></span>
                    <span>ivory@gmail.com.vn</span>
                </li>
                <li>
                    <span class="c-icon-box"><i class="fa-solid fa-phone"></i></span>
                    <span>03 xxxx xxxx</span>
                </li>
            </ul>
        </div>
    </div>
</main>

<script>
//Kiểm tra báo đỏ tức thì khi rời chuột (blur) giống Đăng ký/Đăng nhập.
function setContactErr(el, msg) {
    const err = el.closest('.form-input-wrap').querySelector('.field-error-msg');
    if (msg) { el.classList.add('has-error'); err.textContent = msg; }
    else { el.classList.remove('has-error'); err.textContent = ''; }
}

document.getElementById('cntName').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) setContactErr(this, 'Vui lòng nhập tên của bạn.');
    else if (!/^[\p{L}\s]+$/u.test(val)) setContactErr(this, 'Tên chỉ được chứa chữ cái, không chứa số hoặc ký tự đặc biệt.');
    else setContactErr(this, '');
});

document.getElementById('cntEmail').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) setContactErr(this, 'Vui lòng nhập địa chỉ email.');
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) setContactErr(this, 'Địa chỉ email không đúng định dạng.');
    else setContactErr(this, '');
});

document.getElementById('cntMessage').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) setContactErr(this, 'Vui lòng nhập nội dung cần liên hệ.');
    else if (val.length < 10) setContactErr(this, 'Nội dung liên hệ phải có ít nhất 10 ký tự.');
    else setContactErr(this, '');
});
</script>