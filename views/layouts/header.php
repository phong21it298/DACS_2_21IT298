<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Kiểm tra trạng thái tài khoản theo thời gian thực 
//(nếu vừa bị Admin khóa thì tự động đăng xuất ngay).
if (isset($_SESSION['user'])) {
    require_once __DIR__ . '/../../models/User.php';
    $chkUser = (new User())->findById($_SESSION['user']['id']);
    if (!$chkUser || $chkUser['is_active'] == 0) {
        unset($_SESSION['user']);
        unset($_SESSION['user_wishlist']);
        $_SESSION['error_flash'] = 'Tài khoản của bạn đã bị khóa bởi Quản trị viên!';
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}

//Xác định trang hiện tại để giữ cố định mũi tên & ô màu (Active Menu).
$currentController = $_GET['controller'] ?? 'home';
$currentAction     = $_GET['action'] ?? 'index';

//Lưu lại trang đang xem để nút "Tiếp tục mua hàng" quay về đúng chỗ.
if (!in_array($currentController, ['cart', 'auth', 'order'])) {
    $_SESSION['last_browse_url'] = $_SERVER['REQUEST_URI'];
}

//Nạp dữ liệu Giỏ hàng cho Mini-Cart trên Header.
require_once __DIR__ . '/../../models/Cart.php';
$headerCartModel = new Cart();
$headerCartData  = $headerCartModel->getCartDetails();

//Lấy đường dẫn Logo & 3 Banner từ CSDL.
$stmtSettings = Database::getConnection()->query("SELECT setting_key, setting_value FROM site_settings");
$siteSettings = $stmtSettings->fetchAll(PDO::FETCH_KEY_PAIR);
$siteLogo     = $siteSettings['site_logo'] ?? 'assets/images/logo.png';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IVORY Bookstore</title>
    <!-- Font Awesome dùng cho các icon kính lúp, trái tim, giỏ hàng -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=49">
</head>
<body>

    <!-- KHU VỰC TOP HEADER: LOGO, TÌM KIẾM, YÊU THÍCH, GIỎ HÀNG, AUTH -->
    <div class="top-header">
        <div class="container top-header-wrap">
            <!-- 1. Logo -->
            <a href="index.php" class="logo">
                <img src="<?= htmlspecialchars($siteLogo) ?>" alt="Logo IVORY" onerror="this.src='https://placehold.co/140x50?text=LOGO'">
            </a>

            <!-- 2. Ô tìm kiếm -->
            <form action="index.php" method="GET" class="search-box">
                <input type="hidden" name="controller" value="book">
                <input type="hidden" name="action" value="list">
                <input type="text" name="keyword" placeholder="Tìm kiếm...">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <!-- 3. Khu vực bên phải: Yêu thích, Giỏ hàng, Đăng nhập -->
            <div class="header-right">
                <!-- Nút yêu thích: Đọc đúng theo trạng thái Đã đăng nhập hay Vãng lai -->
                <?php 
                    if (isset($_SESSION['user'])) {
                        $headerWishlist = $_SESSION['user_wishlist'] ?? [];
                    } else {
                        $headerWishlist = isset($_COOKIE['wishlist']) ? json_decode($_COOKIE['wishlist'], true) : [];
                    }
                    $favCount = is_array($headerWishlist) ? count($headerWishlist) : 0;
                ?>
                <a href="index.php?controller=book&action=wishlist" class="wishlist-btn" title="Xem sách yêu thích">
                    <i class="fa-regular fa-heart"></i>
                    <span class="badge"><?= $favCount ?></span>
                </a>

                <!-- Giỏ hàng + Mini-Cart Dropdown -->
                <div class="cart-wrapper">
                    <a href="index.php?controller=cart&action=index" class="cart-btn">
                        <div class="cart-icon-box">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span class="badge cart-badge" id="headerCartBadge"><?= $headerCartData['total_qty'] ?></span>
                        </div>
                        <div class="cart-text">
                            <strong>Giỏ hàng</strong>
                            <small id="headerCartCountText"><?= $headerCartData['total_qty'] ?> sản phẩm</small>
                        </div>
                    </a>

                    <!-- BẢNG MINI-CART XỔ XUỐNG KHI RÊ CHUỘT -->
                    <div class="mini-cart-dropdown" id="miniCartDropdown">
                        <div class="mini-cart-header">
                            Giỏ hàng của tôi (<span id="miniCartCount"><?= $headerCartData['total_qty'] ?></span> sản phẩm)
                        </div>
                        <div id="miniCartBody">
                            <?php if (!empty($headerCartData['items'])): ?>
                                <div class="mini-cart-items-scroll">
                                    <?php foreach ($headerCartData['items'] as $mItem): ?>
                                        <div class="mini-cart-item">
                                            <img src="<?= htmlspecialchars($mItem['image']) ?>" alt="Book" onerror="this.src='https://placehold.co/60x85?text=Book'">
                                            <div class="mini-cart-item-info">
                                                <a href="index.php?controller=book&action=detail&id=<?= $mItem['book_id'] ?>" class="mini-cart-title"><?= htmlspecialchars($mItem['title']) ?></a>
                                                <div class="mini-cart-meta"><?= htmlspecialchars($mItem['edition_name']) ?></div>
                                                <div class="mini-cart-meta">Số lượng: <?= $mItem['quantity'] ?></div>
                                                <div class="mini-cart-price">Giá/sp: <span><?= number_format($mItem['sale_price'], 0, ',', '.') ?>đ</span></div>
                                            </div>
                                            <button type="button" class="mini-cart-remove" onclick="removeCartItem(<?= $mItem['edition_id'] ?>)" title="Xóa khỏi giỏ">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mini-cart-footer">
                                    <div class="mini-cart-total">
                                        Tổng tiền: <span id="miniCartTotal"><?= number_format($headerCartData['total_amount'], 0, ',', '.') ?>đ</span>
                                    </div>
                                    <div class="mini-cart-actions">
                                        <a href="index.php?controller=cart&action=index" class="btn-mini-view">XEM GIỎ HÀNG</a>
                                        <a href="index.php?controller=cart&action=proceedCheckout" class="btn-mini-checkout">THANH TOÁN</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="mini-cart-empty">
                                    <i class="fa-solid fa-bag-shopping"></i>
                                    <p>Không có sản phẩm nào trong giỏ hàng!</p>
                                    <a href="index.php?controller=book&action=list" class="btn-continue-mini"><i class="fa-solid fa-reply"></i> Tiếp tục mua hàng</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Đăng ký / Đăng nhập hoặc Tên người dùng khi đã login (Bấm vào tên để vào Trang tài khoản) -->
                <div class="auth-links">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <a href="index.php?controller=admin&action=dashboard" class="btn-admin-entry" title="Vào trang quản trị">
                                <i class="fa-solid fa-gear"></i> Quản trị
                            </a> | 
                        <?php endif; ?>
                        <span style="color: #333;">Xin chào, 
                            <a href="index.php?controller=account&action=index" style="color: #008744;" title="Quản lý tài khoản">
                                <strong><?= htmlspecialchars($_SESSION['user']['first_name']) ?></strong>
                            </a>
                        </span> | 
                        <a href="index.php?controller=auth&action=logout" style="color: #d0021b;">Đăng xuất</a>
                    <?php else: ?>
                        <a href="index.php?controller=auth&action=register">Đăng ký</a> | 
                        <a href="index.php?controller=auth&action=login">Đăng nhập</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- KHU VỰC MENU ĐIỀU HƯỚNG CHÍNH -->
    <nav class="main-nav">
        <div class="container nav-wrap">
            
            <!-- 1. HOME -->
            <div class="nav-item <?= ($currentController === 'home' && $currentAction === 'index') ? 'active' : '' ?>">
                <i class="fa-solid fa-house nav-icon icon-home"></i>
                <a href="index.php" class="nav-link">
                    <span class="nav-pointer"></span>
                    <span class="nav-text">HOME</span>
                </a>
            </div>

            <!-- 2. SẢN PHẨM (CÓ DROPDOWN XỔ XUỐNG CÁC DANH MỤC) -->
            <?php
                //Tự động nạp danh mục cho Menu Dropdown.
                require_once __DIR__ . '/../../models/Category.php';
                $headerCatModel = new Category();
                $headerCategories = $headerCatModel->getAllCategories();
            ?>
            <div class="nav-item has-dropdown <?= ($currentController === 'book' && $currentAction === 'list') ? 'active' : '' ?>">
                <i class="fa-solid fa-tag nav-icon icon-product"></i>
                <a href="index.php?controller=book&action=list" class="nav-link">
                    <span class="nav-pointer"></span>
                    <span class="nav-text">SẢN PHẨM</span>
                </a>

                <!-- BẢNG DANH MỤC XỔ XUỐNG -->
                <ul class="dropdown-menu">
                    <?php foreach ($headerCategories as $hCat): ?>
                        <li>
                            <a href="index.php?controller=book&action=list&category_id=<?= $hCat['id'] ?>">
                                <?= htmlspecialchars($hCat['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- 3. KIỂM TRA ĐƠN HÀNG -->
            <div class="nav-item <?= ($currentController === 'order' && $currentAction === 'tracking') ? 'active' : '' ?>">
                <i class="fa-solid fa-bag-shopping nav-icon icon-order"></i>
                <a href="index.php?controller=order&action=tracking" class="nav-link">
                    <span class="nav-pointer"></span>
                    <span class="nav-text">KIỂM TRA ĐƠN HÀNG</span>
                </a>
            </div>
            
            <!-- 4. VỀ IVORY -->
            <div class="nav-item <?= ($currentController === 'home' && $currentAction === 'about') ? 'active' : '' ?>">
                <i class="fa-solid fa-info nav-icon icon-about"></i>
                <a href="index.php?controller=home&action=about" class="nav-link">
                    <span class="nav-pointer"></span>
                    <span class="nav-text">VỀ IVORY</span>
                </a>
            </div>
            
            <!-- 5. LIÊN HỆ -->
            <div class="nav-item <?= ($currentController === 'home' && $currentAction === 'contact') ? 'active' : '' ?>">
                <i class="fa-solid fa-envelope nav-icon icon-contact"></i>
                <a href="index.php?controller=home&action=contact" class="nav-link">
                    <span class="nav-pointer"></span>
                    <span class="nav-text">LIÊN HỆ</span>
                </a>
            </div>
            
        </div>
    </nav>