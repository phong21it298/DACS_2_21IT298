<?php
//thử,
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Contact.php';

class HomeController extends BaseController {

    public function index() {
        $bookModel = new Book();
        $newBooks        = $bookModel->getNewBooks(4);
        $featuredBooks   = $bookModel->getFeaturedBooks(4);
        $bestsellerBooks = $bookModel->getBestsellerBooks(4);

        $this->render('home/index', [
            'newBooks'        => $newBooks,
            'featuredBooks'   => $featuredBooks,
            'bestsellerBooks' => $bestsellerBooks
        ]);
    }

    //Trang Giới thiệu (Về IVORY).
    public function about() {
        $this->render('home/about');
    }

    //Trang Liên hệ.
    public function contact() {
        $errors = [];
        $successMsg = '';
        $old = [
            'name'    => $_SESSION['user']['full_name'] ?? '',
            'email'   => $_SESSION['user']['email'] ?? '',
            'message' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = trim($_POST['name'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            $old = compact('name', 'email', 'message');

            //Validation chuẩn như phần Đăng ký.
            if (empty($name)) {
                $errors['name'] = 'Vui lòng nhập tên của bạn.';
            } elseif (!preg_match('/^[\p{L}\s]+$/u', $name)) {
                $errors['name'] = 'Tên chỉ được chứa chữ cái, không chứa số hoặc ký tự đặc biệt.';
            }

            if (empty($email)) {
                $errors['email'] = 'Vui lòng nhập địa chỉ email.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Địa chỉ email không đúng định dạng.';
            }

            if (empty($message)) {
                $errors['message'] = 'Vui lòng nhập nội dung cần liên hệ.';
            } elseif (mb_strlen($message, 'UTF-8') < 10) {
                $errors['message'] = 'Nội dung liên hệ phải có ít nhất 10 ký tự.';
            }

            if (empty($errors)) {
                $contactModel = new Contact();
                if ($contactModel->create($name, $email, $message)) {
                    $successMsg = 'Gửi liên hệ thành công! Cảm ơn bạn đã quan tâm, IVORY Bookstore sẽ phản hồi trong thời gian sớm nhất.';
                    $old['message'] = '';
                }
            }
        }

        $this->render('home/contact', [
            'errors'     => $errors,
            'successMsg' => $successMsg,
            'old'        => $old
        ]);
    }

    //Trang các Chính sách & Câu hỏi thường gặp.
    public function policy() {
        $page = $_GET['page'] ?? 'privacy';
        $titles = [
            'privacy'  => 'Chính sách bảo mật',
            'payment'  => 'Chính sách thanh toán',
            'shipping' => 'Chính sách vận chuyển',
            'return'   => 'Chính sách đổi trả',
            'cancel'   => 'Hướng dẫn hủy đơn',
            'terms'    => 'Điều khoản dịch vụ',
            'faq'      => 'Câu hỏi thường gặp'
        ];

        if (!array_key_exists($page, $titles)) {
            $page = 'privacy';
        }

        $this->render('home/policy', [
            'page'      => $page,
            'pageTitle' => $titles[$page]
        ]);
    }
}