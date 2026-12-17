<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Cart.php';

class CartController extends BaseController {

    //1. TRANG GIỎ HÀNG ĐẦY ĐỦ.
    public function index() {
        $cartModel   = new Cart();
        $cartData    = $cartModel->getCartDetails();
        $cartNote    = $_SESSION['cart_note'] ?? '';
        $continueUrl = $_SESSION['last_browse_url'] ?? 'index.php?controller=book&action=list';

        $this->render('cart/index', [
            'cart'        => $cartData,
            'cartNote'    => $cartNote,
            'continueUrl' => $continueUrl
        ]);
    }

    //2. THÊM VÀO GIỎ HÀNG QUA AJAX (TRẢ VỀ DATA HIỆN POPUP & CẬP NHẬT MINI-CART).
    public function add() {
        header('Content-Type: application/json');
        $editionId = isset($_POST['edition_id']) ? (int)$_POST['edition_id'] : 0;
        $quantity  = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($editionId <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Phiên bản không hợp lệ.']);
            exit;
        }

        $cartModel = new Cart();
        $res = $cartModel->addItem($editionId, $quantity);

        if (!$res['success']) {
            echo json_encode(['status' => 'error', 'message' => $res['message']]);
            exit;
        }

        $cartData = $cartModel->getCartDetails();
        //Tìm thông tin món vừa thêm để hiển thị lên Popup.
        $addedItem = null;
        foreach ($cartData['items'] as $item) {
            if ($item['edition_id'] == $editionId) {
                $addedItem = $item;
                $addedItem['just_added_qty'] = $res['added_qty'];
                break;
            }
        }

        echo json_encode([
            'status'     => 'success',
            'added_item' => $addedItem,
            'cart'       => $cartData
        ]);
        exit;
    }

    //3. CẬP NHẬT SỐ LƯỢNG QUA AJAX.
    public function update() {
        header('Content-Type: application/json');
        $editionId = isset($_POST['edition_id']) ? (int)$_POST['edition_id'] : 0;
        $quantity  = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        $cartModel = new Cart();
        $cartModel->updateQuantity($editionId, $quantity);
        $cartData = $cartModel->getCartDetails();

        echo json_encode([
            'status' => 'success',
            'cart'   => $cartData
        ]);
        exit;
    }

    //4. XÓA SẢN PHẨM KHỎI GIỎ QUA AJAX.
    public function remove() {
        header('Content-Type: application/json');
        $editionId = isset($_POST['edition_id']) ? (int)$_POST['edition_id'] : 0;

        $cartModel = new Cart();
        $cartModel->removeItem($editionId);
        $cartData = $cartModel->getCartDetails();

        echo json_encode([
            'status' => 'success',
            'cart'   => $cartData
        ]);
        exit;
    }

    //5. LƯU TẠM GHI CHÚ VÀO SESSION.
    public function saveNote() {
        header('Content-Type: application/json');
        $_SESSION['cart_note'] = trim($_POST['note'] ?? '');
        echo json_encode(['status' => 'success']);
        exit;
    }

    //6. BẤM THANH TOÁN -> KIỂM TRA ĐĂNG NHẬP TRƯỚC KHI VÀO CHECKOUT.
    public function proceedCheckout() {

        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            $_SESSION['error_flash'] = 'Tài khoản Quản trị viên chỉ dùng để quản lý hệ thống, không thể đặt mua hàng!';
            header('Location: index.php?controller=cart&action=index');
            exit;
        }

        if (!isset($_SESSION['user'])) {
            $_SESSION['redirect_after_login'] = 'index.php?controller=order&action=checkout';
            $_SESSION['error_flash'] = 'Vui lòng đăng nhập tài khoản để tiến hành thanh toán đơn hàng!';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        header('Location: index.php?controller=order&action=checkout');
        exit;
    }
}