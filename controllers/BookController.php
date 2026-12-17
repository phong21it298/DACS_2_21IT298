<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';

class BookController extends BaseController {

    //1. TRANG DANH MỤC / TÌM KIẾM / LỌC THEO TAG.
    public function list() {
        $bookModel     = new Book();
        $categoryModel = new Category();

        //1. Nhận các tham số từ URL.
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $tagId      = isset($_GET['tag_id']) ? (int)$_GET['tag_id'] : null;
        $authorId   = isset($_GET['author_id']) ? (int)$_GET['author_id'] : null;
        $keyword    = isset($_GET['keyword']) ? trim($_GET['keyword']) : null;
        $filterType = isset($_GET['filter']) ? trim($_GET['filter']) : null;
        $sort       = isset($_GET['sort']) ? trim($_GET['sort']) : 'default';
        $page       = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        if ($filterType === 'bestseller' && $sort === 'default') {
            $sort = 'bestseller';
        }

        $limit  = 8; //8 cuốn mỗi trang (2 hàng x 4 cột).
        $offset = ($page - 1) * $limit;

        //2. Lấy dữ liệu.
        $categories   = $categoryModel->getAllCategories();
        $books        = $bookModel->getFilteredBooks($categoryId, $keyword, $filterType, $sort, $limit, $offset, $tagId, $authorId);
        $totalBooks   = $bookModel->countFilteredBooks($categoryId, $keyword, $filterType, $tagId, $authorId);
        $totalPages   = ceil($totalBooks / $limit);

        //3. Tiêu đề hiển thị trang.
        $pageTitle = 'TẤT CẢ SẢN PHẨM';
        $tagName = '';
        if (!empty($tagId)) {
            $stmt = Database::getConnection()->prepare("SELECT name FROM tags WHERE id = ?");
            $stmt->execute([$tagId]);
            $tagObj = $stmt->fetch();
            $tagName = $tagObj ? $tagObj['name'] : '';
            $pageTitle = 'Tag: "' . htmlspecialchars($tagName) . '"';
        } elseif (!empty($authorId)) {
            //THÊM ĐOẠN NÀY ĐỂ LẤY TÊN TÁC GIẢ LÀM TIÊU ĐỀ.
            $stmt = Database::getConnection()->prepare("SELECT name FROM authors WHERE id = ?");
            $stmt->execute([$authorId]);
            $authorObj = $stmt->fetch();
            $authorName = $authorObj ? $authorObj['name'] : '';
            $pageTitle = 'Tác giả: "' . htmlspecialchars($authorName) . '"';
        } elseif (!empty($keyword)) {
            $pageTitle = 'KẾT QUẢ TÌM KIẾM: "' . htmlspecialchars($keyword) . '"';
        } elseif (!empty($categoryId)) {
            $currentCat = $categoryModel->getCategoryById($categoryId);
            if ($currentCat) {
                $pageTitle = mb_strtoupper($currentCat['name'], 'UTF-8');
            }
        } elseif ($filterType === 'new') {
            $pageTitle = 'SÁCH MỚI PHÁT HÀNH';
        } elseif ($filterType === 'featured') {
            $pageTitle = 'SÁCH NỔI BẬT';
        } elseif ($filterType === 'bestseller') {
            $pageTitle = 'SÁCH BÁN CHẠY NHẤT';
        }

        //4. Bắn toàn bộ sang file view list.php.
        $this->render('book/list', [
            'categories'  => $categories,
            'books'       => $books,
            'categoryId'  => $categoryId,
            'tagId'      => $tagId,
            'tagName'    => $tagName,
            'keyword'     => $keyword,
            'filterType'  => $filterType,
            'sort'        => $sort,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'pageTitle'   => $pageTitle,
            'totalBooks'  => $totalBooks
        ]);
    }

    //2. TRANG CHI TIẾT SẢN PHẨM.
    public function detail() {
        $bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $bookModel = new Book();

        $book = $bookModel->getBookById($bookId);
        if (!$book) {
            header('Location: index.php?controller=book&action=list');
            exit;
        }

        //Lấy phiên bản, thể loại, tag.
        $editions   = $bookModel->getEditionsByBookId($bookId);
        $categories = $bookModel->getCategoriesByBookId($bookId);
        $tags       = $bookModel->getTagsByBookId($bookId);

        //Sách cùng tác giả & sách liên quan. Đổi số lượng tùy (từ 4 thành 10 chẳng hạn) để thanh trượt có nhiều sách.
        $authorBooks  = $bookModel->getBooksByAuthor($book['author_id'], $bookId, 10);
        $relatedBooks = $bookModel->getRelatedBooks($bookId, 10);

        //Lưu COOKIE 30 ngày.
        $recentIds = isset($_COOKIE['recently_viewed']) ? json_decode($_COOKIE['recently_viewed'], true) : [];
        if (!is_array($recentIds)) {
            $recentIds = [];
        }

        //Đưa cuốn vừa xem lên đầu danh sách, loại bỏ trùng lặp.
        $recentIds = array_diff($recentIds, [$bookId]);
        array_unshift($recentIds, $bookId);
        $recentIds = array_slice($recentIds, 0, 10); //Giữ tối đa 10 cuốn.

        //Lưu vào Cookie máy khách 30 ngày.
        setcookie('recently_viewed', json_encode($recentIds), time() + (86400 * 30), "/");

        //Lấy sách hiển thị lên thanh trượt (loại trừ chính cuốn đang xem).
        $displayRecentIds = array_diff($recentIds, [$bookId]);
        $recentBooks = !empty($displayRecentIds) ? $bookModel->getBooksByIds($displayRecentIds) : [];

        $this->render('book/detail', [
            'book'         => $book,
            'editions'     => $editions,
            'categories'   => $categories,
            'tags'         => $tags,
            'authorBooks'  => $authorBooks,
            'relatedBooks' => $relatedBooks,
            'recentBooks'  => $recentBooks
        ]);
    }

    //3. XỬ LÝ THÊM/XÓA YÊU THÍCH (TÁCH BIỆT RẠCH RÒI 2 THẾ GIỚI).
    public function toggleWishlist() {
        header('Content-Type: application/json');
        $bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
        if ($bookId <= 0) {
            echo json_encode(['status' => 'error']);
            exit;
        }

        $userModel = new User();
        $userId = $_SESSION['user']['id'] ?? null;

        if ($userId) {
            // === THẾ GIỚI 1: ĐÃ ĐĂNG NHẬP (DÙNG HOÀN TOÀN DATABASE) ===
            $wishlist = $userModel->getWishlistBookIds($userId);
            if (in_array($bookId, $wishlist)) {
                $userModel->removeWishlist($userId, $bookId);
                $wishlist = array_values(array_diff($wishlist, [$bookId]));
                $action = 'removed';
            } else {
                $userModel->addWishlist($userId, $bookId);
                $wishlist[] = $bookId;
                $action = 'added';
            }
            // Cập nhật lại Session của thành viên (Không đụng gì tới Cookie!)
            $_SESSION['user_wishlist'] = $wishlist;
        } else {
            // === THẾ GIỚI 2: KHÁCH VÃNG LAI (DÙNG HOÀN TOÀN COOKIE) ===
            $wishlist = isset($_COOKIE['wishlist']) ? json_decode($_COOKIE['wishlist'], true) : [];
            if (!is_array($wishlist)) $wishlist = [];

            if (in_array($bookId, $wishlist)) {
                $wishlist = array_values(array_diff($wishlist, [$bookId]));
                $action = 'removed';
            } else {
                $wishlist[] = $bookId;
                $action = 'added';
            }
            // Cập nhật lại Cookie 30 ngày cho khách vãng lai
            setcookie('wishlist', json_encode($wishlist), time() + (86400 * 30), "/");
        }

        echo json_encode([
            'status' => 'success',
            'action' => $action,
            'count'  => count($wishlist)
        ]);
        exit;
    }

    //4. TRANG SÁCH YÊU THÍCH (CÓ BẢO VỆ PHÂN TRANG KHI XÓA HẾT SÁCH Ở TRANG CUỐI).
    //(ĐỌC ĐÚNG NGUỒN THEO TÀI KHOẢN HOẶC VÃNG LAI).
    public function wishlist() {
        $bookModel = new Book();
        $userId    = $_SESSION['user']['id'] ?? null;

        if ($userId) {
            //Đã đăng nhập -> Lấy từ Database.
            $userModel = new User();
            $wishlistIds = $userModel->getWishlistBookIds($userId);
            $_SESSION['user_wishlist'] = $wishlistIds; //Đồng bộ luôn Session.
        } else {
            //Khách vãng lai -> Lấy từ Cookie.
            $wishlistIds = isset($_COOKIE['wishlist']) ? json_decode($_COOKIE['wishlist'], true) : [];
            if (!is_array($wishlistIds)) $wishlistIds = [];
        }
        
        $totalBooks = count($wishlistIds);
        $limit      = 8;
        $totalPages = (int)ceil($totalBooks / $limit);
        $page       = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        if ($page > $totalPages && $totalPages > 0) {
            header("Location: index.php?controller=book&action=wishlist" . ($totalPages > 1 ? "&page=" . $totalPages : ""));
            exit;
        }

        $offset  = ($page - 1) * $limit;
        $pageIds = array_slice($wishlistIds, $offset, $limit);
        $books   = !empty($pageIds) ? $bookModel->getBooksByIds($pageIds) : [];

        $this->render('book/wishlist', [
            'books'      => $books,
            'page'       => $page,
            'totalPages' => $totalPages,
            'totalBooks' => $totalBooks
        ]);
    }
}