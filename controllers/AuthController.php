<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Cart.php';

class AuthController extends BaseController {

    //1. TRANG ĐĂNG KÝ.
    public function register() {
        if (isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }

        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();

            $lastName   = trim($_POST['last_name'] ?? '');
            $firstName  = trim($_POST['first_name'] ?? '');
            $phone      = trim($_POST['phone'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $password   = $_POST['password'] ?? '';
            $confirmPwd = $_POST['confirm_password'] ?? '';

            $old = compact('lastName', 'firstName', 'phone', 'email');

            // --- VALIDATION HỌ VÀ TÊN ---
            if (empty($lastName)) {
                $errors['last_name'] = 'Vui lòng nhập Họ.';
            } elseif (!preg_match('/^[\p{L}\s]+$/u', $lastName)) {
                $errors['last_name'] = 'Họ chỉ được chứa chữ cái.';
            }

            if (empty($firstName)) {
                $errors['first_name'] = 'Vui lòng nhập Tên.';
            } elseif (!preg_match('/^[\p{L}\s]+$/u', $firstName)) {
                $errors['first_name'] = 'Tên chỉ được chứa chữ cái.';
            }

            // --- VALIDATION SỐ ĐIỆN THOẠI (10 số, bắt đầu bằng 0) ---
            if (empty($phone)) {
                $errors['phone'] = 'Vui lòng nhập số điện thoại.';
            } elseif (!preg_match('/^0[0-9]{9}$/', $phone)) {
                $errors['phone'] = 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.';
            } elseif ($userModel->findByPhone($phone)) {
                $errors['phone'] = 'Số điện thoại này đã được đăng ký.';
            }

            // --- VALIDATION EMAIL ---
            if (empty($email)) {
                $errors['email'] = 'Vui lòng nhập địa chỉ email.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Địa chỉ email không đúng định dạng.';
            } elseif ($userModel->findByEmail($email)) {
                $errors['email'] = 'Email này đã tồn tại trong hệ thống.';
            }

            // --- VALIDATION MẬT KHẨU MẠNH (>=8 ký tự, 1 hoa, 1 thường, 1 số, 1 ký tự đặc biệt) ---
            $pwdRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
            if (empty($password)) {
                $errors['password'] = 'Vui lòng nhập mật khẩu.';
            } elseif (!preg_match($pwdRegex, $password)) {
                $errors['password'] = 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.';
            }

            // --- XÁC NHẬN MẬT KHẨU ---
            if (empty($confirmPwd)) {
                $errors['confirm_password'] = 'Vui lòng xác nhận lại mật khẩu.';
            } elseif ($password !== $confirmPwd) {
                $errors['confirm_password'] = 'Mật khẩu xác nhận không trùng khớp.';
            }

            //Tạo tài khoản nếu không có lỗi.
            if (empty($errors)) {
                $created = $userModel->register($lastName, $firstName, $email, $password, $phone);
                if ($created) {
                    $_SESSION['success_flash'] = 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.';
                    header('Location: index.php?controller=auth&action=login');
                    exit;
                } else {
                    $errors['general'] = 'Đã có lỗi xảy ra, vui lòng thử lại sau.';
                }
            }
        }

        $this->render('auth/register', [
            'errors' => $errors,
            'old'    => $old
        ]);
    }

    //2. TRANG ĐĂNG NHẬP.
    public function login() {
        if (isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }

        $errors = [];
        $email = $_COOKIE['remember_email'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            if (empty($email)) {
                $errors['email'] = 'Vui lòng nhập email.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Địa chỉ email không đúng định dạng.';
            }

            $pwdRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
            if (empty($password)) {
                $errors['password'] = 'Vui lòng nhập mật khẩu.';
            } elseif (!preg_match($pwdRegex, $password)) {
                $errors['password'] = 'Mật khẩu phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.';
            }  

            if (empty($errors)) {
                $user = $userModel->findByEmail($email);

                if (!$user) {
                    $errors['general'] = 'Tài khoản email này không tồn tại.';
                } elseif ($user['is_active'] == 0) {
                    $errors['general'] = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ hỗ trợ.';
                } elseif (!password_verify($password, $user['password_hash'])) {
                    $errors['general'] = 'Mật khẩu không chính xác.';
                } else {
                    $_SESSION['user'] = [
                        'id'         => $user['id'],
                        'last_name'  => $user['last_name'],
                        'first_name' => $user['first_name'],
                        'full_name'  => $user['last_name'] . ' ' . $user['first_name'],
                        'email'      => $user['email'],
                        'phone'      => $user['phone'],
                        'role'       => $user['role']
                    ];

                    if ($remember) {
                        setcookie('remember_email', $email, time() + (86400 * 30), "/");
                    } else {
                        setcookie('remember_email', '', time() - 3600, "/");
                    }

                    //Không gộp từ Cookie nữa -> Chỉ lấy đúng danh sách của tài khoản này từ MySQL.
                    $_SESSION['user_wishlist'] = $userModel->getWishlistBookIds($user['id']);

                    //Gộp giỏ hàng từ khách vãng lai vào Database của tài khoản vừa đăng nhập.
                    $cartModel = new Cart();
                    $cartModel->mergeGuestCartToDb($user['id']);

                    //Nếu trước đó khách bấm Thanh toán rồi mới bị bắt đăng nhập -> Đưa thẳng sang Checkout.
                    if (isset($_SESSION['redirect_after_login'])) {
                        $redirect = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        header('Location: ' . $redirect);
                        exit;
                    }

                    header('Location: index.php');
                    exit;
                }
            }
        }

        $this->render('auth/login', [
            'errors' => $errors,
            'email'  => $email
        ]);
    }

    //3. ĐĂNG XUẤT (CHỈ XÓA SESSION TÀI KHOẢN, GIỮ NGUYÊN COOKIE KHÁCH VÃNG LAI).
    public function logout() {
        unset($_SESSION['user']);
        unset($_SESSION['user_wishlist']); //Xóa danh sách tạm của thành viên.

        header('Location: index.php');
        exit;
    }

    //4. QUÊN MẬT KHẨU.
    public function forgotPassword() {
        if (isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }

        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();

            $email      = trim($_POST['email'] ?? '');
            $phone      = trim($_POST['phone'] ?? '');
            $newPwd     = $_POST['new_password'] ?? '';
            $confirmPwd = $_POST['confirm_password'] ?? '';

            $old = compact('email', 'phone');

            if (empty($email)) {
                $errors['email'] = 'Vui lòng nhập email đăng ký.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Địa chỉ email không đúng định dạng.';
            }

            if (empty($phone)) {
                $errors['phone'] = 'Vui lòng nhập số điện thoại đăng ký.';
            } elseif (!preg_match('/^0[0-9]{9}$/', $phone)) {
                $errors['phone'] = 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.';
            }

            $pwdRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
            if (empty($newPwd)) {
                $errors['new_password'] = 'Vui lòng nhập mật khẩu mới.';
            } elseif (!preg_match($pwdRegex, $newPwd)) {
                $errors['new_password'] = 'Mật khẩu mới phải từ 8 ký tự, gồm ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt.';
            }

            if (empty($confirmPwd)) {
                $errors['confirm_password'] = 'Vui lòng xác nhận mật khẩu mới.';
            } elseif ($newPwd !== $confirmPwd) {
                $errors['confirm_password'] = 'Mật khẩu xác nhận không trùng khớp.';
            }

            if (empty($errors)) {
                $user = $userModel->findByEmail($email);

                if (!$user || $user['phone'] !== $phone) {
                    $errors['general'] = 'Thông tin Email hoặc Số điện thoại không khớp với bất kỳ tài khoản nào.';
                } else {
                    $userModel->updatePassword($user['id'], $newPwd);
                    $_SESSION['success_flash'] = 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập bằng mật khẩu mới.';
                    header('Location: index.php?controller=auth&action=login');
                    exit;
                }
            }
        }

        $this->render('auth/forgot_password', [
            'errors' => $errors,
            'old'    => $old
        ]);
    }

    //HÀM KIỂM TRA TRÙNG LẶP EMAIL / SĐT QUA AJAX (CHẠY NGẦM).
    public function checkExists() {
        header('Content-Type: application/json');
        $userModel = new User();
        
        $type  = $_POST['type'] ?? '';
        $value = trim($_POST['value'] ?? '');

        $exists = false;
        if ($type === 'email' && !empty($value)) {
            $exists = $userModel->findByEmail($value) ? true : false;
        } elseif ($type === 'phone' && !empty($value)) {
            $exists = $userModel->findByPhone($value) ? true : false;
        }

        echo json_encode(['exists' => $exists]);
        exit;
    }
}