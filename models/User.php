<?php
require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    //1. Tìm tài khoản theo Email.
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([trim($email)]);
        return $stmt->fetch();
    }

    //2. Tìm tài khoản theo Số điện thoại.
    public function findByPhone($phone) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE phone = ? LIMIT 1");
        $stmt->execute([trim($phone)]);
        return $stmt->fetch();
    }

    //3. Đăng ký tài khoản mới.
    public function register($lastName, $firstName, $email, $password, $phone) {
        $sql = "INSERT INTO users (last_name, first_name, email, password_hash, phone, role, is_active) 
                VALUES (:last_name, :first_name, :email, :password_hash, :phone, 'customer', 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':last_name'     => trim($lastName),
            ':first_name'    => trim($firstName),
            ':email'         => trim($email),
            ':password_hash' => password_hash($password, PASSWORD_DEFAULT), //Mã hóa mật khẩu bảo mật cao.
            ':phone'         => trim($phone)
        ]);
    }

    //4. Đồng bộ sách yêu thích từ Cookie vào CSDL khi vừa đăng nhập.
    //Thêm sách vào bảng wishlists trong CSDL.
    public function addWishlist($userId, $bookId) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO wishlists (user_id, book_id) VALUES (?, ?)");
        return $stmt->execute([$userId, (int)$bookId]);
    }

    //Xóa sách khỏi bảng wishlists TRONG CSDL (ĐỂ KHÔNG BỊ HỒI SINH).
    public function removeWishlist($userId, $bookId) {
        $stmt = $this->db->prepare("DELETE FROM wishlists WHERE user_id = ? AND book_id = ?");
        return $stmt->execute([$userId, (int)$bookId]);
    }

    //Lấy toàn bộ ID sách yêu thích của User trong CSDL.
    public function getWishlistBookIds($userId) {
        $stmt = $this->db->prepare("SELECT book_id FROM wishlists WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    //4. Đồng bộ sách yêu thích khi đăng nhập.
    public function syncWishlistFromCookie($userId) {
        //Nếu khách vãng lai có chọn thích sách trước khi login -> Gộp vào CSDL.
        if (!empty($_COOKIE['wishlist'])) {
            $cookieIds = json_decode($_COOKIE['wishlist'], true);
            if (is_array($cookieIds) && !empty($cookieIds)) {
                $stmt = $this->db->prepare("INSERT IGNORE INTO wishlists (user_id, book_id) VALUES (?, ?)");
                foreach ($cookieIds as $bId) {
                    $stmt->execute([$userId, (int)$bId]);
                }
            }
        }
        
        //Đọc danh sách chuẩn từ CSDL và cập nhật vào Cookie.
        $dbWishlist = $this->getWishlistBookIds($userId);
        setcookie('wishlist', json_encode($dbWishlist), time() + (86400 * 30), "/");
        $_SESSION['wishlist'] = $dbWishlist;
    }

    //5. Cập nhật mật khẩu mới khi người dùng quên mật khẩu.
    public function updatePassword($userId, $newPassword) {
        $sql = "UPDATE users SET password_hash = :pwd WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':pwd' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id'  => (int)$userId
        ]);
    }

    //6. Lấy thông tin user theo ID.
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    //7. Lấy danh sách địa chỉ của User (Mặc định xếp lên trên cùng).
    public function getAddressesByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }

    //8. Lấy địa chỉ mặc định của User.
    public function getDefaultAddress($userId) {
        $stmt = $this->db->prepare("SELECT * FROM user_addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
        $stmt->execute([(int)$userId]);
        return $stmt->fetch();
    }

    //9. Thêm địa chỉ mới.
    public function addAddress($userId, $name, $phone, $province, $ward, $detail, $isDefault = 0) {
        $existing = $this->getAddressesByUserId($userId);
        //Nếu đây là địa chỉ đầu tiên -> Tự động ép làm Mặc định.
        if (empty($existing)) {
            $isDefault = 1;
        }

        if ($isDefault == 1) {
            $this->db->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?")->execute([(int)$userId]);
        }

        $sql = "INSERT INTO user_addresses (user_id, receiver_name, receiver_phone, province, ward, address_detail, is_default) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([(int)$userId, trim($name), trim($phone), trim($province), trim($ward), trim($detail), (int)$isDefault]);
    }

    //10. Cập nhật địa chỉ.
    public function updateAddress($addressId, $userId, $name, $phone, $province, $ward, $detail, $isDefault = 0) {
        //Kiểm tra xem địa chỉ này có đang là mặc định không.
        $stmtCheck = $this->db->prepare("SELECT is_default FROM user_addresses WHERE id = ? AND user_id = ?");
        $stmtCheck->execute([(int)$addressId, (int)$userId]);
        $current = $stmtCheck->fetch();
        if (!$current) return false;

        //Nếu đang là mặc định thì không cho bỏ tick (phải luôn có 1 địa chỉ mặc định).
        if ($current['is_default'] == 1) {
            $isDefault = 1;
        }

        if ($isDefault == 1) {
            $this->db->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?")->execute([(int)$userId]);
        }

        $sql = "UPDATE user_addresses 
                SET receiver_name = ?, receiver_phone = ?, province = ?, ward = ?, address_detail = ?, is_default = ? 
                WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([trim($name), trim($phone), trim($province), trim($ward), trim($detail), (int)$isDefault, (int)$addressId, (int)$userId]);
    }

    //11. Xóa địa chỉ (Cấm xóa địa chỉ mặc định).
    public function deleteAddress($addressId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ? AND is_default = 0");
        return $stmt->execute([(int)$addressId, (int)$userId]);
    }

    //12. Lấy danh sách đơn hàng của User.
    public function getOrdersByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }
}