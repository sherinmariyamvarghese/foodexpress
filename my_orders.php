<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Order.php';

$db = new Database();
$user = new User($db);
$order = new Order($db);

if(!$user->isLoggedIn()){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$orders = $order->getUserOrders($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - FoodExpress</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .orders-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .orders-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px 0;
            background: linear-gradient(135deg, #ff5e57, #ff8a80);
            border-radius: 20px;
            color: white;
            box-shadow: 0 8px 25px rgba(255, 94, 87, 0.3);
        }
        
        .orders-header h1 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .orders-header p {
            font-size: 1.1rem;
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        
        .navigation {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .nav-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .nav-btn-primary {
            background: linear-gradient(135deg, #4CAF50, #66bb6a);
            color: white;
        }
        
        .nav-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }
        
        .nav-btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .nav-btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .empty-orders {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .empty-orders h2 {
            color: #666;
            margin-bottom: 20px;
            font-size: 2rem;
        }
        
        .empty-orders p {
            color: #999;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .orders-list {
            display: grid;
            gap: 20px;
        }
        
        .order-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border-left: 5px solid #ff5e57;
        }
        
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .order-info {
            flex: 1;
        }
        
        .order-id {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 5px 0;
        }
        
        .order-date {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .order-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-placed {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-confirmed {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        
        .status-preparing {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .status-out-for-delivery {
            background: #e8f5e8;
            color: #388e3c;
        }
        
        .status-delivered {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .status-cancelled {
            background: #ffebee;
            color: #d32f2f;
        }
        
        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
        }
        
        .detail-label {
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .detail-value {
            font-size: 1.1rem;
            color: #333;
            font-weight: 500;
        }
        
        .order-items {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        
        .items-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .items-list {
            color: #666;
            line-height: 1.6;
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view {
            background: #2196f3;
            color: white;
        }
        
        .btn-view:hover {
            background: #1976d2;
            transform: translateY(-2px);
        }
        
        .btn-reorder {
            background: #4CAF50;
            color: white;
        }
        
        .btn-reorder:hover {
            background: #66bb6a;
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background: #f44336;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #d32f2f;
            transform: translateY(-2px);
        }
        
        .btn-cancel:disabled {
            background: #ccc;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        @media (max-width: 768px) {
            .orders-container {
                margin: 10px;
            }
            
            .order-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .order-details {
                grid-template-columns: 1fr;
            }
            
            .order-actions {
                justify-content: center;
            }
            
            .navigation {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="orders-container">
        <div class="orders-header">
            <h1>📋 My Orders</h1>
            <p>Track your food orders and delivery status</p>
        </div>
        
        <div class="navigation">
            <a href="index.php" class="nav-btn nav-btn-primary">🍕 Order More Food</a>
            <a href="cart.php" class="nav-btn nav-btn-secondary">🛒 View Cart</a>
            <a href="logout.php" class="nav-btn nav-btn-secondary">🚪 Logout</a>
        </div>

        <?php if(empty($orders)) { ?>
            <div class="empty-orders">
                <h2>📭 No Orders Yet</h2>
                <p>You haven't placed any orders yet. Start by browsing our delicious menu!</p>
                <a href="index.php" class="nav-btn nav-btn-primary">🍕 Browse Menu</a>
            </div>
        <?php } else { ?>
            <div class="orders-list">
                <?php foreach($orders as $order_item) { 
                    $address_data = $order_item['delivery_address'] ? json_decode($order_item['delivery_address'], true) : null;
                    $status_class = 'status-' . strtolower(str_replace(' ', '-', $order_item['order_status']));
                ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3 class="order-id">Order #<?php echo $order_item['id']; ?></h3>
                            <p class="order-date"><?php echo date('d M Y, h:i A', strtotime($order_item['created_at'])); ?></p>
                        </div>
                        <span class="order-status <?php echo $status_class; ?>"><?php echo $order_item['order_status']; ?></span>
                    </div>
                    
                    <div class="order-details">
                        <div class="detail-item">
                            <div class="detail-label">Total Amount</div>
                            <div class="detail-value">₹<?php echo number_format($order_item['total_amount'], 2); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Payment Status</div>
                            <div class="detail-value"><?php echo $order_item['payment_status']; ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Items Count</div>
                            <div class="detail-value"><?php echo $order_item['item_count']; ?> items</div>
                        </div>
                        <?php if($order_item['razorpay_payment_id']): ?>
                        <div class="detail-item">
                            <div class="detail-label">Payment ID</div>
                            <div class="detail-value"><?php echo substr($order_item['razorpay_payment_id'], 0, 20) . '...'; ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($order_item['items']): ?>
                    <div class="order-items">
                        <h4 class="items-title">🍕 Ordered Items</h4>
                        <div class="items-list"><?php echo htmlspecialchars($order_item['items']); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($address_data): ?>
                    <div class="order-items">
                        <h4 class="items-title">🚚 Delivery Address</h4>
                        <div class="items-list">
                            <strong><?php echo htmlspecialchars($address_data['full_name']); ?></strong><br>
                            <?php echo htmlspecialchars($address_data['phone']); ?><br>
                            <?php echo htmlspecialchars($address_data['address']); ?><br>
                            <?php echo htmlspecialchars($address_data['city']); ?> - <?php echo htmlspecialchars($address_data['pincode']); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="order-actions">
                        <a href="order_details.php?id=<?php echo $order_item['id']; ?>" class="action-btn btn-view">View Details</a>
                        <?php if($order_item['order_status'] != 'Delivered' && $order_item['order_status'] != 'Cancelled'): ?>
                        <a href="index.php" class="action-btn btn-reorder">Reorder</a>
                        <?php if($order_item['order_status'] == 'Placed'): ?>
                        <button class="action-btn btn-cancel" onclick="cancelOrder(<?php echo $order_item['id']; ?>)">Cancel Order</button>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <script>
        function cancelOrder(orderId) {
            if(confirm('Are you sure you want to cancel this order?')) {
                // You can implement order cancellation logic here
                alert('Order cancellation feature will be implemented soon!');
            }
        }
    </script>
</body>
</html>
