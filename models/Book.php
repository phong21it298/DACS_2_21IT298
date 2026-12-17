<?php
require_once __DIR__ . '/BaseModel.php';

class Book extends BaseModel {
    //Sách mới (Mới tạo hoặc is_new = 1).
    public function getNewBooks($limit = 4) {
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) as status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                WHERE b.is_new = 1
                GROUP BY b.id ORDER BY b.created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Sách nổi bật (is_featured = 1).
    public function getFeaturedBooks($limit = 4) {
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) as status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                WHERE b.is_featured = 1
                GROUP BY b.id ORDER BY b.id DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Sách bán chạy (sắp xếp theo sold_quantity cao nhất).
    public function getBestsellerBooks($limit = 4) {
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) as status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                GROUP BY b.id ORDER BY b.sold_quantity DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Lấy danh sách sách có bộ lọc (Thể loại, Tìm kiếm, Sắp xếp, Phân trang).
    public function getFilteredBooks($categoryId = null, $keyword = null, $filterType = null, $sort = 'default', $limit = 8, $offset = 0, $tagId = null, $authorId = null) {
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) AS status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                LEFT JOIN book_categories bc ON b.id = bc.book_id
                WHERE 1=1 ";
        $params = [];

        //Lọc theo danh mục.
        if (!empty($categoryId)) {
            $sql .= " AND bc.category_id = :cat_id ";
            $params[':cat_id'] = (int)$categoryId;
        }

        //Lọc theo từ khóa tìm kiếm.
        if (!empty($keyword)) {
            $sql .= " AND b.title LIKE :kw ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }

        //Lọc theo các nút VIEW MORE ở trang chủ.
        if ($filterType === 'new') {
            $sql .= " AND b.is_new = 1 ";
        } elseif ($filterType === 'featured') {
            $sql .= " AND b.is_featured = 1 ";
        } elseif ($filterType === 'bestseller') {
            //Chỉ lấy những sách bán từ 1.000 cuốn trở lên.
            $sql .= " AND b.sold_quantity >= 1000 ";
        }

        if (!empty($tagId)) {
            $sql .= " AND b.id IN (SELECT book_id FROM book_tags WHERE tag_id = :tag_id) ";
            $params[':tag_id'] = (int)$tagId;
        }

        //THÊM ĐOẠN LỌC THEO TÁC GIẢ.
        if (!empty($authorId)) {
            $sql .= " AND b.author_id = :author_id ";
            $params[':author_id'] = (int)$authorId;
        }

        $sql .= " GROUP BY b.id ";

        //Sắp xếp theo dropdown.
        switch ($sort) {
            case 'price_asc':
                $sql .= " ORDER BY sale_price ASC ";
                break;
            case 'price_desc':
                $sql .= " ORDER BY sale_price DESC ";
                break;
            case 'name_asc':
                $sql .= " ORDER BY b.title ASC ";
                break;
            case 'name_desc':
                $sql .= " ORDER BY b.title DESC ";
                break;
            case 'oldest':
                //Cũ nhất: Ưu tiên ngày cũ, nếu bằng nhau thì ID nhỏ xếp trước (ID 1, 2, 3...).
                $sql .= " ORDER BY b.created_at ASC, b.id ASC ";
                break;
            case 'newest':
                //Mới nhất: Ưu tiên ngày mới, nếu bằng nhau thì ID lớn xếp trước (ID 24, 23, 22...).
                $sql .= " ORDER BY b.created_at DESC, b.id DESC ";
                break;
            case 'default':
            default:
                //Mặc định: Ưu tiên sách nổi bật lên trước, sau đó xếp theo ID.
                $sql .= " ORDER BY b.is_featured DESC, b.id ASC ";
                break;
        }

        //Phân trang.
        $sql .= " LIMIT :limit OFFSET :offset ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    //Đếm tổng số sách để tính số trang.
    public function countFilteredBooks($categoryId = null, $keyword = null, $filterType = null, $tagId = null, $authorId = null) {
        $sql = "SELECT COUNT(DISTINCT b.id) as total
                FROM books b
                LEFT JOIN book_categories bc ON b.id = bc.book_id
                WHERE 1=1 ";
        $params = [];

        if (!empty($categoryId)) {
            $sql .= " AND bc.category_id = :cat_id ";
            $params[':cat_id'] = (int)$categoryId;
        }
        if (!empty($keyword)) {
            $sql .= " AND b.title LIKE :kw ";
            $params[':kw'] = '%' . trim($keyword) . '%';
        }
        if ($filterType === 'new') {
            $sql .= " AND b.is_new = 1 ";
        } elseif ($filterType === 'featured') {
            $sql .= " AND b.is_featured = 1 ";
        } elseif ($filterType === 'bestseller') {
            //Đồng bộ số lượng đếm để chia trang chuẩn xác.
            $sql .= " AND b.sold_quantity >= 1000 ";
        }

        if (!empty($tagId)) {
            $sql .= " AND b.id IN (SELECT book_id FROM book_tags WHERE tag_id = :tag_id) ";
            $params[':tag_id'] = (int)$tagId;
        }

        //THÊM ĐOẠN ĐẾM THEO TÁC GIẢ.
        if (!empty($authorId)) {
            $sql .= " AND b.author_id = :author_id ";
            $params[':author_id'] = (int)$authorId;
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    //Lấy chi tiết 1 cuốn sách.
    public function getBookById($id) {
        $sql = "SELECT b.*, a.name AS author_name, a.slug AS author_slug, 
                       p.name AS publisher_name, p.slug AS publisher_slug,
                       MIN(e.sale_price) AS min_sale_price, MIN(e.original_price) AS min_original_price, MIN(e.status) AS status
                FROM books b
                LEFT JOIN authors a ON b.author_id = a.id
                LEFT JOIN publishers p ON b.publisher_id = p.id
                LEFT JOIN book_editions e ON b.id = e.book_id
                WHERE b.id = ?
                GROUP BY b.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    //Lấy danh sách phiên bản (Bản Thường, Đặc biệt, Giới Hạn) của sách.
    public function getEditionsByBookId($bookId) {
        $stmt = $this->db->prepare("SELECT * FROM book_editions WHERE book_id = ? ORDER BY id ASC");
        $stmt->execute([(int)$bookId]);
        return $stmt->fetchAll();
    }

    //Lấy danh sách thể loại của sách.
    public function getCategoriesByBookId($bookId) {
        $sql = "SELECT c.* FROM categories c 
                JOIN book_categories bc ON c.id = bc.category_id 
                WHERE bc.book_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$bookId]);
        return $stmt->fetchAll();
    }

    //Lấy danh sách Tag của sách.
    public function getTagsByBookId($bookId) {
        $sql = "SELECT t.* FROM tags t 
                JOIN book_tags bt ON t.id = bt.tag_id 
                WHERE bt.book_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$bookId]);
        return $stmt->fetchAll();
    }

    //Lấy sách cùng tác giả.
    public function getBooksByAuthor($authorId, $excludeBookId, $limit = 4) {
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) AS status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                WHERE b.author_id = :author_id AND b.id != :exclude_id
                GROUP BY b.id LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':author_id', (int)$authorId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', (int)$excludeBookId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Lấy sách liên quan (cùng thể loại).
    public function getRelatedBooks($bookId, $limit = 4) {
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) AS status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                JOIN book_categories bc ON b.id = bc.book_id
                WHERE bc.category_id IN (SELECT category_id FROM book_categories WHERE book_id = :book_id)
                  AND b.id != :book_id
                GROUP BY b.id LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':book_id', (int)$bookId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Lấy danh sách sách theo danh sách ID (Dùng cho Sách Đã Xem & Sách Yêu Thích).
    public function getBooksByIds($ids = []) {
        if (empty($ids)) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT b.*, MIN(e.sale_price) AS sale_price, MIN(e.original_price) AS original_price, MIN(e.status) AS status
                FROM books b
                LEFT JOIN book_editions e ON b.id = e.book_id
                WHERE b.id IN ($placeholders)
                GROUP BY b.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($ids));
        return $stmt->fetchAll();
    }
}