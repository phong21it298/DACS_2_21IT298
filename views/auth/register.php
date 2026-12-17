<main class="container auth-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Đăng ký tài khoản</span>
    </div>

    <div class="auth-box">
        <div class="auth-header">
            <h2>TẠO MỘT TÀI KHOẢN</h2>
        </div>

        <form action="index.php?controller=auth&action=register" method="POST" class="auth-form" id="registerForm" novalidate>
            <?php if (!empty($errors['general'])): ?>
                <div class="auth-alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <!-- Họ -->
            <div class="form-group-row">
                <label class="form-label">Họ<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="text" name="last_name" id="regLastName" placeholder="Nhập Họ" value="<?= htmlspecialchars($old['lastName'] ?? '') ?>" class="<?= isset($errors['last_name']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['last_name'] ?? '' ?></span>
                </div>
            </div>

            <!-- Tên -->
            <div class="form-group-row">
                <label class="form-label">Tên<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="text" name="first_name" id="regFirstName" placeholder="Nhập Tên" value="<?= htmlspecialchars($old['firstName'] ?? '') ?>" class="<?= isset($errors['first_name']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['first_name'] ?? '' ?></span>
                </div>
            </div>

            <!-- Số điện thoại (Chặn gõ chữ) -->
            <div class="form-group-row">
                <label class="form-label">Số điện thoại<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="text" name="phone" id="regPhone" placeholder="Nhập Số điện thoại (10 chữ số)" maxlength="10" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" class="<?= isset($errors['phone']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['phone'] ?? '' ?></span>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group-row">
                <label class="form-label">Email<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="email" name="email" id="regEmail" placeholder="Nhập Địa chỉ Email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['email'] ?? '' ?></span>
                </div>
            </div>

            <!-- Mật khẩu -->
            <div class="form-group-row">
                <label class="form-label">Mật khẩu<span class="req">*</span></label>
                <div class="form-input-wrap has-eye">
                    <input type="password" name="password" id="regPassword" placeholder="Nhập Mật khẩu (tối thiểu 8 ký tự, 1 hoa, 1 thường, 1 số, 1 ký tự đặc biệt)" class="<?= isset($errors['password']) ? 'has-error' : '' ?>">
                    <button type="button" class="eye-toggle-btn" onclick="togglePassword('regPassword', this)">
                        <i class="fa-regular fa-eye-slash"></i>
                    </button>
                    <span class="field-error-msg"><?= $errors['password'] ?? '' ?></span>
                </div>
            </div>

            <!-- Xác nhận mật khẩu -->
            <div class="form-group-row">
                <label class="form-label">Xác nhận mật khẩu<span class="req">*</span></label>
                <div class="form-input-wrap has-eye">
                    <input type="password" name="confirm_password" id="regConfirmPassword" placeholder="Nhập lại Mật khẩu" class="<?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                    <button type="button" class="eye-toggle-btn" onclick="togglePassword('regConfirmPassword', this)">
                        <i class="fa-regular fa-eye-slash"></i>
                    </button>
                    <span class="field-error-msg"><?= $errors['confirm_password'] ?? '' ?></span>
                </div>
            </div>

            <div class="form-action-row">
                <button type="submit" class="auth-submit-btn">Tạo tài khoản</button>
                <span class="auth-switch-text">
                    Đã có tài khoản? <a href="index.php?controller=auth&action=login" class="link-highlight">Đăng nhập ngay</a>
                </span>
            </div>

            <div class="social-login-separator">
                <span>hoặc đăng nhập qua</span>
            </div>
            <div class="social-login-group">
                <a href="#" class="btn-social-auth fb"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
                <a href="#" class="btn-social-auth google"><i class="fa-brands fa-google-plus-g"></i> Google</a>
            </div>
        </form>
    </div>
</main>

<script>
// 1. Chặn nhập ký tự không phải số vào ô SĐT
document.getElementById('regPhone').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});

// 2. Chức năng con mắt ẩn / hiện mật khẩu
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-regular fa-eye';
    } else {
        input.type = 'password';
        icon.className = 'fa-regular fa-eye-slash';
    }
}

// 3. HÀM GẮN LỖI CHUẨN XÁC 100% KHÔNG CẦN TÊN ID
function showInputError(inputEl, msg) {
    const wrap = inputEl.closest('.form-input-wrap');
    const errSpan = wrap.querySelector('.field-error-msg');
    if (msg) {
        inputEl.classList.add('has-error');
        if (errSpan) errSpan.textContent = msg;
    } else {
        inputEl.classList.remove('has-error');
        if (errSpan) errSpan.textContent = '';
    }
}

// Regex kiểm tra tên chỉ gồm chữ cái tiếng Việt và dấu cách (không nhận số/kí tự lạ)
const nameRegex = /^[\p{L}\s]+$/u;
// Regex mật khẩu: >=8 ký tự, ít nhất 1 thường, 1 HOA, 1 số, 1 ký tự đặc biệt
const pwdRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Kiểm tra Họ khi rời chuột (blur)
document.getElementById('regLastName').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) showInputError(this, 'Vui lòng nhập Họ.');
    else if (!nameRegex.test(val)) showInputError(this, 'Họ chỉ được chứa chữ cái, không chứa số hoặc ký tự đặc biệt.');
    else showInputError(this, '');
});

// Kiểm tra Tên khi rời chuột (blur)
document.getElementById('regFirstName').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) showInputError(this, 'Vui lòng nhập Tên.');
    else if (!nameRegex.test(val)) showInputError(this, 'Tên chỉ được chứa chữ cái, không chứa số hoặc ký tự đặc biệt.');
    else showInputError(this, '');
});

// Kiểm tra Số điện thoại (Định dạng + Kiểm tra trùng lặp tức thì qua AJAX)
document.getElementById('regPhone').addEventListener('blur', function() {
    const val = this.value.trim();
    const self = this;
    if (!val) {
        showInputError(self, 'Vui lòng nhập số điện thoại.');
    } else if (!/^0[0-9]{9}$/.test(val)) {
        showInputError(self, 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.');
    } else {
        // Gửi AJAX ngầm lên server hỏi xem SĐT này đã có chưa
        fetch('index.php?controller=auth&action=checkExists', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'type=phone&value=' + encodeURIComponent(val)
        })
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                showInputError(self, 'Số điện thoại này đã được đăng ký.');
            } else {
                showInputError(self, '');
            }
        });
    }
});

// Kiểm tra Email (Định dạng + Kiểm tra trùng lặp tức thì qua AJAX)
document.getElementById('regEmail').addEventListener('blur', function() {
    const val = this.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const self = this;
    if (!val) {
        showInputError(self, 'Vui lòng nhập địa chỉ email.');
    } else if (!emailRegex.test(val)) {
        showInputError(self, 'Địa chỉ email không đúng định dạng.');
    } else {
        // Gửi AJAX ngầm lên server hỏi xem Email này đã có chưa
        fetch('index.php?controller=auth&action=checkExists', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'type=email&value=' + encodeURIComponent(val)
        })
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                showInputError(self, 'Email này đã tồn tại trong hệ thống.');
            } else {
                showInputError(self, '');
            }
        });
    }
});

// Kiểm tra Mật khẩu khi rời chuột
document.getElementById('regPassword').addEventListener('blur', function() {
    const val = this.value;
    if (!val) showInputError(this, 'Vui lòng nhập mật khẩu.');
    else if (!pwdRegex.test(val)) showInputError(this, 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.');
    else showInputError(this, '');
});

// Kiểm tra Xác nhận mật khẩu khi rời chuột
document.getElementById('regConfirmPassword').addEventListener('blur', function() {
    const val = this.value;
    const pwdVal = document.getElementById('regPassword').value;
    if (!val) showInputError(this, 'Vui lòng xác nhận lại mật khẩu.');
    else if (val !== pwdVal) showInputError(this, 'Mật khẩu xác nhận không trùng khớp.');
    else showInputError(this, '');
});
</script>