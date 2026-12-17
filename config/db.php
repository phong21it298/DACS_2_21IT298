<?php
//Kết nối trực tiếp đến cơ sở dữ liệu bookstore đã tạo qua MySQL Workbench.
class Database {

    private static $host = 'localhost';
    private static $dbname = 'bookstore';
    private static $username = 'root';
    private static $password = '';
    private static $conn = null;    //Ban đầu biến kết nối chưa có gì.

    public static function getConnection() {

        //Nếu chưa kết nối bao giờ (null) -> mới tạo kết nối mới qua PDO và gán vào $conn.
        if (self::$conn === null) {

            try {

                self::$conn = new PDO(  //Chống tấn công SQL Injection.
                    "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        //Nếu câu lệnh SQL bị sai cú pháp: PDO sẽ lập tức ném ra Exception để biết chính xác dòng nào sai và fix.
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC    //Dữ liệu trả về sẽ là Associative Array (dạng tên_cột => giá_trị).
                    ]
                );
            } catch (PDOException $e) {

                die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
            }
        }

        return self::$conn;
    }
}