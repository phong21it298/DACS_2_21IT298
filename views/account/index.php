<main class="container account-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current">Trang tài khoản</span>
    </div>

    <div class="account-layout">
        <?php include __DIR__ . '/_sidebar.php'; ?>

        <section class="account-content">
            <h2 class="account-section-title">THÔNG TIN TÀI KHOẢN</h2>
            <div class="account-info-list">
                <p><strong>Họ Tên:</strong> <?= htmlspecialchars($user['last_name'] . ' ' . $user['first_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Điện thoại:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                <p><strong>Địa chỉ:</strong> 
                    <?php if ($defaultAddress): ?>
                        <?= htmlspecialchars($defaultAddress['address_detail'] . ', ' . $defaultAddress['ward'] . ', ' . $defaultAddress['province']) ?>
                    <?php else: ?>
                        <span class="no-address-text">Chưa có?</span> 
                        <a href="index.php?controller=account&action=addresses&open_add=1" class="setup-now-link">Thiết lập ngay</a>
                    <?php endif; ?>
                </p>
            </div>
        </section>
    </div>
</main>