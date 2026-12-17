<?php
require_once __DIR__ . '/BaseModel.php';

class Cart extends BaseModel {

    //1. Lấy dữ liệu thô [ ['edition_id' => 1, 'qty' => 2], ... ] (Mới nhất lên đầu).
    private function getRawItems() {
        $userId = $_SESSION['user']['id'] ?? null;

        if ($userId) {
            $sql = "SELECT edition_id, quantity AS qty FROM cart_items WHERE user_id = ? ORDER BY updated_at DESC, id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([(int)$userId]);
            return $stmt->fetchAll();
        } else {
            $cookieData = isset($_COOKIE['guest_cart']) ? json_decode($_COOKIE['guest_cart'], true) : [];
            return is_array($cookieData) ? $cookieData : [];
        }
    }

    //Lưu giỏ hàng vãng lai vào Cookie 30 ngày.
    private function saveGuestCart($items) {
        setcookie('guest_cart', json_encode(array_values($items)), time() + (86400 * 30), "/");
        $_COOKIE['guest_cart'] = json_encode(array_values($items)); //Cập nhật ngay cho phiên hiện tại.
    }

    //2. Lấy chi tiết đầy đủ giỏ hàng (kèm thông tin sách, giá, tồn kho, tổng tiền, tiết kiệm).
    public function getCartDetails() {
        $rawItems = $this->getRawItems();
        if (empty($rawItems)) {
            return [
                'items'         => [],
                'total_qty'     => 0,
                'total_amount'  => 0,
                'total_savings' => 0
            ];
        }

        $editionIds = array_column($rawItems, 'edition_id');
        $placeholders = implode(',', array_fill(0, count($editionIds), '?'));

        $sql = "SELECT e.id AS edition_id, e.edition_name, e.sku, e.original_price, e.sale_price, 
                       e.stock_quantity, e.status, e.image_url,
                       b.id AS book_id, b.title, b.cover_image
                FROM book_editions e
                JOIN books b ON e.book_id = b.id
                WHERE e.id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($editionIds);
        $dbRows = $stmt->fetchAll();

        //Map theo edition_id để giữ nguyên thứ tự mới nhất lên đầu của $rawItems.
        $editionMap = [];
        foreach ($dbRows as $row) {
            $editionMap[$row['edition_id']] = $row;
        }

        $items = [];
        $totalQty = 0;
        $totalAmount = 0;
        $totalSavings = 0;

        foreach ($rawItems as $raw) {
            $edId = (int)$raw['edition_id'];
            if (!isset($editionMap[$edId])) continue;

            $info = $editionMap[$edId];
            $qty = min((int)$raw['qty'], max(1, (int)$info['stock_quantity']));
            if ($info['status'] === 'out_of_stock' || $info['stock_quantity'] <= 0) continue;

            $salePrice = (float)$info['sale_price'];
            $origPrice = (float)$info['original_price'];
            $subtotal  = $salePrice * $qty;
            $saving    = ($origPrice > $salePrice) ? ($origPrice - $salePrice) * $qty : 0;
            $discount  = ($origPrice > $salePrice) ? round((($origPrice - $salePrice) / $origPrice) * 100) : 0;
            $img       = !empty($info['image_url']) ? $info['image_url'] : $info['cover_image'];

            $items[] = [
                'edition_id'     => $edId,
                'book_id'        => $info['book_id'],
                'title'          => $info['title'],
                'edition_name'   => $info['edition_name'],
                'sku'            => $info['sku'],
                'image'          => $img,
                'sale_price'     => $salePrice,
                'original_price' => $origPrice,
                'discount'       => $discount,
                'stock_quantity' => (int)$info['stock_quantity'],
                'quantity'       => $qty,
                'subtotal'       => $subtotal
            ];

            $totalQty     += $qty;
            $totalAmount  += $subtotal;
            $totalSavings += $saving;
        }

        return [
            'items'         => $items,
            'total_qty'     => $totalQty,
            'total_amount'  => $totalAmount,
            'total_savings' => $totalSavings
        ];
    }

    //3. Thêm sách vào giỏ hàng (Kiểm tra tồn kho chuẩn xác).
    public function addItem($editionId, $qty = 1) {
        $stmt = $this->db->prepare("SELECT * FROM book_editions WHERE id = ? LIMIT 1");
        $stmt->execute([(int)$editionId]);
        $edition = $stmt->fetch();

        if (!$edition || $edition['status'] === 'out_of_stock' || $edition['stock_quantity'] <= 0) {
            return ['success' => false, 'message' => 'Phiên bản sách này hiện đã hết hàng.'];
        }

        $maxStock = (int)$edition['stock_quantity'];
        $qty = max(1, (int)$qty);
        $userId = $_SESSION['user']['id'] ?? null;

        if ($userId) {
            $stmtCheck = $this->db->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND edition_id = ?");
            $stmtCheck->execute([(int)$userId, (int)$editionId]);
            $existing = $stmtCheck->fetch();
            $currentInCart = $existing ? (int)$existing['quantity'] : 0;

            if ($currentInCart + $qty > $maxStock) {
                return ['success' => false, 'message' => "Kho chỉ còn tối đa $maxStock sản phẩm (trong giỏ bạn đã có $currentInCart sản phẩm)."];
            }

            if ($existing) {
                $this->db->prepare("UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE id = ?")
                         ->execute([$currentInCart + $qty, $existing['id']]);
            } else {
                $this->db->prepare("INSERT INTO cart_items (user_id, edition_id, quantity) VALUES (?, ?, ?)")
                         ->execute([(int)$userId, (int)$editionId, $qty]);
            }
        } else {
            $rawItems = $this->getRawItems();
            $currentInCart = 0;
            foreach ($rawItems as $k => $item) {
                if ((int)$item['edition_id'] === (int)$editionId) {
                    $currentInCart = (int)$item['qty'];
                    unset($rawItems[$k]);
                    break;
                }
            }

            if ($currentInCart + $qty > $maxStock) {
                return ['success' => false, 'message' => "Kho chỉ còn tối đa $maxStock sản phẩm (trong giỏ bạn đã có $currentInCart sản phẩm)."];
            }

            array_unshift($rawItems, ['edition_id' => (int)$editionId, 'qty' => $currentInCart + $qty]);
            $this->saveGuestCart($rawItems);
        }

        return ['success' => true, 'added_qty' => $qty];
    }

    //4. Cập nhật số lượng.
    public function updateQuantity($editionId, $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            return $this->removeItem($editionId);
        }

        $stmt = $this->db->prepare("SELECT stock_quantity FROM book_editions WHERE id = ?");
        $stmt->execute([(int)$editionId]);
        $ed = $stmt->fetch();
        if (!$ed) return false;

        $qty = min($qty, (int)$ed['stock_quantity']);
        $userId = $_SESSION['user']['id'] ?? null;

        if ($userId) {
            $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND edition_id = ?")
                     ->execute([$qty, (int)$userId, (int)$editionId]);
        } else {
            $rawItems = $this->getRawItems();
            foreach ($rawItems as &$item) {
                if ((int)$item['edition_id'] === (int)$editionId) {
                    $item['qty'] = $qty;
                    break;
                }
            }
            $this->saveGuestCart($rawItems);
        }
        return true;
    }

    //5. Xóa 1 sản phẩm khỏi giỏ.
    public function removeItem($editionId) {
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId) {
            $this->db->prepare("DELETE FROM cart_items WHERE user_id = ? AND edition_id = ?")
                     ->execute([(int)$userId, (int)$editionId]);
        } else {
            $rawItems = $this->getRawItems();
            $rawItems = array_filter($rawItems, fn($item) => (int)$item['edition_id'] !== (int)$editionId);
            $this->saveGuestCart($rawItems);
        }
        return true;
    }

    //6. Gộp giỏ hàng vãng lai vào Database khi vừa đăng nhập.
    public function mergeGuestCartToDb($userId) {
        $guestItems = isset($_COOKIE['guest_cart']) ? json_decode($_COOKIE['guest_cart'], true) : [];
        if (!is_array($guestItems) || empty($guestItems)) return;

        foreach (array_reverse($guestItems) as $gItem) {
            $edId = (int)$gItem['edition_id'];
            $qty  = (int)$gItem['qty'];

            $stmtEd = $this->db->prepare("SELECT stock_quantity, status FROM book_editions WHERE id = ?");
            $stmtEd->execute([$edId]);
            $ed = $stmtEd->fetch();
            if (!$ed || $ed['status'] === 'out_of_stock' || $ed['stock_quantity'] <= 0) continue;

            $stmtCheck = $this->db->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND edition_id = ?");
            $stmtCheck->execute([(int)$userId, $edId]);
            $existing = $stmtCheck->fetch();

            if ($existing) {
                $newQty = min((int)$ed['stock_quantity'], $existing['quantity'] + $qty);
                $this->db->prepare("UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE id = ?")
                         ->execute([$newQty, $existing['id']]);
            } else {
                $newQty = min((int)$ed['stock_quantity'], $qty);
                $this->db->prepare("INSERT INTO cart_items (user_id, edition_id, quantity) VALUES (?, ?, ?)")
                         ->execute([(int)$userId, $edId, $newQty]);
            }
        }
        //Xóa cookie khách vãng lai sau khi đã gộp xong.
        setcookie('guest_cart', '', time() - 3600, "/");
    }

    //7. Xóa sạch giỏ hàng (Dùng sau khi đặt hàng thành công).
    public function clearCart() {
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId) {
            $this->db->prepare("DELETE FROM cart_items WHERE user_id = ?")->execute([(int)$userId]);
        } else {
            setcookie('guest_cart', '', time() - 3600, "/");
        }
        unset($_SESSION['cart_note']);
    }
}