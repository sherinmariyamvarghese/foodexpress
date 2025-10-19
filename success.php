<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Cart.php';
require_once 'classes/Order.php';

$db = new Database();
$user = new User($db);
$cart = new Cart($db);
$order = new Order($db);

if(!$user->isLoggedIn()){
    header("Location: login.php");
    exit();
}

if(isset($_GET['payment_id'])){
    $payment_id = $_GET['payment_id'];
    $total = $cart->getTotal();
    $user_id = $_SESSION['user_id'];
    
    // Get address data if available
    $address_data = null;
    if(isset($_GET['address'])) {
        $address_data = json_decode(urldecode($_GET['address']), true);
    }

    // Get cart items with quantities for order storage
    $cart_items = [];
    $item_counts = array_count_values($_SESSION['cart']);
    $items = $cart->getItems();
    $displayed_items = [];
    
    foreach($items as $item) {
        if(!in_array($item['id'], $displayed_items)) {
            $displayed_items[] = $item['id'];
            $quantity = $item_counts[$item['id']];
            $cart_items[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $quantity
            ];
        }
    }

    try {
        // Save order to database with detailed items
        $order_id = $order->saveOrder($user_id, $payment_id, $total, $address_data, $cart_items);
        
        // Clear cart only if order was saved successfully
        $cart->clear();
        
        $order_saved = true;
    } catch (Exception $e) {
        // Handle error gracefully
        $order_saved = false;
        $error_message = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - FoodExpress</title>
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
        
        .success-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .success-header {
            background: linear-gradient(135deg, #4CAF50, #66bb6a);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        
        .success-title {
            font-size: 2.5rem;
            margin: 0 0 10px 0;
            font-weight: 700;
        }
        
        .success-subtitle {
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
            border-left: 5px solid #4CAF50;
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
            color: #4CAF50;
            font-size: 1.1rem;
        }
        
        .status-badge {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 10px;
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
        
        .btn-success {
            background: #4CAF50;
            color: white;
        }
        
        .btn-success:hover {
            background: #66bb6a;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .success-container {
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
    <div class="success-container">
        <div class="success-header">
            <?php if(isset($order_saved) && $order_saved): ?>
                <div class="success-icon">🎉</div>
                <h1 class="success-title">Payment Successful!</h1>
                <p class="success-subtitle">Thank you, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Your order is confirmed.</p>
            <?php else: ?>
                <div class="success-icon">⚠️</div>
                <h1 class="success-title">Payment Successful!</h1>
                <p class="success-subtitle">Thank you, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! However, there was an issue saving your order.</p>
            <?php endif; ?>
        </div>
        
        <div class="order-content">
            <?php if(isset($order_saved) && !$order_saved): ?>
            <div class="order-section" style="border-left-color: #f44336;">
                <h3 class="section-title" style="color: #f44336;">⚠️ Order Save Error</h3>
                <div style="background: #ffebee; padding: 15px; border-radius: 10px; color: #c62828;">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error_message ?? 'Unknown error occurred'); ?><br>
                    <strong>Note:</strong> Your payment was successful, but the order could not be saved to the database. Please contact support with your payment ID.
                </div>
            </div>
            <?php endif; ?>
            
            <div class="order-section">
                <h3 class="section-title">📋 Order Information</h3>
                <div class="order-info">
                    <div class="info-item">
                        <div class="info-label">Payment ID</div>
                        <div class="info-value"><?php echo htmlspecialchars($_GET['payment_id']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Total Amount</div>
                        <div class="info-value">₹<?php echo number_format($total, 2); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Order Date</div>
                        <div class="info-value"><?php echo date('d M Y, h:i A'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="status-badge">Confirmed</span>
                        </div>
                    </div>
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
            
            <?php if(isset($cart_items) && !empty($cart_items)): ?>
            <div class="order-section">
                <h3 class="section-title">🍕 Ordered Items</h3>
                <div class="order-items">
                    <?php foreach($cart_items as $item): ?>
                    <div class="order-item">
                        <img src="images/<?php echo strtolower(str_replace(' ', '_', $item['name'])); ?>.jpg" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                             class="item-image"
                             onerror="this.src='https://via.placeholder.com/60x60?text=Food'">
                        <div class="item-details">
                            <h4 class="item-name"><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p class="item-quantity">Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="item-price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <a href="index.php" class="action-btn btn-primary">🍕 Order More Food</a>
                <a href="my_orders.php" class="action-btn btn-success">📋 View My Orders</a>
                <a href="logout.php" class="action-btn btn-secondary">🚪 Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
