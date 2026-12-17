<?php
//Bộ điều hướng Router - Trái tim của MVC.
//File này nhận lệnh từ URL (ví dụ index.php?controller=book&action=detail&id=1), 
//tự động tìm đúng Controller và Action để gọi.
session_start();

//Nhận controller và action từ URL (Mặc định là home/index).
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'HomeController';
$actionName     = isset($_GET['action']) ? $_GET['action'] : 'index';

//Nạp file Controller tương ứng.
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {

    require_once $controllerFile;

    $controller = new $controllerName();

    if (method_exists($controller, $actionName)) {

        //Chạy hàm được yêu cầu.
        $controller->$actionName();
    } else {

        die("Hàm <b>$actionName</b> không tồn tại trong Controller <b>$controllerName</b>!");
    }
} else {
    
    die("Không tìm thấy Controller: <b>$controllerName</b>!");
}