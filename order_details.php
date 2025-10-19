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

$order_id = $_GET['id'] ?? null;
if(!$order_id) {
    header("Location: my_orders.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_details = $order->getOrderDetails($order_id, $user_id);

if(!$order_details) {
    header("Location: my_orders.php");
    exit();
}

$address_data = $order_details['delivery_address'] ? json_decode($order_details['delivery_address'], true) : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - FoodExpress</title>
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
        
        .order-details-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .order-header {
            background: linear-gradient(135deg, #ff5e57, #ff8a80);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }
        
        .order-title {
            font-size: 2.5rem;
            margin: 0 0 10px 0;
            font-weight: 700;
        }
        
        .order-subtitle {
            font-size: 1.2rem;
            margin: 0;
            opacity: 0.9;
        }
        
        .order-content {
            padding: 40px;
        }
        
        .order-section {
            margin-bottom: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 5px solid #ff5e57;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: #333;
            font-weight: 500;
        }
        
        .order-items {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .order-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            margin-right: 15px;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            color: #333;
            margin: 0 0 5px 0;
        }
        
        .item-quantity {
            color: #666;
            font-size: 0.9rem;
        }
        
        .item-price {
            font-weight: 600;
            color: #ff5e57;
            font-size: 1.1rem;
        }
        
        .address-display {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .address-item {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .address-label {
            font-weight: 600;
            color: #666;
            min-width: 80px;
        }
        
        .address-value {
            color: #333;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff5e57, #ff8a80);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 94, 87, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .order-details-container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .order-content {
                padding: 20px;
            }
            
            .order-info {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .action-btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="order-details-container">
        <div class="order-header">
            <h1 class="order-title">Order Details</h1>
            <p class="order-subtitle">Order #<?php echo $order_details['id']; ?></p>
        </div>
        
        <div class="order-content">
            <div class="order-section">
                <h3 class="section-title">📋 Order Information</h3>
                <div class="order-info">
                    <div class="info-item">
                        <div class="info-label">Order ID</div>
                        <div class="info-value">#<?php echo $order_details['id']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Total Amount</div>
                        <div class="info-value">₹<?php echo number_format($order_details['total_amount'], 2); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Order Date</div>
                        <div class="info-value"><?php echo date('d M Y, h:i A', strtotime($order_details['created_at'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value"><?php echo $order_details['order_status']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Payment Status</div>
                        <div class="info-value"><?php echo $order_details['payment_status']; ?></div>
                    </div>
                    <?php if($order_details['razorpay_payment_id']): ?>
                    <div class="info-item">
                        <div class="info-label">Payment ID</div>
                        <div class="info-value"><?php echo $order_details['razorpay_payment_id']; ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if($address_data): ?>
            <div class="order-section">
                <h3 class="section-title">🚚 Delivery Address</h3>
                <div class="address-display">
                    <div class="address-item">
                        <span class="address-label">Name:</span>
                        <span class="address-value"><?php echo htmlspecialchars($address_data['full_name']); ?></span>
                    </div>
                    <div class="address-item">
                        <span class="address-label">Phone:</span>
                        <span class="address-value"><?php echo htmlspecialchars($address_data['phone']); ?></span>
                    </div>
                    <div class="address-item">
                        <span class="address-label">Address:</span>
                        <span class="address-value"><?php echo htmlspecialchars($address_data['address']); ?></span>
                    </div>
                    <div class="address-item">
                        <span class="address-label">City:</span>
                        <span class="address-value"><?php echo htmlspecialchars($address_data['city']); ?></span>
                    </div>
                    <div class="address-item">
                        <span class="address-label">Pincode:</span>
                        <span class="address-value"><?php echo htmlspecialchars($address_data['pincode']); ?></span>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if(isset($order_details['items']) && !empty($order_details['items'])): ?>
            <div class="order-section">
                <h3 class="section-title">🍕 Ordered Items</h3>
                <div class="order-items">
                    <?php foreach($order_details['items'] as $item): ?>
                    <div class="order-item">
                        <img src="images/<?php echo strtolower(str_replace(' ', '_', $item['name'] ?? 'food')); ?>.jpg" 
                             alt="Food item" 
                             class="item-image"
                             onerror="this.src='https://via.placeholder.com/60x60?text=Food'">
                        <div class="item-details">
                            <h4 class="item-name"><?php echo htmlspecialchars($item['name'] ?? 'Unknown Item'); ?></h4>
                            <p class="item-quantity">Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="item-price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <a href="my_orders.php" class="action-btn btn-secondary">← Back to Orders</a>
                <a href="index.php" class="action-btn btn-primary">🍕 Order More Food</a>
            </div>
        </div>
    </div>
</body>
</html>
