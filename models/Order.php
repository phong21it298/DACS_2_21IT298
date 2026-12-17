<?php
require_once __DIR__ . '/BaseModel.php';

class Order extends BaseModel {

    //1. Tính phí vận chuyển SPX theo khoảng cách từ kho (TP. Đà Nẵng).
    public function calculateShippingFee($province) {
        if (empty($province)) return 0;
        if (mb_stripos($province, 'Đà Nẵng') !== false) {
            return 13000; //Nội thành Đà Nẵng.
        }
        $nearby = ['Huế', 'Quảng Trị', 'Quảng Ngãi', 'Gia Lai', 'Khánh Hòa'];
        foreach ($nearby as $p) {
            if (mb_stripos($province, $p) !== false) {
                return 22000; //Khu vực Miền Trung lân cận.
            }
        }
        return 32000; //Hà Nội, TP.HCM & các tỉnh xa.
    }

    //2. Kiểm tra và tính toán Mã giảm giá (Coupons).
    public function validateCoupon($code, $subtotal, $shippingFee) {
        $code = strtoupper(trim($code));
        if (empty($code)) {
            return ['valid' => false, 'message' => 'Vui lòng nhập mã giảm giá.'];
        }

        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Mã giảm giá không tồn tại hoặc đã hết hạn.'];
        }

        if ($subtotal < (float)$coupon['min_order_amount']) {
            $minStr = number_format($coupon['min_order_amount'], 0, ',', '.');
            return ['valid' => false, 'message' => "Mã này chỉ áp dụng cho đơn từ {$minStr}đ trở lên."];
        }

        $discount = 0;
        if ($coupon['discount_type'] === 'percent') {
            $discount = round($subtotal * ($coupon['discount_value'] / 100));
        } elseif ($coupon['discount_type'] === 'fixed') {
            $discount = min($subtotal, (float)$coupon['discount_value']);
        } elseif ($coupon['discount_type'] === 'freeship') {
            $discount = $shippingFee;
        }

        return [
            'valid'    => true,
            'code'     => $coupon['code'],
            'discount' => $discount,
            'message'  => "Áp dụng mã {$coupon['code']} thành công!"
        ];
    }

    //3. Tạo đơn hàng mới (Có Transaction bảo vệ & tự động trừ tồn kho).
    public function createOrder($data, $cartItems) {
        try {
            $this->db->beginTransaction();

            //Sinh mã đơn hàng & mã vận đơn duy nhất.
            $orderCode    = 'SP' . date('ymd') . rand(100, 999);
            $trackingCode = 'SPXVN' . date('ymd') . rand(10000, 99999);

            $sqlOrder = "INSERT INTO orders (
                order_code, tracking_code, user_id, customer_name, customer_phone, customer_email, 
                shipping_address, order_note, total_amount, coupon_code, discount_amount, 
                shipping_fee, shipping_method, final_amount, payment_method, payment_status, order_status
            ) VALUES (
                :order_code, :tracking_code, :user_id, :customer_name, :customer_phone, :customer_email,
                :shipping_address, :order_note, :total_amount, :coupon_code, :discount_amount,
                :shipping_fee, :shipping_method, :final_amount, :payment_method, 'unpaid', 'pending'
            )";

            $stmtOrder = $this->db->prepare($sqlOrder);
            $stmtOrder->execute([
                ':order_code'       => $orderCode,
                ':tracking_code'    => $trackingCode,
                ':user_id'          => $data['user_id'],
                ':customer_name'    => $data['customer_name'],
                ':customer_phone'   => $data['customer_phone'],
                ':customer_email'   => $data['customer_email'],
                ':shipping_address' => $data['shipping_address'],
                ':order_note'       => $data['order_note'],
                ':total_amount'     => $data['total_amount'],
                ':coupon_code'      => $data['coupon_code'],
                ':discount_amount'  => $data['discount_amount'],
                ':shipping_fee'     => $data['shipping_fee'],
                ':shipping_method'  => 'SPX - Chuẩn',
                ':final_amount'     => $data['final_amount'],
                ':payment_method'   => $data['payment_method']
            ]);

            $orderId = $this->db->lastInsertId();

            //Lưu từng sản phẩm vào order_items & Trừ tồn kho + Tăng lượt bán.
            $sqlItem = "INSERT INTO order_items (order_id, edition_id, book_title, edition_name, sku, book_image, price, quantity, subtotal)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtItem = $this->db->prepare($sqlItem);

            $sqlDeductStock = "UPDATE book_editions 
                               SET stock_quantity = GREATEST(0, stock_quantity - ?),
                                   status = IF(stock_quantity <= 0, 'out_of_stock', status)
                               WHERE id = ?";
            $stmtStock = $this->db->prepare($sqlDeductStock);

            $sqlUpdateSold = "UPDATE books SET sold_quantity = sold_quantity + ? WHERE id = ?";
            $stmtSold = $this->db->prepare($sqlUpdateSold);

            foreach ($cartItems as $item) {
                $stmtItem->execute([
                    $orderId,
                    $item['edition_id'],
                    $item['title'],
                    $item['edition_name'],
                    $item['sku'],
                    $item['image'],
                    $item['sale_price'],
                    $item['quantity'],
                    $item['subtotal']
                ]);

                //Trừ tồn kho phiên bản sách.
                $stmtStock->execute([$item['quantity'], $item['edition_id']]);
                //Cộng số lượng đã bán cho đầu sách.
                $stmtSold->execute([$item['quantity'], $item['book_id']]);
            }

            $this->db->commit();
            return ['id' => $orderId, 'order_code' => $orderCode];

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    //4. Lấy thông tin 1 đơn hàng theo Mã đơn.
    public function getOrderByCode($orderCode) {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE order_code = ? LIMIT 1");
        $stmt->execute([trim($orderCode)]);
        return $stmt->fetch();
    }

    //5. Lấy chi tiết các sách trong đơn hàng.
    public function getOrderItems($orderId) {
        $stmt = $this->db->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([(int)$orderId]);
        return $stmt->fetchAll();
    }

    //6. Cập nhật trạng thái đã thanh toán (VietQR thành công).
    public function markAsPaid($orderCode) {
        $stmt = $this->db->prepare("UPDATE orders SET payment_status = 'paid' WHERE order_code = ?");
        return $stmt->execute([$orderCode]);
    }

    //7. Đổi phương thức thanh toán khi thanh toán lại.
    public function updatePaymentMethod($orderCode, $method) {
        $stmt = $this->db->prepare("UPDATE orders SET payment_method = ? WHERE order_code = ?");
        return $stmt->execute([$method, $orderCode]);
    }

    //8. Tra cứu đơn hàng bằng Mã đơn + SĐT (Trang Kiểm tra đơn hàng).
    public function trackOrder($orderCode, $phone) {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE order_code = ? AND customer_phone = ? LIMIT 1");
        $stmt->execute([trim($orderCode), trim($phone)]);
        return $stmt->fetch();
    }
}