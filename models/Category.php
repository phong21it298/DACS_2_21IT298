<?php
require_once __DIR__ . '/BaseModel.php';

class Category extends BaseModel {

    //Lấy toàn bộ danh mục thể loại.
    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    //Lấy thông tin 1 danh mục theo ID.
    public function getCategoryById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }
}