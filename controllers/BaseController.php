<?php
class BaseController {
    /**
     * Nạp giao diện View và truyền dữ liệu sang
     */
    //Hàm render(): Nhận dữ liệu từ Controller và bắn sang file View tương ứng để hiển thị.
    protected function render($viewPath, $data = []) {

        //Biến các key của mảng $data thành biến độc lập (VD: ['books' => $list] thành $books).
        extract($data);

        $viewFile = __DIR__ . '/../views/' . $viewPath . '.php';

        if (file_exists($viewFile)) {
            
            require_once __DIR__ . '/../views/layouts/header.php';
            require_once $viewFile;
            require_once __DIR__ . '/../views/layouts/footer.php';
        } else {

            die("Không tìm thấy file giao diện: " . $viewFile);
        }
    }
}