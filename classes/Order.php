<?php
class Order {
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function saveOrder($user_id, $payment_id, $total, $address_data = null, $cart_items = null){
        // Use transaction for detailed order storage
        $this->db->conn->begin_transaction();
        
        try {
            // Prepare address data
            $delivery_name = $address_data['full_name'] ?? '';
            $delivery_phone = $address_data['phone'] ?? '';
            $delivery_address = $address_data ? json_encode($address_data) : null;
            
            // Insert main order
            $stmt = $this->db->conn->prepare("INSERT INTO orders (user_id, razorpay_payment_id, total_amount, payment_status, delivery_address, delivery_phone, delivery_name, order_status) VALUES (?, ?, ?, 'Paid', ?, ?, ?, 'Placed')");
            $stmt->bind_param("isssss", $user_id, $payment_id, $total, $delivery_address, $delivery_phone, $delivery_name);
            $stmt->execute();
            
            $order_id = $this->db->conn->insert_id;
            
            // Insert order items if cart_items provided
            if ($cart_items && is_array($cart_items)) {
                foreach ($cart_items as $item) {
                    $stmt = $this->db->conn->prepare("INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                    $stmt->execute();
                }
            }
            
            // Commit transaction
            $this->db->conn->commit();
            return $order_id;
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $this->db->conn->rollback();
            throw $e;
        }
    }

    public function getUserOrders($user_id){
        $stmt = $this->db->conn->prepare("
            SELECT o.*, 
                   GROUP_CONCAT(CONCAT(f.name, ' (x', oi.quantity, ')') SEPARATOR ', ') as items,
                   COUNT(oi.id) as item_count
            FROM orders o 
            LEFT JOIN order_items oi ON o.id = oi.order_id 
            LEFT JOIN foods f ON oi.food_id = f.id
            WHERE o.user_id = ? 
            GROUP BY o.id 
            ORDER BY o.created_at DESC
        ");
        
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $orders = [];
        while($row = $result->fetch_assoc()){
            $orders[] = $row;
        }
        return $orders;
    }

    public function getOrderDetails($order_id, $user_id){
        // Get order info
        $stmt = $this->db->conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $order_id, $user_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        
        if (!$order) {
            return null;
        }
        
        // Check if order_items table exists
        $check_table = $this->db->conn->query("SHOW TABLES LIKE 'order_items'");
        
        if ($check_table->num_rows > 0) {
            // Get order items
            $stmt = $this->db->conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $items = [];
            while($row = $result->fetch_assoc()){
                $items[] = $row;
            }
            $order['items'] = $items;
        } else {
            $order['items'] = [];
        }
        
        return $order;
    }
}
