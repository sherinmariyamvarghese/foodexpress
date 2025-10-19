<?php
require_once 'Database.php';

class Food {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conn;
    }

    // Get all foods from database
    public function getAllFoods() {
        $sql = "SELECT * FROM foods";
        return $this->conn->query($sql);
    }

    // Get food by ID
    public function getFoodById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
