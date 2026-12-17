<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['admin_error'])): ?>
    <div class="admin-alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?></div>
<?php endif; ?>

<form action="index.php?controller=admin&action=appearance" method="POST" enctype="multipart/form-data">
    <div class="appearance-grid">
        <?php foreach ($settings as $item): ?>
            <?php
                $isLogo = ($item['setting_key'] === 'site_logo');
                $fallback = $isLogo ? 'https://placehold.co/160x60?text=LOGO' : 'https://placehold.co/600x225/4A148C/ffffff?text=' . urlencode($item['setting_key']);
            ?>
            <div class="admin-card appearance-card">
                <div class="admin-card-header">
                    <h3><?= htmlspecialchars($item['label']) ?></h3>
                </div>

                <div class="app-preview-box <?= $isLogo ? 'is-logo' : 'is-banner' ?>">
                    <img id="prev_<?= $item['setting_key'] ?>" 
                         src="<?= htmlspecialchars($item['setting_value']) ?>" 
                         onerror="this.src='<?= $fallback ?>'" alt="Preview">
                </div>

                <div class="af-group" style="margin-top: 15px; margin-bottom: 0;">
                    <label>Chọn ảnh mới từ máy tính <?= $isLogo ? '(Khuyên dùng PNG nền trong suốt)' : '(Khuyên dùng tỷ lệ ngang 1200x450)' ?></label>
                    <input type="file" name="<?= $item['setting_key'] ?>" accept="image/*" 
                           onchange="previewSiteImg(this, 'prev_<?= $item['setting_key'] ?>')">
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top: 25px; text-align: right;">
        <button type="submit" class="btn-update-order" style="padding: 12px 32px; font-size: 15px;">
            <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi giao diện
        </button>
    </div>
</form>

<script>
function previewSiteImg(input, imgId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById(imgId).src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>