<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageHeading ?? 'Quản trị hệ thống') ?> - IVORY Bookstore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css?v=9">
</head>
<body>
    <div class="admin-wrapper">
        <!-- SIDEBAR BÊN TRÁI -->
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <a href="index.php?controller=admin&action=dashboard">
                    <i class="fa-solid fa-book-open"></i> IVORY <span>ADMIN</span>
                </a>
            </div>

            <ul class="admin-nav">
                <li class="<?= ($activeMenu === 'dashboard') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=dashboard">
                        <i class="fa-solid fa-chart-line"></i> Tổng quan
                    </a>
                </li>
                <li class="<?= ($activeMenu === 'orders') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=orders">
                        <i class="fa-solid fa-box-open"></i> Quản lý Đơn hàng
                        <?php if (!empty($pendingOrdersCount)): ?>
                            <span class="nav-pending-badge"><?= $pendingOrdersCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <!-- Các mục bên dưới triển khai ở Bước B -->
                <li class="nav-divider">QUẢN LÝ CỬA HÀNG</li>
                <li class="<?= ($activeMenu === 'books') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=books">
                        <i class="fa-solid fa-book"></i> Quản lý Sách
                    </a>
                </li>
                <li class="<?= ($activeMenu === 'catalog') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=catalog">
                        <i class="fa-solid fa-tags"></i> Danh mục & Thuộc tính
                    </a>
                </li>
                <li class="<?= ($activeMenu === 'coupons') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=coupons">
                        <i class="fa-solid fa-ticket"></i> Mã giảm giá
                    </a>
                </li>
                <li class="<?= ($activeMenu === 'users') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=users">
                        <i class="fa-solid fa-users"></i> Tài khoản khách hàng
                    </a>
                </li>
                <li class="<?= ($activeMenu === 'contacts') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=contacts">
                        <i class="fa-solid fa-envelope-open-text"></i> Liên hệ khách hàng
                        <?php if (!empty($pendingContactsCount)): ?>
                            <span class="nav-pending-badge"><?= $pendingContactsCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="<?= ($activeMenu === 'appearance') ? 'active' : '' ?>">
                    <a href="index.php?controller=admin&action=appearance">
                        <i class="fa-solid fa-images"></i> Logo &amp; Banner
                    </a>
                </li>
            </ul>
        </aside>

        <!-- KHUNG NỘI DUNG CHÍNH BÊN PHẢI -->
        <div class="admin-main">
            <header class="admin-topbar">
                <h1 class="topbar-title"><?= htmlspecialchars($pageHeading ?? 'Quản trị') ?></h1>
                <div class="topbar-right">
                    <a href="index.php" class="btn-view-store">
                        <i class="fa-solid fa-store"></i> Xem trang bán hàng
                    </a>
                    <span class="admin-user-name">
                        <i class="fa-regular fa-circle-user"></i> <?= htmlspecialchars($_SESSION['user']['full_name']) ?>
                    </span>
                    <a href="index.php?controller=auth&action=logout" class="btn-admin-logout">Đăng xuất</a>
                </div>
            </header>
            <div class="admin-content-body">