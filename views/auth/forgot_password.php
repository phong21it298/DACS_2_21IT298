<main class="container auth-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Quên mật khẩu</span>
    </div>

    <div class="auth-box">
        <div class="auth-header">
            <h2>ĐẶT LẠI MẬT KHẨU</h2>
        </div>

        <form action="index.php?controller=auth&action=forgotPassword" method="POST" class="auth-form" id="forgotForm" novalidate>
            <?php if (!empty($errors['general'])): ?>
                <div class="auth-alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <!-- Email -->
            <div class="form-group-row">
                <label class="form-label">Email đăng ký<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="email" name="email" id="forgotEmail" placeholder="Nhập Email đã đăng ký" value="<?= htmlspecialchars($old['email'] ?? '') ?>" class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['email'] ?? '' ?></span>
                </div>
            </div>

            <!-- Số điện thoại (Chặn gõ chữ) -->
            <div class="form-group-row">
                <label class="form-label">Số điện thoại<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="text" name="phone" id="forgotPhone" placeholder="Nhập Số điện thoại đã đăng ký (10 chữ số)" maxlength="10" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" class="<?= isset($errors['phone']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['phone'] ?? '' ?></span>
                </div>
            </div>

            <!-- Mật khẩu mới -->
            <div class="form-group-row">
                <label class="form-label">Mật khẩu mới<span class="req">*</span></label>
                <div class="form-input-wrap has-eye">
                    <input type="password" name="new_password" id="forgotNewPassword" placeholder="Nhập Mật khẩu mới (tối thiểu 8 ký tự, 1 hoa, 1 thường, 1 số, 1 ký tự đặc biệt)" class="<?= isset($errors['new_password']) ? 'has-error' : '' ?>">
                    <button type="button" class="eye-toggle-btn" onclick="togglePassword('forgotNewPassword', this)">
                        <i class="fa-regular fa-eye-slash"></i>
                    </button>
                    <span class="field-error-msg"><?= $errors['new_password'] ?? '' ?></span>
                </div>
            </div>

            <!-- Xác nhận mật khẩu mới -->
            <div class="form-group-row">
                <label class="form-label">Xác nhận mật khẩu<span class="req">*</span></label>
                <div class="form-input-wrap has-eye">
                    <input type="password" name="confirm_password" id="forgotConfirmPassword" placeholder="Nhập lại Mật khẩu mới" class="<?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                    <button type="button" class="eye-toggle-btn" onclick="togglePassword('forgotConfirmPassword', this)">
                        <i class="fa-regular fa-eye-slash"></i>
                    </button>
                    <span class="field-error-msg"><?= $errors['confirm_password'] ?? '' ?></span>
                </div>
            </div>

            <div class="form-action-row">
                <button type="submit" class="auth-submit-btn">Đổi mật khẩu</button>
                <span class="auth-switch-text">
                    Nhớ mật khẩu? <a href="index.php?controller=auth&action=login" class="link-highlight">Đăng nhập</a>
                </span>
            </div>
        </form>
    </div>
</main>

<script>
// Chặn gõ chữ vào SĐT
document.getElementById('forgotPhone').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});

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

const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const pwdRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

document.getElementById('forgotEmail').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) showInputError(this, 'Vui lòng nhập email đăng ký.');
    else if (!emailRegex.test(val)) showInputError(this, 'Địa chỉ email không đúng định dạng.');
    else showInputError(this, '');
});

document.getElementById('forgotPhone').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) showInputError(this, 'Vui lòng nhập số điện thoại đăng ký.');
    else if (!/^0[0-9]{9}$/.test(val)) showInputError(this, 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.');
    else showInputError(this, '');
});

document.getElementById('forgotNewPassword').addEventListener('blur', function() {
    const val = this.value;
    if (!val) showInputError(this, 'Vui lòng nhập mật khẩu mới.');
    else if (!pwdRegex.test(val)) showInputError(this, 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.');
    else showInputError(this, '');
});

document.getElementById('forgotConfirmPassword').addEventListener('blur', function() {
    const val = this.value;
    const pwdVal = document.getElementById('forgotNewPassword').value;
    if (!val) showInputError(this, 'Vui lòng xác nhận lại mật khẩu mới.');
    else if (val !== pwdVal) showInputError(this, 'Mật khẩu xác nhận không trùng khớp.');
    else showInputError(this, '');
});
</script>