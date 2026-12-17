<aside class="account-sidebar">
    <h3 class="account-greeting">Xin chào <?= htmlspecialchars($_SESSION['user']['first_name']) ?>!</h3>
    <ul class="account-menu">
        <li class="<?= ($activeTab === 'info') ? 'active' : '' ?>">
            <a href="index.php?controller=account&action=index">Thông tin tài khoản</a>
        </li>
        <li class="<?= ($activeTab === 'orders') ? 'active' : '' ?>">
            <a href="index.php?controller=account&action=orders">Đơn hàng của bạn</a>
        </li>
        <li class="<?= ($activeTab === 'password') ? 'active' : '' ?>">
            <a href="index.php?controller=account&action=changePassword">Đổi mật khẩu</a>
        </li>
        <li class="<?= ($activeTab === 'addresses') ? 'active' : '' ?>">
            <a href="index.php?controller=account&action=addresses">Sổ địa chỉ (<?= $addressCount ?>)</a>
        </li>
    </ul>
</aside>