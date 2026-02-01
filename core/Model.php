<?php
require_once __DIR__ . '/../config/database.php';

class Model {
    protected $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function updateStatus($id, $status) {
    $sql = "UPDATE tickets SET status=? WHERE id=?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$status, $id]);
}

}
