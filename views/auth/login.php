<main class="container auth-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Đăng nhập tài khoản</span>
    </div>

    <div class="auth-box">
        <div class="auth-header">
            <h2>ĐĂNG NHẬP</h2>
        </div>

        <form action="index.php?controller=auth&action=login" method="POST" class="auth-form" id="loginForm" novalidate>
            <?php if (isset($_SESSION['success_flash'])): ?>
                <div class="auth-alert-success"><?= $_SESSION['success_flash']; unset($_SESSION['success_flash']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_flash'])): ?>
                <div class="auth-alert-error"><?= $_SESSION['error_flash']; unset($_SESSION['error_flash']); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors['general'])): ?>
                <div class="auth-alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <!-- Email -->
            <div class="form-group-row">
                <label class="form-label">Email<span class="req">*</span></label>
                <div class="form-input-wrap">
                    <input type="email" name="email" id="loginEmail" placeholder="Nhập Địa chỉ Email" value="<?= htmlspecialchars($email) ?>" class="<?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <span class="field-error-msg"><?= $errors['email'] ?? '' ?></span>
                </div>
            </div>

            <!-- Mật khẩu (Có con mắt) -->
            <div class="form-group-row">
                <label class="form-label">Mật khẩu<span class="req">*</span></label>
                <div class="form-input-wrap has-eye">
                    <input type="password" name="password" id="loginPassword" placeholder="Nhập Mật khẩu" class="<?= isset($errors['password']) ? 'has-error' : '' ?>">
                    <button type="button" class="eye-toggle-btn" onclick="togglePassword('loginPassword', this)">
                        <i class="fa-regular fa-eye-slash"></i>
                    </button>
                    <span class="field-error-msg"><?= $errors['password'] ?? '' ?></span>
                </div>
            </div>

            <!-- Ghi nhớ tài khoản & Quên mật khẩu -->
            <div class="form-sub-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember" <?= !empty($_COOKIE['remember_email']) ? 'checked' : '' ?>>
                    <span>Ghi nhớ tài khoản</span>
                </label>
                <a href="index.php?controller=auth&action=forgotPassword" class="forgot-link">Quên mật khẩu?</a>
            </div>

            <!-- Nút Đăng nhập -->
            <div class="form-action-row">
                <button type="submit" class="auth-submit-btn">Đăng nhập</button>
                <span class="auth-switch-text">
                    Chưa có tài khoản? <a href="index.php?controller=auth&action=register" class="link-highlight">Đăng ký ngay</a>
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

//Kiểm tra Email khi rời chuột.
document.getElementById('loginEmail').addEventListener('blur', function() {
    const val = this.value.trim();
    if (!val) showInputError(this, 'Vui lòng nhập địa chỉ email.');
    else if (!emailRegex.test(val)) showInputError(this, 'Địa chỉ email không đúng định dạng.');
    else showInputError(this, '');
});

//Kiểm tra Mật khẩu khi rời chuột (Bắt buộc kiểm tra đủ 8 ký tự, hoa, thường, số, ký tự đặc biệt).
document.getElementById('loginPassword').addEventListener('blur', function() {
    const val = this.value;
    if (!val) showInputError(this, 'Vui lòng nhập mật khẩu.');
    else if (!pwdRegex.test(val)) showInputError(this, 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.');
    else showInputError(this, '');
});
</script>