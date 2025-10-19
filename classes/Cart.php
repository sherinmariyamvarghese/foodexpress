<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Cart {
    private $db;

    public function __construct($db){
        $this->db = $db->conn;
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    }

    public function add($id){
        $_SESSION['cart'][] = $id;
    }

    public function remove($id){
        if(($key = array_search($id, $_SESSION['cart'])) !== false){
            unset($_SESSION['cart'][$key]);
        }
    }

    public function getItems(){
        if(empty($_SESSION['cart'])) return [];
        $ids = implode(',', $_SESSION['cart']);
        $result = $this->db->query("SELECT * FROM foods WHERE id IN ($ids)");
        $items = [];
        while($row = $result->fetch_assoc()){
            $items[] = $row;
        }
        return $items;
    }

    public function getTotal(){
        $total = 0;
        if(empty($_SESSION['cart'])) return $total;
        
        // Count quantities of each item
        $item_counts = array_count_values($_SESSION['cart']);
        
        // Get unique items
        $ids = array_unique($_SESSION['cart']);
        $ids_string = implode(',', $ids);
        $result = $this->db->query("SELECT * FROM foods WHERE id IN ($ids_string)");
        
        while($row = $result->fetch_assoc()){
            $quantity = $item_counts[$row['id']];
            $total += $row['price'] * $quantity;
        }
        return $total;
    }

    public function clear(){
        $_SESSION['cart'] = [];
    }

    public function getItemCount(){
        return count($_SESSION['cart']);
    }

    public function getItemQuantity($id){
        return array_count_values($_SESSION['cart'])[$id] ?? 0;
    }

    public function getUniqueItemCount(){
        return count(array_unique($_SESSION['cart']));
    }

    public function getTotalItemCount(){
        return count($_SESSION['cart']);
    }
}
?>
