<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Contact.php';

class AdminController extends BaseController {

    public function __construct() {
        //Bảo vệ tuyệt đối: Chỉ cho phép tài khoản có role = 'admin'.
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php');  //Đuổi thẳng ra trang chủ nếu không phải Admin.
            exit;
        }
    }

    //Hàm nạp giao diện dành riêng cho Admin (Sidebar + Topbar riêng).
    protected function renderAdmin($viewPath, $data = []) {
        extract($data);
        $adminModel = new Admin();
        $pendingOrdersCount = $adminModel->countOrders('pending');
        $pendingContactsCount = (new Contact())->countPending();

        $viewFile = __DIR__ . '/../views/' . $viewPath . '.php';
        if (file_exists($viewFile)) {
            require_once __DIR__ . '/../views/admin/layouts/header.php';
            require_once $viewFile;
            require_once __DIR__ . '/../views/admin/layouts/footer.php';
        } else {
            die("Không tìm thấy view Admin: " . $viewFile);
        }
    }

    //1. TRANG TỔNG QUAN (DASHBOARD).
    public function dashboard() {
        $adminModel = new Admin();

        $stats          = $adminModel->getDashboardStats();
        $recentOrders   = $adminModel->getRecentOrders(5);
        $lowStockBooks  = $adminModel->getLowStockEditions(5, 50);
        $topSelling     = $adminModel->getTopSellingBooks(5);

        $this->renderAdmin('admin/dashboard', [
            'activeMenu'    => 'dashboard',
            'pageHeading'   => 'Tổng quan hệ thống',
            'stats'         => $stats,
            'recentOrders'  => $recentOrders,
            'lowStockBooks' => $lowStockBooks,
            'topSelling'    => $topSelling
        ]);
    }

    //2. TRANG QUẢN LÝ ĐƠN HÀNG (DANH SÁCH & BỘ LỌC).
    public function orders() {
        $adminModel = new Admin();

        $status  = isset($_GET['status']) ? trim($_GET['status']) : '';
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $page    = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $limit      = 10;
        $offset     = ($page - 1) * $limit;
        $orders     = $adminModel->getOrders($status, $keyword, $limit, $offset);
        $totalCount = $adminModel->countOrders($status, $keyword);
        $totalPages = (int)ceil($totalCount / $limit);

        $this->renderAdmin('admin/orders', [
            'activeMenu'  => 'orders',
            'pageHeading' => 'Quản lý Đơn hàng',
            'orders'      => $orders,
            'status'      => $status,
            'keyword'     => $keyword,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'totalCount'  => $totalCount
        ]);
    }

    //3. CHI TIẾT & XỬ LÝ DUYỆT ĐƠN HÀNG.
    public function orderDetail() {
        $code       = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order      = $orderModel->getOrderByCode($code);

        if (!$order) {
            header('Location: index.php?controller=admin&action=orders');
            exit;
        }

        $items = $orderModel->getOrderItems($order['id']);
        $this->renderAdmin('admin/order_detail', [
            'activeMenu'  => 'orders',
            'pageHeading' => 'Chi tiết đơn hàng #' . $order['order_code'],
            'order'       => $order,
            'items'       => $items
        ]);
    }

    //4. XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN.
    public function updateOrder() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code          = $_POST['order_code'] ?? '';
            $orderStatus   = $_POST['order_status'] ?? 'pending';
            $paymentStatus = $_POST['payment_status'] ?? 'unpaid';

            $adminModel = new Admin();
            $ok = $adminModel->updateOrderStatus($code, $orderStatus, $paymentStatus);

            if ($ok) {
                $_SESSION['admin_flash'] = 'Đã cập nhật trạng thái đơn hàng #' . htmlspecialchars($code) . ' thành công!';
            }
            header('Location: index.php?controller=admin&action=orderDetail&code=' . urlencode($code));
            exit;
        }
        header('Location: index.php?controller=admin&action=orders');
        exit;
    }

    //Hàm hỗ trợ Upload ảnh bìa & ảnh phiên bản vào assets/images/books/.
    //(Giữ tên dạng Slug, chống trùng đè).
    private function uploadBookImage($fileInputName) {
        if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $file = $_FILES[$fileInputName];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            return null;
        }
        $uploadDir = __DIR__ . '/../assets/images/books/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        //Lấy tên gốc của file ta chọn và chuẩn hóa thành dạng slug.
        $adminModel = new Admin();
        $rawName = pathinfo($file['name'], PATHINFO_FILENAME);
        $baseSlug = $adminModel->createSlug($rawName);
        if (empty($baseSlug)) {
            $baseSlug = 'book-' . time();
        }

        $newFileName = $baseSlug . '.' . $ext;
        $counter = 1;
        //Chỉ thêm -1, -2... NẾU trong thư mục books đã có sẵn file trùng tên đó.
        while (file_exists($uploadDir . $newFileName)) {
            $newFileName = $baseSlug . '-' . $counter . '.' . $ext;
            $counter++;
        }

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
            return 'assets/images/books/' . $newFileName;
        }
        return null;
    }

    //5. QUẢN LÝ SÁCH (DANH SÁCH).
    public function books() {
        $adminModel = new Admin();
        $keyword    = trim($_GET['keyword'] ?? '');
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $limit      = 10;
        $offset     = ($page - 1) * $limit;

        $books      = $adminModel->getAdminBooks($keyword, $limit, $offset);
        $total      = $adminModel->countAdminBooks($keyword);
        $totalPages = (int)ceil($total / $limit);

        $this->renderAdmin('admin/books', [
            'activeMenu'  => 'books',
            'pageHeading' => 'Quản lý Sách & Phiên bản',
            'books'       => $books,
            'keyword'     => $keyword,
            'page'        => $page,
            'totalPages'  => $totalPages
        ]);
    }

    //6. THÊM / SỬA SÁCH + QUẢN LÝ PHIÊN BẢN.
    public function bookForm() {
        $adminModel = new Admin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        $book = ($id > 0) ? $adminModel->getBookFullById($id) : null;
        if ($id > 0 && !$book) {
            header('Location: index.php?controller=admin&action=books');
            exit;
        }

        //Xử lý lưu thông tin đầu sách.
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_book'])) {
            $coverPath = $this->uploadBookImage('cover_image');

            //Lấy tên Tác giả & NXB nhập tay -> Tự động tìm hoặc tạo mới trong CSDL.
            $authorName    = trim($_POST['author_name'] ?? '');
            $publisherName = trim($_POST['publisher_name'] ?? '');
            $authorId      = $adminModel->findOrCreateCatalogId('authors', $authorName);
            $publisherId   = $adminModel->findOrCreateCatalogId('publishers', $publisherName);

            $data = [
                'title'            => trim($_POST['title'] ?? ''),
                'author_id'        => $authorId,
                'publisher_id'     => $publisherId,
                'publication_year' => (int)($_POST['publication_year'] ?? date('Y')),
                'dimensions'       => trim($_POST['dimensions'] ?? '13 x 18 cm'),
                'cover_type'       => trim($_POST['cover_type'] ?? 'Bìa mềm'),
                'description'      => trim($_POST['description'] ?? ''),
                'cover_image'      => $coverPath,
                'is_new'           => isset($_POST['is_new']) ? 1 : 0,
                'is_featured'      => isset($_POST['is_featured']) ? 1 : 0
            ];

            $catIds = $_POST['category_ids'] ?? [];
            $tagIds = $_POST['tag_ids'] ?? [];

            $savedBookId = $adminModel->saveBook($id, $data, $catIds, $tagIds);

            //Nếu là THÊM SÁCH MỚI -> Tạo luôn phiên bản đầu tiên (Bản Thường) để bán được ngay.
            if ($id === 0 && $savedBookId > 0) {
                $edData = [
                    'edition_name'   => trim($_POST['first_edition_name'] ?? 'Bản Thường'),
                    'sku'            => trim($_POST['first_sku'] ?? ''),
                    'original_price' => (float)($_POST['first_original_price'] ?? 0),
                    'sale_price'     => (float)($_POST['first_sale_price'] ?? 0),
                    'stock_quantity' => (int)($_POST['first_stock_quantity'] ?? 0),
                    'status'         => $_POST['first_status'] ?? 'in_stock',
                    'image_url'      => null
                ];
                $adminModel->saveEdition(0, $savedBookId, $edData);
            }

            $_SESSION['admin_flash'] = ($id > 0) ? 'Cập nhật sách thành công!' : 'Thêm sách mới thành công!';
            header('Location: index.php?controller=admin&action=bookForm&id=' . $savedBookId);
            exit;
        }

        //Xử lý Thêm / Sửa Phiên bản sách (book_editions).
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_edition']) && $id > 0) {
            $edId = (int)($_POST['edition_id'] ?? 0);
            $edImg = $this->uploadBookImage('edition_image');
            $edData = [
                'edition_name'   => trim($_POST['edition_name'] ?? ''),
                'sku'            => trim($_POST['sku'] ?? ''),
                'original_price' => (float)($_POST['original_price'] ?? 0),
                'sale_price'     => (float)($_POST['sale_price'] ?? 0),
                'stock_quantity' => (int)($_POST['stock_quantity'] ?? 0),
                'status'         => $_POST['status'] ?? 'in_stock',
                'image_url'      => $edImg
            ];
            $adminModel->saveEdition($edId, $id, $edData);
            $_SESSION['admin_flash'] = ($edId > 0) ? 'Đã cập nhật phiên bản!' : 'Đã thêm phiên bản mới!';
            header('Location: index.php?controller=admin&action=bookForm&id=' . $id . '#editionsSection');
            exit;
        }

        $authors    = $adminModel->getAllCatalogItems('authors');
        $publishers = $adminModel->getAllCatalogItems('publishers');
        $categories = $adminModel->getAllCatalogItems('categories');
        $tags       = $adminModel->getAllCatalogItems('tags');

        $this->renderAdmin('admin/book_form', [
            'activeMenu'  => 'books',
            'pageHeading' => ($id > 0) ? 'Chỉnh sửa sách: ' . $book['title'] : 'Thêm sách mới',
            'book'        => $book,
            'authors'     => $authors,
            'publishers'  => $publishers,
            'categories'  => $categories,
            'tags'        => $tags
        ]);
    }

    public function deleteBook() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new Admin())->deleteBook($id);
            $_SESSION['admin_flash'] = 'Đã xóa đầu sách thành công!';
        }
        header('Location: index.php?controller=admin&action=books');
        exit;
    }

    public function deleteEdition() {
        $edId   = (int)($_GET['ed_id'] ?? 0);
        $bookId = (int)($_GET['book_id'] ?? 0);
        if ($edId > 0) {
            (new Admin())->deleteEdition($edId);
            $_SESSION['admin_flash'] = 'Đã xóa phiên bản sách!';
        }
        header('Location: index.php?controller=admin&action=bookForm&id=' . $bookId . '#editionsSection');
        exit;
    }

    //7. QUẢN LÝ DANH MỤC, TÁC GIẢ, NXB & TAGS (4 TAB).
    public function catalog() {
        $adminModel = new Admin();
        $tab = $_GET['tab'] ?? 'categories';
        if (!in_array($tab, ['categories', 'authors', 'publishers', 'tags'])) {
            $tab = 'categories';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $targetTab = $_POST['table_name'] ?? 'categories';
            $itemId    = (int)($_POST['item_id'] ?? 0);
            $name      = trim($_POST['name'] ?? '');
            $bio       = trim($_POST['bio'] ?? '');

            if (!empty($name)) {
                $adminModel->saveCatalogItem($targetTab, $itemId, $name, $bio);
                $_SESSION['admin_flash'] = ($itemId > 0) ? 'Cập nhật thành công!' : 'Thêm mới thành công!';
            }
            header('Location: index.php?controller=admin&action=catalog&tab=' . $targetTab);
            exit;
        }

        $items = $adminModel->getAllCatalogItems($tab);
        $this->renderAdmin('admin/catalog', [
            'activeMenu'  => 'catalog',
            'pageHeading' => 'Danh mục, Tác giả, NXB & Tags',
            'tab'         => $tab,
            'items'       => $items
        ]);
    }

    public function deleteCatalog() {
        $tab = $_GET['tab'] ?? 'categories';
        $id  = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $ok = (new Admin())->deleteCatalogItem($tab, $id);
            if ($ok) {
                $_SESSION['admin_flash'] = 'Đã xóa mục thành công!';
            } else {
                $_SESSION['admin_error'] = 'Không thể xóa vì vẫn còn sách đang liên kết với mục này!';
            }
        }
        header('Location: index.php?controller=admin&action=catalog&tab=' . $tab);
        exit;
    }

    //8. QUẢN LÝ MÃ GIẢM GIÁ (COUPONS).
    public function coupons() {
        $adminModel = new Admin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code     = trim($_POST['code'] ?? '');
            $type     = $_POST['discount_type'] ?? 'percent';
            $value    = (float)($_POST['discount_value'] ?? 0);
            $minOrder = (float)($_POST['min_order_amount'] ?? 0);

            if (!empty($code)) {
                try {
                    $adminModel->addCoupon($code, $type, $value, $minOrder);
                    $_SESSION['admin_flash'] = "Đã tạo mã giảm giá $code!";
                } catch (PDOException $e) {
                    $_SESSION['admin_error'] = "Mã giảm giá này đã tồn tại!";
                }
            }
            header('Location: index.php?controller=admin&action=coupons');
            exit;
        }

        $coupons = $adminModel->getAllCoupons();
        $this->renderAdmin('admin/coupons', [
            'activeMenu'  => 'coupons',
            'pageHeading' => 'Quản lý Mã giảm giá',
            'coupons'     => $coupons
        ]);
    }

    public function toggleCoupon() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) (new Admin())->toggleCoupon($id);
        header('Location: index.php?controller=admin&action=coupons');
        exit;
    }

    public function deleteCoupon() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new Admin())->deleteCoupon($id);
            $_SESSION['admin_flash'] = 'Đã xóa mã giảm giá!';
        }
        header('Location: index.php?controller=admin&action=coupons');
        exit;
    }

    //9. QUẢN LÝ TÀI KHOẢN KHÁCH HÀNG.
    public function users() {
        $adminModel = new Admin();
        $keyword = trim($_GET['keyword'] ?? '');
        $users   = $adminModel->getAllUsers($keyword);

        $this->renderAdmin('admin/users', [
            'activeMenu'  => 'users',
            'pageHeading' => 'Quản lý Tài khoản khách hàng',
            'users'       => $users,
            'keyword'     => $keyword
        ]);
    }

    public function toggleUser() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $ok = (new Admin())->toggleUserStatus($id, $_SESSION['user']['id']);
            if ($ok) $_SESSION['admin_flash'] = 'Đã cập nhật trạng thái tài khoản!';
        }
        header('Location: index.php?controller=admin&action=users');
        exit;
    }

    //10. QUẢN LÝ LIÊN HỆ TỪ KHÁCH HÀNG.
    public function contacts() {
        $contactModel = new Contact();
        $contacts = $contactModel->getAll();
        $this->renderAdmin('admin/contacts', [
            'activeMenu'  => 'contacts',
            'pageHeading' => 'Liên hệ & Phản hồi khách hàng',
            'contacts'    => $contacts
        ]);
    }

    public function resolveContact() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new Contact())->markResolved($id);
            $_SESSION['admin_flash'] = 'Đã đánh dấu xử lý liên hệ!';
        }
        header('Location: index.php?controller=admin&action=contacts');
        exit;
    }

    public function deleteContact() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new Contact())->delete($id);
            $_SESSION['admin_flash'] = 'Đã xóa tin nhắn liên hệ!';
        }
        header('Location: index.php?controller=admin&action=contacts');
        exit;
    }

    //Hàm upload ảnh giao diện vào assets/images/ (tự sinh tên kèm thời gian để không dính cache).
    private function uploadSiteImage($fileInputName, $prefix) {
        if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($_FILES[$fileInputName]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            return null;
        }
        $uploadDir = __DIR__ . '/../assets/images/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $newName = $prefix . '_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $uploadDir . $newName)) {
            return 'assets/images/' . $newName;
        }
        return null;
    }

    //11. QUẢN LÝ LOGO & BANNER TRANG CHỦ.
    public function appearance() {
        $adminModel = new Admin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $keys = ['site_logo', 'banner_1', 'banner_2', 'banner_3'];
            $updatedCount = 0;

            foreach ($keys as $key) {
                $newPath = $this->uploadSiteImage($key, $key);
                if ($newPath) {
                    $adminModel->updateSiteSetting($key, $newPath);
                    $updatedCount++;
                }
            }

            if ($updatedCount > 0) {
                $_SESSION['admin_flash'] = "Đã cập nhật $updatedCount hình ảnh giao diện thành công!";
            } else {
                $_SESSION['admin_error'] = 'Vui lòng chọn ít nhất 1 file ảnh mới (JPG, PNG, WEBP) để cập nhật.';
            }
            header('Location: index.php?controller=admin&action=appearance');
            exit;
        }

        $settings = $adminModel->getSiteSettingsList();
        $this->renderAdmin('admin/appearance', [
            'activeMenu'  => 'appearance',
            'pageHeading' => 'Quản lý Giao diện (Logo & Banner)',
            'settings'    => $settings
        ]);
    }
}