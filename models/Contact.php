<?php
require_once __DIR__ . '/BaseModel.php';

class Contact extends BaseModel {

    //1. Lưu liên hệ mới từ khách hàng.
    public function create($name, $email, $message) {
        $sql = "INSERT INTO contacts (name, email, message, status) VALUES (?, ?, ?, 'pending')";
        return $this->db->prepare($sql)->execute([trim($name), trim($email), trim($message)]);
    }

    //2. Lấy toàn bộ danh sách liên hệ cho Admin.
    public function getAll() {
        return $this->db->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
    }

    //3. Đếm số liên hệ chưa xử lý.
    public function countPending() {
        return (int)$this->db->query("SELECT COUNT(*) FROM contacts WHERE status = 'pending'")->fetchColumn();
    }

    //4. Đánh dấu đã xử lý.
    public function markResolved($id) {
        return $this->db->prepare("UPDATE contacts SET status = 'resolved' WHERE id = ?")->execute([(int)$id]);
    }

    //5. Xóa liên hệ.
    public function delete($id) {
        return $this->db->prepare("DELETE FROM contacts WHERE id = ?")->execute([(int)$id]);
    }
}