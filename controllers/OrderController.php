<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/User.php';

class OrderController extends BaseController {

    //1. TRANG THANH TOÁN - Bắt buộc đăng nhập.
    public function checkout() {

        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            $_SESSION['error_flash'] = 'Tài khoản Quản trị viên chỉ dùng để quản lý hệ thống, không thể đặt mua hàng!';
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        if (!isset($_SESSION['user'])) {
            $_SESSION['redirect_after_login'] = 'index.php?controller=order&action=checkout';
            $_SESSION['error_flash'] = 'Vui lòng đăng nhập để thanh toán đơn hàng!';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $cartModel = new Cart();
        $cart      = $cartModel->getCartDetails();

        //Nếu giỏ hàng trống thì đẩy về trang giỏ hàng.
        if (empty($cart['items'])) {
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        $userModel = new User();
        $userId    = $_SESSION['user']['id'];
        $user      = $userModel->findById($userId);
        $addresses = $userModel->getAddressesByUserId($userId);
        $cartNote  = $_SESSION['cart_note'] ?? '';

        $this->render('order/checkout', [
            'cart'      => $cart,
            'user'      => $user,
            'addresses' => $addresses,
            'cartNote'  => $cartNote
        ]);
    }

    //2. API KIỂM TRA MÃ GIẢM GIÁ (AJAX).
    public function applyCoupon() {
        header('Content-Type: application/json');
        $code        = $_POST['coupon_code'] ?? '';
        $province    = $_POST['province'] ?? '';
        
        $cartModel   = new Cart();
        $cart        = $cartModel->getCartDetails();
        $orderModel  = new Order();
        $shippingFee = $orderModel->calculateShippingFee($province);

        $result = $orderModel->validateCoupon($code, $cart['total_amount'], $shippingFee);
        echo json_encode($result);
        exit;
    }

    //3. XỬ LÝ ĐẶT HÀNG (SUBMIT TỪ CHECKOUT).
    public function placeOrder() {
        if (!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $cartModel = new Cart();
        $cart      = $cartModel->getCartDetails();
        if (empty($cart['items'])) {
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        $orderModel = new Order();
        $userId     = $_SESSION['user']['id'];

        $name          = trim($_POST['customer_name'] ?? $_SESSION['user']['full_name']);
        $email         = trim($_POST['customer_email'] ?? '');
        $phone         = trim($_POST['customer_phone'] ?? '');
        $detail        = trim($_POST['address_detail'] ?? '');
        $province      = trim($_POST['province'] ?? '');
        $ward          = trim($_POST['ward'] ?? '');
        $note          = trim($_POST['order_note'] ?? '');
        $paymentMethod = ($_POST['payment_method'] ?? 'COD') === 'VIETQR' ? 'VIETQR' : 'COD';
        $couponCode    = trim($_POST['applied_coupon'] ?? '');

        $fullAddress = "$detail, $ward, $province";
        $shippingFee = $orderModel->calculateShippingFee($province);

        $discountAmount = 0;
        $validCoupon    = null;
        if (!empty($couponCode)) {
            $cRes = $orderModel->validateCoupon($couponCode, $cart['total_amount'], $shippingFee);
            if ($cRes['valid']) {
                $discountAmount = $cRes['discount'];
                $validCoupon    = $cRes['code'];
            }
        }

        $finalAmount = max(0, $cart['total_amount'] + $shippingFee - $discountAmount);

        $orderData = [
            'user_id'          => $userId,
            'customer_name'    => $name,
            'customer_phone'   => $phone,
            'customer_email'   => $email,
            'shipping_address' => $fullAddress,
            'order_note'       => $note,
            'total_amount'     => $cart['total_amount'],
            'coupon_code'      => $validCoupon,
            'discount_amount'  => $discountAmount,
            'shipping_fee'     => $shippingFee,
            'final_amount'     => $finalAmount,
            'payment_method'   => $paymentMethod
        ];

        $created = $orderModel->createOrder($orderData, $cart['items']);

        if ($created) {
            //Đặt hàng thành công -> Xóa giỏ hàng.
            $cartModel->clearCart();
            $orderCode = $created['order_code'];

            if ($paymentMethod === 'VIETQR') {
                header("Location: index.php?controller=order&action=vietqr&code=" . $orderCode);
            } else {
                header("Location: index.php?controller=order&action=success&code=" . $orderCode);
            }
            exit;
        } else {
            $_SESSION['error_flash'] = 'Lỗi tạo đơn hàng, vui lòng thử lại.';
            header('Location: index.php?controller=order&action=checkout');
            exit;
        }
    }

    //4. TRANG THANH TOÁN VIETQR.
    public function vietqr() {
        $code = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if (!$order) {
            header('Location: index.php');
            exit;
        }
        if ($order['payment_status'] === 'paid') {
            header("Location: index.php?controller=order&action=success&code=" . $code);
            exit;
        }

        $this->render('order/vietqr', ['order' => $order]);
    }

    //5. XÁC NHẬN ĐÃ CHUYỂN KHOẢN VIETQR (DEMO THÀNH CÔNG).
    public function confirmVietqr() {
        $code = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if ($order) {
            $orderModel->markAsPaid($code);
            header("Location: index.php?controller=order&action=success&code=" . $code);
            exit;
        }
        header('Location: index.php');
        exit;
    }

    //6. TRANG THANH TOÁN THẤT BẠI / HẾT GIỜ / HỦY GIAO DỊCH.
    public function paymentFailed() {
        $code = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if (!$order) {
            header('Location: index.php');
            exit;
        }
        $this->render('order/payment_failed', ['order' => $order]);
    }

    //7. TRANG THANH TOÁN LẠI ĐƠN HÀNG.
    public function retryPayment() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $code = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            header('Location: index.php');
            exit;
        }

        $items = $orderModel->getOrderItems($order['id']);
        $this->render('order/retry_payment', [
            'order' => $order,
            'items' => $items
        ]);
    }

    //XỬ LÝ SUBMIT THANH TOÁN LẠI.
    public function processRetry() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $code   = $_POST['order_code'] ?? '';
        $method = ($_POST['payment_method'] ?? 'COD') === 'VIETQR' ? 'VIETQR' : 'COD';

        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if ($order) {
            $orderModel->updatePaymentMethod($code, $method);
            if ($method === 'VIETQR') {
                header("Location: index.php?controller=order&action=vietqr&code=" . $code);
            } else {
                header("Location: index.php?controller=order&action=success&code=" . $code);
            }
            exit;
        }
        header('Location: index.php');
        exit;
    }

    //8. TRANG ĐẶT HÀNG / THANH TOÁN THÀNH CÔNG.
    public function success() {
        $code = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if (!$order) {
            header('Location: index.php');
            exit;
        }

        $items = $orderModel->getOrderItems($order['id']);
        $this->render('order/success', [
            'order' => $order,
            'items' => $items
        ]);
    }

    //9. TRANG CHI TIẾT ĐƠN HÀNG TRONG TÀI KHOẢN.
    public function detail() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $code = $_GET['code'] ?? '';
        $orderModel = new Order();
        $order = $orderModel->getOrderByCode($code);

        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            header('Location: index.php?controller=account&action=orders');
            exit;
        }

        $items = $orderModel->getOrderItems($order['id']);
        $userModel = new User();
        $addressCount = count($userModel->getAddressesByUserId($_SESSION['user']['id']));

        $this->render('order/detail', [
            'order'        => $order,
            'items'        => $items,
            'addressCount' => $addressCount,
            'activeTab'    => 'orders'
        ]);
    }

    //10. TRANG KIỂM TRA ĐƠN HÀNG (TRA CỨU BẰNG MÃ ĐƠN + SĐT TRÊN HEADER).
    public function tracking() {
        $order = null;
        $items = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' || (!empty($_GET['order_code']) && !empty($_GET['phone']))) {
            $orderCode = trim($_POST['order_code'] ?? $_GET['order_code'] ?? '');
            $phone     = trim($_POST['customer_phone'] ?? $_GET['phone'] ?? '');

            if (empty($orderCode) || empty($phone)) {
                $error = 'Vui lòng nhập đầy đủ Mã đơn hàng và Số điện thoại đặt hàng.';
            } else {
                $orderModel = new Order();
                $order = $orderModel->trackOrder($orderCode, $phone);
                if ($order) {
                    $items = $orderModel->getOrderItems($order['id']);
                } else {
                    $error = 'Không tìm thấy đơn hàng nào khớp với Mã đơn và Số điện thoại này.';
                }
            }
        }

        $this->render('order/tracking', [
            'order' => $order,
            'items' => $items,
            'error' => $error
        ]);
    }
}