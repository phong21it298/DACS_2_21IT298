<main class="container account-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <a href="index.php?controller=account&action=index" class="breadcrumb-cat-link">Trang tài khoản</a> <span>/</span>
        <span class="breadcrumb-current">Thay đổi mật khẩu</span>
    </div>

    <div class="account-layout">
        <?php include __DIR__ . '/_sidebar.php'; ?>

        <section class="account-content">
            <h2 class="account-section-title">ĐỔI MẬT KHẨU</h2>

            <?php if (!empty($successMsg)): ?>
                <div class="auth-alert-success" style="max-width: 600px;"><?= htmlspecialchars($successMsg) ?></div>
            <?php endif; ?>

            <form action="index.php?controller=account&action=changePassword" method="POST" class="account-pwd-form" novalidate>
                <div class="form-group-row">
                    <label class="form-label">Mật khẩu cũ<span class="req">*</span></label>
                    <div class="form-input-wrap has-eye">
                        <input type="password" name="old_password" id="accOldPwd" placeholder="Nhập Mật khẩu cũ" class="<?= isset($errors['old_password']) ? 'has-error' : '' ?>">
                        <button type="button" class="eye-toggle-btn" onclick="toggleAccPwd('accOldPwd', this)"><i class="fa-regular fa-eye-slash"></i></button>
                        <span class="field-error-msg"><?= $errors['old_password'] ?? '' ?></span>
                    </div>
                </div>

                <div class="form-group-row">
                    <label class="form-label">Mật khẩu mới<span class="req">*</span></label>
                    <div class="form-input-wrap has-eye">
                        <input type="password" name="new_password" id="accNewPwd" placeholder="Nhập Mật khẩu mới" class="<?= isset($errors['new_password']) ? 'has-error' : '' ?>">
                        <button type="button" class="eye-toggle-btn" onclick="toggleAccPwd('accNewPwd', this)"><i class="fa-regular fa-eye-slash"></i></button>
                        <span class="field-error-msg"><?= $errors['new_password'] ?? '' ?></span>
                    </div>
                </div>

                <div class="form-group-row">
                    <label class="form-label">Xác nhận mật khẩu<span class="req">*</span></label>
                    <div class="form-input-wrap has-eye">
                        <input type="password" name="confirm_password" id="accConfirmPwd" placeholder="Xác nhận lại mật khẩu" class="<?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                        <button type="button" class="eye-toggle-btn" onclick="toggleAccPwd('accConfirmPwd', this)"><i class="fa-regular fa-eye-slash"></i></button>
                        <span class="field-error-msg"><?= $errors['confirm_password'] ?? '' ?></span>
                    </div>
                </div>

                <button type="submit" class="auth-submit-btn">Đặt lại mật khẩu</button>
            </form>
        </section>
    </div>
</main>

<script>
function toggleAccPwd(id, btn) {
    const inp = document.getElementById(id);
    const ico = btn.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'fa-regular fa-eye'; }
    else { inp.type = 'password'; ico.className = 'fa-regular fa-eye-slash'; }
}
function showPwdErr(el, msg) {
    const err = el.closest('.form-input-wrap').querySelector('.field-error-msg');
    if (msg) { el.classList.add('has-error'); err.textContent = msg; }
    else { el.classList.remove('has-error'); err.textContent = ''; }
}
const pwdPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
document.getElementById('accOldPwd').addEventListener('blur', function() {
    const val = this.value;
    const self = this;
    if (!val) {
        showPwdErr(self, 'Vui lòng nhập mật khẩu cũ.');
    } else if (!pwdPattern.test(val)) {
        showPwdErr(self, 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.');
    } else {
        //Gửi AJAX hỏi ngầm server xem mật khẩu cũ có khớp với Database không?
        fetch('index.php?controller=account&action=checkOldPassword', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'old_password=' + encodeURIComponent(val)
        })
        .then(res => res.json())
        .then(data => {
            if (!data.valid) {
                showPwdErr(self, 'Mật khẩu cũ không chính xác.');
            } else {
                showPwdErr(self, '');
            }
        });
    }
});
document.getElementById('accNewPwd').addEventListener('blur', function() {
    const oldVal = document.getElementById('accOldPwd').value;
    if (!this.value) {
        showPwdErr(this, 'Vui lòng nhập mật khẩu mới.');
    } else if (!pwdPattern.test(this.value)) {
        showPwdErr(this, 'Mật khẩu mới phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.');
    } else if (oldVal && this.value === oldVal) {
        showPwdErr(this, 'Mật khẩu mới không được trùng với mật khẩu cũ.');
    } else {
        showPwdErr(this, '');
    }
});
document.getElementById('accConfirmPwd').addEventListener('blur', function() {
    const nVal = document.getElementById('accNewPwd').value;
    if (!this.value) showPwdErr(this, 'Vui lòng xác nhận lại mật khẩu.');
    else if (this.value !== nVal) showPwdErr(this, 'Mật khẩu xác nhận không trùng khớp.');
    else showPwdErr(this, '');
});
</script>