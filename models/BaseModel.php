<?php
//Mọi Model khác đều kế thừa từ file này để tự động có sẵn kết nối Database.
require_once __DIR__ . '/../config/db.php';

class BaseModel {

    protected $db;  //Giữ đối tượng kết nối PDO đến database.

    public function __construct() {

        $this->db = Database::getConnection();
    }
}