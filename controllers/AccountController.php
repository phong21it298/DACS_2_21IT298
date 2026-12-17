<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';

class AccountController extends BaseController {

    public function __construct() {
        //Khách vãng lai chưa đăng nhập tự động chuyển về Login.
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    //1. TAB THÔNG TIN TÀI KHOẢN.
    public function index() {
        $userModel = new User();
        $userId = $_SESSION['user']['id'];

        $user           = $userModel->findById($userId);
        $defaultAddress = $userModel->getDefaultAddress($userId);
        $addressCount   = count($userModel->getAddressesByUserId($userId));

        $this->render('account/index', [
            'user'           => $user,
            'defaultAddress' => $defaultAddress,
            'addressCount'   => $addressCount,
            'activeTab'      => 'info'
        ]);
    }

    //2. TAB ĐƠN HÀNG CỦA BẠN.
    public function orders() {
        $userModel = new User();
        $userId = $_SESSION['user']['id'];

        $orders       = $userModel->getOrdersByUserId($userId);
        $addressCount = count($userModel->getAddressesByUserId($userId));

        $this->render('account/orders', [
            'orders'       => $orders,
            'addressCount' => $addressCount,
            'activeTab'    => 'orders'
        ]);
    }

    //3. TAB ĐỔI MẬT KHẨU.
    public function changePassword() {
        $userModel = new User();
        $userId = $_SESSION['user']['id'];
        $addressCount = count($userModel->getAddressesByUserId($userId));

        $errors = [];
        $successMsg = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldPwd     = $_POST['old_password'] ?? '';
            $newPwd     = $_POST['new_password'] ?? '';
            $confirmPwd = $_POST['confirm_password'] ?? '';

            $user = $userModel->findById($userId);
            $pwdRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

            //1. Kiểm tra mật khẩu cũ.
            if (empty($oldPwd)) {
                $errors['old_password'] = 'Vui lòng nhập mật khẩu cũ.';
            } elseif (!preg_match($pwdRegex, $oldPwd)) {
                $errors['old_password'] = 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.';
            } elseif (!password_verify($oldPwd, $user['password_hash'])) {
                $errors['old_password'] = 'Mật khẩu cũ không chính xác.';
            }

            //2. Kiểm tra mật khẩu mới.
            if (empty($newPwd)) {
                $errors['new_password'] = 'Vui lòng nhập mật khẩu mới.';
            } elseif (!preg_match($pwdRegex, $newPwd)) {
                $errors['new_password'] = 'Mật khẩu mới phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.';
            } elseif ($newPwd === $oldPwd) {
                $errors['new_password'] = 'Mật khẩu mới không được trùng với mật khẩu cũ.';
            }

            //3. Kiểm tra xác nhận mật khẩu.
            if (empty($confirmPwd)) {
                $errors['confirm_password'] = 'Vui lòng xác nhận lại mật khẩu.';
            } elseif ($newPwd !== $confirmPwd) {
                $errors['confirm_password'] = 'Mật khẩu xác nhận không trùng khớp.';
            }

            //4. Lưu vào DB nếu hợp lệ.
            if (empty($errors)) {
                $userModel->updatePassword($userId, $newPwd);
                $successMsg = 'Đổi mật khẩu thành công!';
            }
        }

        $this->render('account/change_password', [
            'errors'       => $errors,
            'successMsg'   => $successMsg,
            'addressCount' => $addressCount,
            'activeTab'    => 'password'
        ]);
    }

    //HÀM KIỂM TRA MẬT KHẨU CŨ QUA AJAX (CHẠY NGẦM KHI RỜI CHUỘT).
    public function checkOldPassword() {
        header('Content-Type: application/json');
        $oldPwd = $_POST['old_password'] ?? '';
        
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user']['id']);
        
        $valid = ($user && password_verify($oldPwd, $user['password_hash']));
        echo json_encode(['valid' => $valid]);
        exit;
    }

    //4. TAB SỔ ĐỊA CHỈ.
    public function addresses() {
        $userModel = new User();
        $userId = $_SESSION['user']['id'];

        $user         = $userModel->findById($userId);
        $addresses    = $userModel->getAddressesByUserId($userId);
        $addressCount = count($addresses);

        $this->render('account/addresses', [
            'user'         => $user,
            'addresses'    => $addresses,
            'addressCount' => $addressCount,
            'activeTab'    => 'addresses'
        ]);
    }

    //Xử lý Thêm / Sửa địa chỉ.
    public function saveAddress() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $userId = $_SESSION['user']['id'];

            $addressId = isset($_POST['address_id']) ? (int)$_POST['address_id'] : 0;
            $name      = trim($_POST['receiver_name'] ?? '');
            $phone     = trim($_POST['receiver_phone'] ?? '');
            $province  = trim($_POST['province'] ?? '');
            $ward      = trim($_POST['ward'] ?? '');
            $detail    = trim($_POST['address_detail'] ?? '');
            $isDefault = isset($_POST['is_default']) ? 1 : 0;

            if (!empty($name) && preg_match('/^0[0-9]{9}$/', $phone) && !empty($province) && !empty($ward) && !empty($detail)) {
                if ($addressId > 0) {
                    $userModel->updateAddress($addressId, $userId, $name, $phone, $province, $ward, $detail, $isDefault);
                } else {
                    $userModel->addAddress($userId, $name, $phone, $province, $ward, $detail, $isDefault);
                }
            }
        }
        header('Location: index.php?controller=account&action=addresses');
        exit;
    }

    //Xử lý Xóa địa chỉ.
    public function deleteAddress() {
        $addressId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($addressId > 0) {
            $userModel = new User();
            $userModel->deleteAddress($addressId, $_SESSION['user']['id']);
        }
        header('Location: index.php?controller=account&action=addresses');
        exit;
    }
}