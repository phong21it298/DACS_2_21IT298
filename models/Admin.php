<?php
require_once __DIR__ . '/BaseModel.php';

class Admin extends BaseModel {

    //1. Thống kê tổng quan cho Dashboard.
    public function getDashboardStats() {
        //Tổng doanh thu (tính các đơn đã thanh toán, trừ đơn hủy).
        $rev = $this->db->query("SELECT COALESCE(SUM(final_amount), 0) FROM orders WHERE payment_status = 'paid' AND order_status != 'canceled'")->fetchColumn();
        
        //Số đơn hàng mới chờ xác nhận.
        $pending = $this->db->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();
        
        //Tổng số đầu sách.
        $books = $this->db->query("SELECT COUNT(*) FROM books")->fetchColumn();
        
        //Tổng khách hàng.
        $customers = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

        return [
            'revenue'   => (float)$rev,
            'pending'   => (int)$pending,
            'books'     => (int)$books,
            'customers' => (int)$customers
        ];
    }

    //2. Lấy 5 đơn hàng mới nhất.
    public function getRecentOrders($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM orders ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //3. Lấy danh sách các phiên bản sách sắp hết hàng (tồn kho <= 5).
    public function getLowStockEditions($threshold = 5, $limit = 50) {
        $sql = "SELECT e.*, b.title, b.cover_image 
                FROM book_editions e 
                JOIN books b ON e.book_id = b.id 
                WHERE e.stock_quantity <= :thresh 
                ORDER BY e.stock_quantity ASC LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':thresh', (int)$threshold, PDO::PARAM_INT);
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //4. Top 5 sách bán chạy nhất.
    public function getTopSellingBooks($limit = 5) {
        $stmt = $this->db->prepare("SELECT id, title, cover_image, sold_quantity FROM books ORDER BY sold_quantity DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //5. Lấy danh sách đơn hàng (Lọc trạng thái, Tìm kiếm, Phân trang).
    public function getOrders($status = '', $keyword = '', $limit = 10, $offset = 0) {
        $sql = "SELECT * FROM orders WHERE 1=1 ";
        $params = [];

        if (!empty($status)) {
            $sql .= " AND order_status = :status ";
            $params[':status'] = $status;
        }
        if (!empty($keyword)) {
            $sql .= " AND (order_code LIKE :kw OR customer_phone LIKE :kw OR customer_name LIKE :kw) ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }

        $sql .= " ORDER BY created_at DESC LIMIT :lim OFFSET :off ";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countOrders($status = '', $keyword = '') {
        $sql = "SELECT COUNT(*) FROM orders WHERE 1=1 ";
        $params = [];

        if (!empty($status)) {
            $sql .= " AND order_status = :status ";
            $params[':status'] = $status;
        }
        if (!empty($keyword)) {
            $sql .= " AND (order_code LIKE :kw OR customer_phone LIKE :kw OR customer_name LIKE :kw) ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    //6. Cập nhật trạng thái đơn hàng & Tự động hoàn trả tồn kho nếu Hủy đơn.
    public function updateOrderStatus($orderCode, $newOrderStatus, $newPaymentStatus) {
        try {
            $this->db->beginTransaction();

            $stmtGet = $this->db->prepare("SELECT id, order_status FROM orders WHERE order_code = ? LIMIT 1");
            $stmtGet->execute([$orderCode]);
            $order = $stmtGet->fetch();
            if (!$order) return false;

            $oldStatus = $order['order_status'];
            $orderId   = $order['id'];

            //Lấy các sản phẩm trong đơn.
            $stmtItems = $this->db->prepare("SELECT oi.edition_id, oi.quantity, e.book_id FROM order_items oi LEFT JOIN book_editions e ON oi.edition_id = e.id WHERE oi.order_id = ?");
            $stmtItems->execute([$orderId]);
            $items = $stmtItems->fetchAll();

            //CASE 1: Chuyển từ bình thường -> HỦY ĐƠN: Hoàn trả lại kho & trừ lượt bán.
            if ($oldStatus !== 'canceled' && $newOrderStatus === 'canceled') {
                $stmtRestock = $this->db->prepare("UPDATE book_editions SET stock_quantity = stock_quantity + ?, status = IF(status = 'out_of_stock', 'in_stock', status) WHERE id = ?");
                $stmtReduceSold = $this->db->prepare("UPDATE books SET sold_quantity = GREATEST(0, sold_quantity - ?) WHERE id = ?");
                foreach ($items as $it) {
                    if (!empty($it['edition_id'])) {
                        $stmtRestock->execute([$it['quantity'], $it['edition_id']]);
                    }
                    if (!empty($it['book_id'])) {
                        $stmtReduceSold->execute([$it['quantity'], $it['book_id']]);
                    }
                }
            }
            //CASE 2: Khôi phục lại đơn từng bị hủy -> Trừ lại tồn kho & cộng lại lượt bán.
            elseif ($oldStatus === 'canceled' && $newOrderStatus !== 'canceled') {
                $stmtDeduct = $this->db->prepare("UPDATE book_editions SET stock_quantity = GREATEST(0, stock_quantity - ?), status = IF(stock_quantity <= 0, 'out_of_stock', status) WHERE id = ?");
                $stmtAddSold = $this->db->prepare("UPDATE books SET sold_quantity = sold_quantity + ? WHERE id = ?");
                foreach ($items as $it) {
                    if (!empty($it['edition_id'])) {
                        $stmtDeduct->execute([$it['quantity'], $it['edition_id']]);
                    }
                    if (!empty($it['book_id'])) {
                        $stmtAddSold->execute([$it['quantity'], $it['book_id']]);
                    }
                }
            }

            //Cập nhật trạng thái mới.
            $stmtUpd = $this->db->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
            $stmtUpd->execute([$newOrderStatus, $newPaymentStatus, $orderId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    //QUẢN LÝ SÁCH, PHIÊN BẢN, DANH MỤC, COUPONS & USERS.
    //Hàm tạo Slug chuẩn SEO tự động từ tiếng Việt có dấu.
    public function createSlug($str) {
        $str = trim(mb_strtolower($str, 'UTF-8'));
        $accents = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ'
        ];
        foreach ($accents as $nonAccent => $accent) {
            $str = preg_replace("/($accent)/i", $nonAccent, $str);
        }
        $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
        $str = preg_replace('/[\s-]+/', '-', $str);
        return trim($str, '-');
    }

    //7. QUẢN LÝ SÁCH (Lấy danh sách + đếm).
    public function getAdminBooks($keyword = '', $limit = 10, $offset = 0) {
        $sql = "SELECT b.*, a.name AS author_name, p.name AS publisher_name,
                       MIN(e.sale_price) AS min_price,
                       COALESCE(SUM(e.stock_quantity), 0) AS total_stock,
                       COUNT(e.id) AS edition_count
                FROM books b
                LEFT JOIN authors a ON b.author_id = a.id
                LEFT JOIN publishers p ON b.publisher_id = p.id
                LEFT JOIN book_editions e ON b.id = e.book_id
                WHERE 1=1 ";
        $params = [];
        if (!empty($keyword)) {
            $sql .= " AND (b.title LIKE :kw OR a.name LIKE :kw) ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }
        $sql .= " GROUP BY b.id ORDER BY b.id DESC LIMIT :lim OFFSET :off";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAdminBooks($keyword = '') {
        $sql = "SELECT COUNT(DISTINCT b.id) FROM books b LEFT JOIN authors a ON b.author_id = a.id WHERE 1=1 ";
        $params = [];
        if (!empty($keyword)) {
            $sql .= " AND (b.title LIKE :kw OR a.name LIKE :kw) ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function getBookFullById($id) {
        $stmt = $this->db->prepare("
            SELECT b.*, a.name AS author_name, p.name AS publisher_name 
            FROM books b 
            LEFT JOIN authors a ON b.author_id = a.id 
            LEFT JOIN publishers p ON b.publisher_id = p.id 
            WHERE b.id = ? LIMIT 1
        ");
        $stmt->execute([(int)$id]);
        $book = $stmt->fetch();
        if (!$book) return null;

        //Lấy các ID thể loại đã chọn.
        $stmtCat = $this->db->prepare("SELECT category_id FROM book_categories WHERE book_id = ?");
        $stmtCat->execute([(int)$id]);
        $book['category_ids'] = $stmtCat->fetchAll(PDO::FETCH_COLUMN);

        //Lấy các ID tag đã chọn.
        $stmtTag = $this->db->prepare("SELECT tag_id FROM book_tags WHERE book_id = ?");
        $stmtTag->execute([(int)$id]);
        $book['tag_ids'] = $stmtTag->fetchAll(PDO::FETCH_COLUMN);

        //Lấy danh sách các phiên bản.
        $stmtEd = $this->db->prepare("SELECT * FROM book_editions WHERE book_id = ? ORDER BY id ASC");
        $stmtEd->execute([(int)$id]);
        $book['editions'] = $stmtEd->fetchAll();

        return $book;
    }

    //Tự động tìm ID Tác giả / NXB theo tên; nếu chưa có thì tự tạo mới luôn.
    public function findOrCreateCatalogId($table, $name) {
        $allowed = ['authors', 'publishers'];
        if (!in_array($table, $allowed)) return 0;

        $name = trim($name);
        if (empty($name)) return 0;

        //Tìm xem tên này đã tồn tại chưa (không phân biệt hoa thường).
        $stmt = $this->db->prepare("SELECT id FROM `$table` WHERE LOWER(name) = LOWER(?) LIMIT 1");
        $stmt->execute([$name]);
        $existingId = $stmt->fetchColumn();

        if ($existingId) {
            return (int)$existingId;
        }

        //Chưa có -> Tự động thêm mới vào bảng và trả về ID vừa sinh.
        $slug = $this->createSlug($name);
        $stmtSlug = $this->db->prepare("SELECT id FROM `$table` WHERE slug = ? LIMIT 1");
        $stmtSlug->execute([$slug]);
        if ($stmtSlug->fetch()) {
            $slug .= '-' . rand(10, 999);
        }

        $stmtIns = $this->db->prepare("INSERT INTO `$table` (name, slug) VALUES (?, ?)");
        $stmtIns->execute([$name, $slug]);
        return (int)$this->db->lastInsertId();
    }

    //Thêm hoặc Sửa thông tin sách (trả về ID sách).
    public function saveBook($id, $data, $categoryIds = [], $tagIds = []) {
        $slug = $this->createSlug($data['title']);
        //Kiểm tra trùng slug.
        $stmtSlug = $this->db->prepare("SELECT id FROM books WHERE slug = ? AND id != ?");
        $stmtSlug->execute([$slug, (int)$id]);
        if ($stmtSlug->fetch()) {
            $slug .= '-' . rand(10, 999);
        }

        if ($id > 0) {
            $sql = "UPDATE books SET title=?, slug=?, author_id=?, publisher_id=?, publication_year=?, dimensions=?, cover_type=?, description=?, is_new=?, is_featured=?";
            $params = [
                $data['title'], $slug, $data['author_id'], $data['publisher_id'],
                $data['publication_year'], $data['dimensions'], $data['cover_type'],
                $data['description'], $data['is_new'], $data['is_featured']
            ];
            if (!empty($data['cover_image'])) {
                $sql .= ", cover_image=?";
                $params[] = $data['cover_image'];
            }
            $sql .= " WHERE id=?";
            $params[] = (int)$id;
            $this->db->prepare($sql)->execute($params);
            $bookId = (int)$id;
        } else {
            $sql = "INSERT INTO books (title, slug, author_id, publisher_id, publication_year, dimensions, cover_type, description, cover_image, is_new, is_featured)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $this->db->prepare($sql)->execute([
                $data['title'], $slug, $data['author_id'], $data['publisher_id'],
                $data['publication_year'], $data['dimensions'], $data['cover_type'],
                $data['description'], $data['cover_image'], $data['is_new'], $data['is_featured']
            ]);
            $bookId = (int)$this->db->lastInsertId();
        }

        //Đồng bộ Thể loại (book_categories).
        $this->db->prepare("DELETE FROM book_categories WHERE book_id = ?")->execute([$bookId]);
        if (!empty($categoryIds)) {
            $stmtC = $this->db->prepare("INSERT IGNORE INTO book_categories (book_id, category_id) VALUES (?, ?)");
            foreach ($categoryIds as $cId) $stmtC->execute([$bookId, (int)$cId]);
        }

        //Đồng bộ Tags (book_tags).
        $this->db->prepare("DELETE FROM book_tags WHERE book_id = ?")->execute([$bookId]);
        if (!empty($tagIds)) {
            $stmtT = $this->db->prepare("INSERT IGNORE INTO book_tags (book_id, tag_id) VALUES (?, ?)");
            foreach ($tagIds as $tId) $stmtT->execute([$bookId, (int)$tId]);
        }

        return $bookId;
    }

    public function deleteBook($id) {
        return $this->db->prepare("DELETE FROM books WHERE id = ?")->execute([(int)$id]);
    }

    //8. QUẢN LÝ PHIÊN BẢN SÁCH (book_editions).
    public function saveEdition($editionId, $bookId, $data) {

        $stock  = (int)$data['stock_quantity'];
        $status = $data['status'];

        //TỰ ĐỘNG ĐỒNG BỘ:
        //- Nếu nhập kho > 0 mà trạng thái vẫn đang là out_of_stock -> Tự động mở lại thành in_stock.
        if ($stock > 0 && $status === 'out_of_stock') {
            $status = 'in_stock';
        }
        //- Nếu nhập kho <= 0 (và không phải Đặt trước pre_order) -> Tự động khóa thành out_of_stock.
        elseif ($stock <= 0 && $status !== 'pre_order') {
            $status = 'out_of_stock';
        }
        $data['status'] = $status;

        if ($editionId > 0) {
            $sql = "UPDATE book_editions SET edition_name=?, sku=?, original_price=?, sale_price=?, stock_quantity=?, status=?";
            $params = [
                $data['edition_name'], $data['sku'] ?: null, $data['original_price'],
                $data['sale_price'], $data['stock_quantity'], $data['status']
            ];
            if (!empty($data['image_url'])) {
                $sql .= ", image_url=?";
                $params[] = $data['image_url'];
            }
            $sql .= " WHERE id=? AND book_id=?";
            $params[] = (int)$editionId;
            $params[] = (int)$bookId;
            return $this->db->prepare($sql)->execute($params);
        } else {
            $sql = "INSERT INTO book_editions (book_id, edition_name, sku, original_price, sale_price, stock_quantity, status, image_url)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            return $this->db->prepare($sql)->execute([
                (int)$bookId, $data['edition_name'], $data['sku'] ?: null,
                $data['original_price'], $data['sale_price'], $data['stock_quantity'],
                $data['status'], $data['image_url']
            ]);
        }
    }

    public function deleteEdition($editionId) {
        return $this->db->prepare("DELETE FROM book_editions WHERE id = ?")->execute([(int)$editionId]);
    }

    //9. QUẢN LÝ DANH MỤC, TÁC GIẢ, NXB, TAGS (4 Bảng chuẩn).
    public function getAllCatalogItems($table) {
        $allowed = ['categories', 'authors', 'publishers', 'tags'];
        if (!in_array($table, $allowed)) return [];
        return $this->db->query("SELECT * FROM `$table` ORDER BY id DESC")->fetchAll();
    }

    public function saveCatalogItem($table, $id, $name, $bio = null) {
        $allowed = ['categories', 'authors', 'publishers', 'tags'];
        if (!in_array($table, $allowed)) return false;

        $slug = $this->createSlug($name);
        $stmtCheck = $this->db->prepare("SELECT id FROM `$table` WHERE slug = ? AND id != ?");
        $stmtCheck->execute([$slug, (int)$id]);
        if ($stmtCheck->fetch()) $slug .= '-' . rand(10, 99);

        if ($id > 0) {
            if ($table === 'authors') {
                return $this->db->prepare("UPDATE authors SET name=?, slug=?, bio=? WHERE id=?")->execute([$name, $slug, $bio, (int)$id]);
            }
            return $this->db->prepare("UPDATE `$table` SET name=?, slug=? WHERE id=?")->execute([$name, $slug, (int)$id]);
        } else {
            if ($table === 'authors') {
                return $this->db->prepare("INSERT INTO authors (name, slug, bio) VALUES (?, ?, ?)")->execute([$name, $slug, $bio]);
            }
            return $this->db->prepare("INSERT INTO `$table` (name, slug) VALUES (?, ?)")->execute([$name, $slug]);
        }
    }

    public function deleteCatalogItem($table, $id) {
        $allowed = ['categories', 'authors', 'publishers', 'tags'];
        if (!in_array($table, $allowed)) return false;
        try {
            return $this->db->prepare("DELETE FROM `$table` WHERE id = ?")->execute([(int)$id]);
        } catch (PDOException $e) {
            return false; //Bị ràng buộc khóa ngoại do còn sách thuộc mục này.
        }
    }

    //10. QUẢN LÝ MÃ GIẢM GIÁ (COUPONS).
    public function getAllCoupons() {
        return $this->db->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll();
    }

    public function addCoupon($code, $type, $value, $minOrder) {
        $code = strtoupper(trim($code));
        $stmt = $this->db->prepare("INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, is_active) VALUES (?, ?, ?, ?, 1)");
        return $stmt->execute([$code, $type, (float)$value, (float)$minOrder]);
    }

    public function toggleCoupon($id) {
        return $this->db->prepare("UPDATE coupons SET is_active = 1 - is_active WHERE id = ?")->execute([(int)$id]);
    }

    public function deleteCoupon($id) {
        return $this->db->prepare("DELETE FROM coupons WHERE id = ?")->execute([(int)$id]);
    }

    //11. QUẢN LÝ TÀI KHOẢN KHÁCH HÀNG (USERS).
    public function getAllUsers($keyword = '') {
        $sql = "SELECT * FROM users WHERE 1=1 ";
        $params = [];
        if (!empty($keyword)) {
            $sql .= " AND (first_name LIKE :kw OR last_name LIKE :kw OR email LIKE :kw OR phone LIKE :kw) ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }
        $sql .= " ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function toggleUserStatus($userId, $currentAdminId) {
        if ((int)$userId === (int)$currentAdminId) return false; //Không tự khóa chính mình.
        return $this->db->prepare("UPDATE users SET is_active = 1 - is_active WHERE id = ?")->execute([(int)$userId]);
    }

    //12. QUẢN LÝ GIAO DIỆN (LOGO & BANNER).
    public function getSiteSettingsList() {
        return $this->db->query("SELECT * FROM site_settings ORDER BY setting_key DESC")->fetchAll();
    }

    public function updateSiteSetting($key, $imagePath) {
        $stmt = $this->db->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
        return $stmt->execute([$imagePath, $key]);
    }
}